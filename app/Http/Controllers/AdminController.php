<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use App\Models\Photostrip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Halaman 8: Dashboard Admin
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalPhotos = Photostrip::count();
        $activeFrames = Frame::where('is_active', true)->count();
        $todayPhotos = Photostrip::whereDate('created_at', Carbon::today())->count();

        // Statistik minggu berjalan mulai dari Senin sampai Minggu (Sen - Min)
        $chartData = [];
        $hariIndo = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $startOfWeek = Carbon::today()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(6);

        $weeklyRaw = Photostrip::whereBetween('created_at', [
                $startOfWeek->copy()->startOfDay(),
                $endOfWeek->copy()->endOfDay(),
            ])
            ->selectRaw('DATE(created_at) as d, COUNT(*) as total')
            ->groupBy('d')
            ->pluck('total', 'd');

        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $dateKey = $date->toDateString();
            $chartData[] = [
                'day' => $hariIndo[$i],
                'date_label' => $date->translatedFormat('d M'),
                'is_today' => $date->isToday(),
                'count' => (int) ($weeklyRaw[$dateKey] ?? 0),
            ];
        }

        $recentPhotos = Photostrip::with(['user', 'frame'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalPhotos', 'activeFrames', 'todayPhotos', 'chartData', 'recentPhotos'
        ));
    }

    // Halaman Analitik Grafik (Super Ringan: Filter Per Hari, Per Bulan, Per Tahun)
    public function analytics(Request $request)
    {
        $period = in_array($request->get('period'), ['daily', 'monthly', 'yearly'], true)
            ? $request->get('period')
            : 'monthly';

        $range = (int) $request->get('range', match ($period) {
            'daily' => 7,
            'yearly' => 5,
            default => 6,
        });

        $series = [];
        $periodTitle = '';
        $unitLabel = '';

        if ($period === 'daily') {
            $range = 7;
            $periodTitle = '7 Hari Minggu Ini (Senin – Minggu)';
            $unitLabel = 'hari';
            $hariIndo = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            $startOfWeek = Carbon::today()->startOfWeek(Carbon::MONDAY);
            $endOfWeek = $startOfWeek->copy()->addDays(6);

            $raw = Photostrip::whereBetween('created_at', [
                    $startOfWeek->copy()->startOfDay(),
                    $endOfWeek->copy()->endOfDay(),
                ])
                ->selectRaw('DATE(created_at) as bucket, COUNT(*) as total')
                ->groupBy('bucket')
                ->pluck('total', 'bucket');

            for ($i = 0; $i < 7; $i++) {
                $d = $startOfWeek->copy()->addDays($i);
                $key = $d->toDateString();
                $series[] = [
                    'short' => mb_substr($hariIndo[$i], 0, 3),
                    'label' => $hariIndo[$i] . ', ' . $d->translatedFormat('d M Y'),
                    'count' => (int) ($raw[$key] ?? 0),
                ];
            }
        } elseif ($period === 'yearly') {
            $range = in_array($range, [3, 5], true) ? $range : 5;
            $periodTitle = $range . ' Tahun Terakhir';
            $unitLabel = 'tahun';
            $startYear = Carbon::now()->subYears($range - 1)->startOfYear();

            $rows = Photostrip::where('created_at', '>=', $startYear)
                ->get(['created_at'])
                ->groupBy(fn($item) => $item->created_at->format('Y'))
                ->map->count();

            for ($i = $range - 1; $i >= 0; $i--) {
                $y = Carbon::now()->subYears($i)->format('Y');
                $series[] = [
                    'short' => $y,
                    'label' => 'Tahun ' . $y,
                    'count' => (int) ($rows[$y] ?? 0),
                ];
            }
        } else {
            $range = in_array($range, [3, 6, 12], true) ? $range : 6;
            $periodTitle = $range . ' Bulan Terakhir';
            $unitLabel = 'bulan';
            $bulanIndo = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];
            $bulanFull = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ];

            $startMonth = Carbon::now()->subMonthsNoOverflow($range - 1)->startOfMonth();
            $rows = Photostrip::where('created_at', '>=', $startMonth)
                ->get(['created_at'])
                ->groupBy(fn($item) => $item->created_at->format('Y-m'))
                ->map->count();

            for ($i = $range - 1; $i >= 0; $i--) {
                $m = Carbon::now()->subMonthsNoOverflow($i);
                $ym = $m->format('Y-m');
                $monthNum = (int) $m->format('n');
                $yearNum = $m->format('Y');
                $series[] = [
                    'short' => $bulanIndo[$monthNum] . ' ' . substr($yearNum, -2),
                    'label' => $bulanFull[$monthNum] . ' ' . $yearNum,
                    'count' => (int) ($rows[$ym] ?? 0),
                ];
            }
        }

        $totalInPeriod = collect($series)->sum('count');
        $avgPerBucket = count($series) > 0 ? round($totalInPeriod / count($series), 1) : 0;
        $peakItem = collect($series)->sortByDesc('count')->first();

        return view('admin.analytics', compact(
            'period', 'range', 'series', 'periodTitle', 'unitLabel',
            'totalInPeriod', 'avgPerBucket', 'peakItem'
        ));
    }

    // Halaman 9: Kelola Frame
    public function frames(Request $request)
    {
        $query = Frame::withCount('slots');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('is_active', false);
        }

        $frames = $query->latest()->paginate(6)->withQueryString();
        $statusFilter = $request->get('status', 'semua');

        return view('admin.frames.index', compact('frames', 'statusFilter'));
    }

    // Halaman 10: Form Tambah Frame Baru
    public function createFrame()
    {
        return view('admin.frames.create');
    }

    // Simpan Frame Baru + Koordinat Slot
    public function storeFrame(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'layout_type' => 'required|string',
            'slot_count' => 'required|integer|min:1|max:6',
            'bg_color' => 'required|string',
            'text_color' => 'required|string',
            'overlay_image' => 'nullable|image|mimes:png|max:4096',
            'is_active' => 'required|boolean',
            'is_premium' => 'nullable|boolean',
            'slots' => 'required|array',
        ]);

        $canvasWidth = $request->layout_type === 'Grid 2x2' ? 1240 : 640;
        $canvasHeight = match ($request->layout_type) {
            'Strip 4' => 1920,
            'Grid 2x2' => 1040,
            default => 1500,
        };

        $overlayPath = null;
        if ($request->hasFile('overlay_image')) {
            $overlayPath = $request->file('overlay_image')->store('overlays', 'public');
        }

        $frame = Frame::create([
            'name' => $request->name,
            'layout_type' => $request->layout_type,
            'slot_count' => $request->slot_count,
            'bg_color' => $request->bg_color,
            'text_color' => $request->text_color,
            'overlay_image' => $overlayPath,
            'canvas_width' => $canvasWidth,
            'canvas_height' => $canvasHeight,
            'is_active' => $request->is_active,
            'is_premium' => $request->boolean('is_premium'),
        ]);

        foreach ($request->slots as $index => $slot) {
            $frame->slots()->create([
                'slot_number' => $index + 1,
                'x' => $slot['x'],
                'y' => $slot['y'],
                'width' => $slot['width'],
                'height' => $slot['height'],
            ]);
        }

        return redirect()->route('admin.frames.index')->with('success', 'Frame baru berhasil ditambahkan!');
    }

    // Form Edit Frame
    public function editFrame(Frame $frame)
    {
        $frame->load('slots');
        return view('admin.frames.edit', compact('frame'));
    }

    // Update Frame
    public function updateFrame(Request $request, Frame $frame)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'layout_type' => 'required|string',
            'slot_count' => 'required|integer|min:1|max:6',
            'bg_color' => 'required|string',
            'text_color' => 'required|string',
            'overlay_image' => 'nullable|image|mimes:png|max:4096',
            'is_active' => 'required|boolean',
            'is_premium' => 'nullable|boolean',
            'slots' => 'required|array',
        ]);

        $canvasWidth = $request->layout_type === 'Grid 2x2' ? 1240 : 640;
        $canvasHeight = match ($request->layout_type) {
            'Strip 4' => 1920,
            'Grid 2x2' => 1040,
            default => 1500,
        };

        $overlayPath = $frame->overlay_image;
        if ($request->hasFile('overlay_image')) {
            if ($overlayPath) {
                Storage::disk('public')->delete($overlayPath);
            }
            $overlayPath = $request->file('overlay_image')->store('overlays', 'public');
        }

        $frame->update([
            'name' => $request->name,
            'layout_type' => $request->layout_type,
            'slot_count' => $request->slot_count,
            'bg_color' => $request->bg_color,
            'text_color' => $request->text_color,
            'overlay_image' => $overlayPath,
            'canvas_width' => $canvasWidth,
            'canvas_height' => $canvasHeight,
            'is_active' => $request->is_active,
            'is_premium' => $request->boolean('is_premium'),
        ]);

        $frame->slots()->delete();
        foreach ($request->slots as $index => $slot) {
            $frame->slots()->create([
                'slot_number' => $index + 1,
                'x' => $slot['x'],
                'y' => $slot['y'],
                'width' => $slot['width'],
                'height' => $slot['height'],
            ]);
        }

        return redirect()->route('admin.frames.index')->with('success', 'Frame berhasil diperbarui!');
    }

    // Toggle Cepat Status Aktif/Nonaktif Frame (Langsung sinkron ke halaman User)
    public function toggleFrameStatus(Frame $frame)
    {
        $frame->update(['is_active' => !$frame->is_active]);,
            'is_premium' => $request->boolean('is_premium')
        $statusText = $frame->is_active ? 'diaktifkan dan tampil di bilik foto' : 'dinonaktifkan dari katalog user';
        return back()->with('success', "Frame \"{$frame->name}\" berhasil {$statusText}.");
    }

    // Hapus Frame secara permanen & sinkron ke katalog User
    public function destroyFrame($frame)
    {
        $frameModel = $frame instanceof Frame ? $frame : Frame::find($frame);
        if (! $frameModel) {
            return redirect()->route('admin.frames.index')->with('success', 'Frame sudah terhapus.');
        }

        try {
            $name = $frameModel->name;
            if ($frameModel->overlay_image) {
                Storage::disk('public')->delete($frameModel->overlay_image);
            }
            $frameModel->slots()->delete();
            Photostrip::where('frame_id', $frameModel->id)->delete();
            $frameModel->delete();

            return redirect()->route('admin.frames.index')->with('success', "Frame \"{$name}\" berhasil dihapus permanen.");
        } catch (\Throwable $e) {
            $frameModel->update(['is_active' => false]);,
            'is_premium' => $request->boolean('is_premium')
            return redirect()->route('admin.frames.index')->with('success', "Frame \"{$frameModel->name}\" dinonaktifkan dari katalog.");
        }
    }

    // Menu Sidebar Admin: Pengguna
    public function users()
    {
        $users = User::withCount('photostrips')->latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    // Menu Sidebar Admin: Hasil Foto
    public function photos()
    {
        $photos = Photostrip::with(['user', 'frame'])->latest()->paginate(12);
        return view('admin.photos', compact('photos'));
    }

    // Hapus Hasil Foto Pengguna oleh Admin
    public function destroyPhoto(Photostrip $photostrip)
    {
        Storage::disk('public')->delete($photostrip->image_path);
        $photostrip->delete();

        return back()->with('success', 'Hasil foto pengguna berhasil dihapus.');
    }
}