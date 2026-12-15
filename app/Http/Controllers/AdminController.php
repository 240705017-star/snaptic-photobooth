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

        // Statistik 7 hari terakhir (Sen - Min)
        $chartData = [];
        $hariIndo = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartData[] = [
                'day' => $hariIndo[$date->dayOfWeek],
                'count' => Photostrip::whereDate('created_at', $date)->count(),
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
        $frame->update(['is_active' => !$frame->is_active]);
        $statusText = $frame->is_active ? 'diaktifkan dan tampil di bilik foto' : 'dinonaktifkan dari katalog user';
        return back()->with('success', "Frame \"{$frame->name}\" berhasil {$statusText}.");
    }

    // Hapus Frame secara permanen & sinkron ke katalog User
    public function destroyFrame(Frame $frame)
    {
        try {
            if ($frame->overlay_image) {
                Storage::disk('public')->delete($frame->overlay_image);
            }
            $frame->slots()->delete();
            Photostrip::where('frame_id', $frame->id)->delete();
            $frame->delete();

            return back()->with('success', "Frame \"{$frame->name}\" berhasil dihapus permanen.");
        } catch (\Throwable $e) {
            $frame->update(['is_active' => false]);
            return back()->with('success', "Frame \"{$frame->name}\" dinonaktifkan dari katalog.");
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