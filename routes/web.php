<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PhotoboothController;
use App\Http\Controllers\ProfileController;
use App\Models\Photostrip;
use Illuminate\Support\Facades\Route;

// Halaman 1: Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Halaman Unduhan Publik via Scan QR Code dari HP (Tanpa Login)
Route::get('/s/{photostrip}', [PhotoboothController::class, 'mobileDownload'])->name('photobooth.mobile');

// Redirect otomatis setelah login berdasarkan role
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('frames.index');
})->middleware(['auth'])->name('dashboard');

// Halaman Khusus User Login (Pilih Frame, Photobooth, Hasil Foto, Galeri Saya)
Route::middleware(['auth'])->group(function () {
    Route::get('/frames', [PhotoboothController::class, 'frames'])->name('frames.index');
    Route::get('/photobooth', [PhotoboothController::class, 'booth'])->name('photobooth.booth');
    Route::post('/photobooth/save', [PhotoboothController::class, 'store'])->name('photobooth.store');
    Route::get('/photobooth/result/{photostrip}', [PhotoboothController::class, 'result'])->name('photobooth.result');
    Route::get('/gallery', [PhotoboothController::class, 'gallery'])->name('gallery.index');
    Route::delete('/gallery/{photostrip}', [PhotoboothController::class, 'destroy'])->name('gallery.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Halaman Khusus Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::get('/frames', [AdminController::class, 'frames'])->name('frames.index');
    Route::get('/frames/create', [AdminController::class, 'createFrame'])->name('frames.create');
    Route::post('/frames', [AdminController::class, 'storeFrame'])->name('frames.store');
    Route::get('/frames/{frame}/edit', [AdminController::class, 'editFrame'])->name('frames.edit');
    Route::put('/frames/{frame}', [AdminController::class, 'updateFrame'])->name('frames.update');
    Route::patch('/frames/{frame}/toggle', [AdminController::class, 'toggleFrameStatus'])->name('frames.toggle');
    Route::delete('/frames/{frame}', [AdminController::class, 'destroyFrame'])->name('frames.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
});

require __DIR__.'/auth.php';

// Penyaji Media: Cek file fisik terlebih dahulu, lalu ambil permanen dari Database
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim($path, '/');
    $fullPath = storage_path('app/public/' . $cleanPath);

    if (is_file($fullPath)) {
        return response()->file($fullPath);
    }

    $serveDataUrl = function (?string $dataUrl) {
        if (!$dataUrl || !preg_match('/^data:(image\/[\w+.-]+);base64,/', $dataUrl, $m)) {
            return null;
        }
        $binary = base64_decode(substr($dataUrl, strpos($dataUrl, ',') + 1));
        if ($binary === false) {
            return null;
        }
        return response($binary, 200, [
            'Content-Type'  => $m[1],
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    };

    // 1. Cek apakah merupakan foto satuan (_snap_1, _snap_2, dst.)
    if (preg_match('/^(.+)_snap_(\d+)\.\w+$/', $cleanPath, $matches)) {
        $basePrefix = $matches[1];
        $snapIndex = ((int) $matches[2]) - 1;
        $strip = Photostrip::where('image_path', 'like', $basePrefix . '.%')->first();
        if ($strip && is_array($strip->raw_photos_data) && isset($strip->raw_photos_data[$snapIndex])) {
            $resp = $serveDataUrl($strip->raw_photos_data[$snapIndex]);
            if ($resp) {
                return $resp;
            }
        }
    }

    // 2. Cek apakah merupakan photostrip utama
    $strip = Photostrip::where('image_path', $cleanPath)->first();
    if ($strip && $strip->image_data) {
        $resp = $serveDataUrl($strip->image_data);
        if ($resp) {
            return $resp;
        }
    }

    abort(404);
})->where('path', '.*');

Route::view('/privacy', 'legal.privacy')->name('privacy');
Route::view('/security', 'legal.security')->name('security');

// Social Login (Google & Facebook) + OTP Trusted Device
use App\Http\Controllers\Auth\SocialAuthController;

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');
Route::get('/verify-otp', [SocialAuthController::class, 'showOtpForm'])->name('otp.form');
Route::post('/verify-otp', [SocialAuthController::class, 'verifyOtp'])->name('otp.verify');

Route::post('/verify-otp/resend', [\App\Http\Controllers\Auth\SocialAuthController::class, 'resendOtp'])->name('otp.resend');

// Paket Langganan & Uji Coba 7 Hari Gratis
Route::get('/pricing', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('pricing');
Route::middleware('auth')->group(function () {
    Route::post('/subscription/trial', [\App\Http\Controllers\SubscriptionController::class, 'startTrial'])->name('subscription.trial');
    Route::post('/subscription/subscribe', [\App\Http\Controllers\SubscriptionController::class, 'subscribe'])->name('subscription.subscribe');
});