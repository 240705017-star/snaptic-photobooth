<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use App\Models\Photostrip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoboothController extends Controller
{
    public function frames()
    {
        $frames = Frame::with('slots')->where('is_active', true)->get();
        return view('photobooth.frames', compact('frames'));
    }

    public function booth(Request $request)
    {
        $frames = Frame::with('slots')->where('is_active', true)->get();
        $selectedFrame = $request->filled('frame_id')
            ? $frames->firstWhere('id', (int) $request->frame_id) ?? $frames->first()
            : $frames->first();

        return view('photobooth.booth', compact('frames', 'selectedFrame'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'frame_id'     => ['required', 'exists:frames,id'],
            'image_data'   => ['required', 'string'],
            'raw_photos'   => ['nullable', 'array'],
            'raw_photos.*' => ['string'],
        ]);

        if (!preg_match('/^data:image\/(\w+);base64,/', $validated['image_data'], $type)) {
            return response()->json(['message' => 'Format gambar tidak valid.'], 422);
        }

        $extension = strtolower($type[1]);
        $base64Data = substr($validated['image_data'], strpos($validated['image_data'], ',') + 1);
        $decodedImage = base64_decode($base64Data);

        if ($decodedImage === false) {
            return response()->json(['message' => 'Gagal memproses data gambar.'], 422);
        }

        $sessionUuid = Str::uuid()->toString();
        $folder = 'photostrips/' . date('Y/m');
        $fileName = $folder . '/' . $sessionUuid . '.' . $extension;

        try {
            Storage::disk('public')->put($fileName, $decodedImage);
        } catch (\Throwable $e) {
            // Tetap lanjut karena salinan utama disimpan permanen di database
        }

        $individualUrls = [];
        $storedRawPhotos = [];

        if (!empty($validated['raw_photos'])) {
            foreach ($validated['raw_photos'] as $idx => $rawDataUrl) {
                if (preg_match('/^data:image\/(\w+);base64,/', $rawDataUrl, $rawType)) {
                    $rawExt = strtolower($rawType[1]) === 'jpeg' ? 'jpg' : strtolower($rawType[1]);
                    $rawBase64 = substr($rawDataUrl, strpos($rawDataUrl, ',') + 1);
                    $rawDecoded = base64_decode($rawBase64);
                    if ($rawDecoded !== false) {
                        $snapPath = $folder . '/' . $sessionUuid . '_snap_' . ($idx + 1) . '.' . $rawExt;
                        try {
                            Storage::disk('public')->put($snapPath, $rawDecoded);
                        } catch (\Throwable $e) {
                        }
                        $storedRawPhotos[] = $rawDataUrl;
                        $individualUrls[] = asset('storage/' . $snapPath);
                    }
                }
            }
        }

        $photostrip = Photostrip::create([
            'user_id'         => Auth::id(),
            'frame_id'        => $validated['frame_id'],
            'image_path'      => $fileName,
            'image_data'      => $validated['image_data'],
            'raw_photos_data' => $storedRawPhotos,
        ]);

        session(['snaptic_snaps_' . $photostrip->id => $individualUrls]);

        return response()->json([
            'message'      => 'Photostrip berhasil disimpan permanen!',
            'redirect_url' => route('photobooth.result', $photostrip),
        ]);
    }

    private function getIndividualPhotos(Photostrip $photostrip, string $baseUrlPrefix = ''): array
    {
        $path = $photostrip->image_path;
        $photos = [];

        if (!$path) {
            return $photos;
        }

        $basePath = pathinfo($path, PATHINFO_DIRNAME) . '/' . pathinfo($path, PATHINFO_FILENAME);

        if (!empty($photostrip->raw_photos_data) && is_array($photostrip->raw_photos_data)) {
            foreach ($photostrip->raw_photos_data as $idx => $rawDataUrl) {
                $ext = 'jpg';
                if (preg_match('/^data:image\/(\w+);base64,/', $rawDataUrl, $m)) {
                    $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
                }
                $relativeUrl = '/storage/' . $basePath . '_snap_' . ($idx + 1) . '.' . $ext;
                $photos[] = $baseUrlPrefix ? rtrim($baseUrlPrefix, '/') . $relativeUrl : asset($relativeUrl);
            }
            return $photos;
        }

        for ($i = 1; $i <= ($photostrip->frame->slot_count ?? 10); $i++) {
            foreach (['jpg', 'png'] as $ext) {
                $candidate = $basePath . '_snap_' . $i . '.' . $ext;
                if (Storage::disk('public')->exists($candidate)) {
                    $relativeUrl = '/storage/' . $candidate;
                    $photos[] = $baseUrlPrefix ? rtrim($baseUrlPrefix, '/') . $relativeUrl : asset($relativeUrl);
                    break;
                }
            }
        }

        return $photos;
    }

    private function detectLanBaseUrl(Request $request): string
    {
        if (env('MOBILE_BASE_URL')) {
            return rtrim(env('MOBILE_BASE_URL'), '/');
        }

        $host = $request->getHost();
        if (!in_array($host, ['127.0.0.1', 'localhost'], true)) {
            return $request->getSchemeAndHttpHost();
        }

        $lanIp = gethostbyname(gethostname());
        if (!$lanIp || $lanIp === '127.0.0.1' || !filter_var($lanIp, FILTER_VALIDATE_IP)) {
            $lanIp = '127.0.0.1';
        }

        $port = $request->getPort();
        $portSuffix = ($port && !in_array($port, [80, 443], true)) ? ':' . $port : '';

        return $request->getScheme() . '://' . $lanIp . $portSuffix;
    }

    public function result(Request $request, Photostrip $photostrip)
    {
        $photostrip->load('frame');
        $individualPhotos = $this->getIndividualPhotos($photostrip);
        if (empty($individualPhotos)) {
            $individualPhotos = session('snaptic_snaps_' . $photostrip->id, []);
        }

        $lanBaseUrl = $this->detectLanBaseUrl($request);
        $mobileDownloadUrl = $lanBaseUrl . '/s/' . $photostrip->id;

        return view('photobooth.result', [
            'photostrip'        => $photostrip,
            'individualPhotos'  => $individualPhotos,
            'mobileDownloadUrl' => $mobileDownloadUrl,
        ]);
    }

    public function mobileDownload(Request $request, Photostrip $photostrip)
    {
        $photostrip->load('frame');
        $baseUrl = env('MOBILE_BASE_URL')
            ? rtrim(env('MOBILE_BASE_URL'), '/')
            : $request->getSchemeAndHttpHost();
        $stripUrl = $baseUrl . '/storage/' . $photostrip->image_path;
        $individualPhotos = $this->getIndividualPhotos($photostrip, $baseUrl);

        return view('photobooth.mobile_download', [
            'photostrip'       => $photostrip,
            'stripUrl'         => $stripUrl,
            'individualPhotos' => $individualPhotos,
        ]);
    }

    public function gallery(Request $request)
    {
        $sort = $request->get('sort', 'latest');
        $search = $request->get('search');

        $query = Photostrip::with('frame')
            ->where('user_id', Auth::id());

        if ($search) {
            $query->whereHas('frame', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        if ($sort === 'oldest') {
            $query->oldest();
        } else {
            $sort = 'latest';
            $query->latest();
        }

        $photostrips = $query->paginate(12)->withQueryString();

        return view('photobooth.gallery', [
            'photostrips' => $photostrips,
            'sessions'    => $photostrips,
            'sort'        => $sort,
        ]);
    }

    public function destroy(Photostrip $photostrip)
    {
        abort_if($photostrip->user_id !== Auth::id(), 403);

        if ($photostrip->image_path) {
            if (Storage::disk('public')->exists($photostrip->image_path)) {
                Storage::disk('public')->delete($photostrip->image_path);
            }
            $basePath = pathinfo($photostrip->image_path, PATHINFO_DIRNAME) . '/' . pathinfo($photostrip->image_path, PATHINFO_FILENAME);
            for ($i = 1; $i <= 10; $i++) {
                foreach (['jpg', 'png'] as $ext) {
                    $snap = $basePath . '_snap_' . $i . '.' . $ext;
                    if (Storage::disk('public')->exists($snap)) {
                        Storage::disk('public')->delete($snap);
                    }
                }
            }
        }

        $photostrip->delete();

        return back()->with('success', 'Foto berhasil dihapus permanen dari galeri dan database.');
    }
}