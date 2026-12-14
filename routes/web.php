<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PhotoboothController;
use App\Http\Controllers\ProfileController;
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
    Route::get('/frames', [AdminController::class, 'frames'])->name('frames.index');
    Route::get('/frames/create', [AdminController::class, 'createFrame'])->name('frames.create');
    Route::post('/frames', [AdminController::class, 'storeFrame'])->name('frames.store');
    Route::get('/frames/{frame}/edit', [AdminController::class, 'editFrame'])->name('frames.edit');
    Route::put('/frames/{frame}', [AdminController::class, 'updateFrame'])->name('frames.update');
    Route::delete('/frames/{frame}', [AdminController::class, 'destroyFrame'])->name('frames.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/photos', [AdminController::class, 'photos'])->name('photos');
    Route::delete('/photos/{photostrip}', [AdminController::class, 'destroyPhoto'])->name('photos.destroy');
});

require __DIR__.'/auth.php';
Route::get('/storage/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . ltrim($path, '/'));
    abort_unless(is_file($fullPath), 404);
    return response()->file($fullPath);
})->where('path', '.*');

Route::get('/demo-login/{role}', function (string $role) {
    $isAdmin = $role === 'admin';
    $user = \App\Models\User::updateOrCreate(
        ['email' => $isAdmin ? 'admin@snaptic.id' : 'user@snaptic.id'],
        [
            'name' => $isAdmin ? 'Admin Snaptic' : 'User Demo',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_admin' => $isAdmin,
        ]
    );
    \Illuminate\Support\Facades\Auth::login($user);
    request()->session()->regenerate();
    return redirect()->intended('/');
})->name('demo.login');