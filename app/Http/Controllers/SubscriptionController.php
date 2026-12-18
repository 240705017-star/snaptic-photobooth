<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $plans = [
            'weekly' => [
                'name' => 'Mingguan',
                'price' => 15000,
                'duration' => '7 Hari',
                'days' => 7,
                'badge' => 'Fleksibel',
                'desc' => 'Cocok untuk acara spesial, pesta, atau liburan singkat.',
                'features' => ['Akses semua template Premium', 'Download HD tanpa watermark', 'Filter eksklusif Studio'],
            ],
            'monthly' => [
                'name' => 'Bulanan',
                'price' => 39000,
                'duration' => '30 Hari',
                'days' => 30,
                'badge' => 'Paling Populer',
                'desc' => 'Pilihan favorit untuk pemotretan rutin & konten sosial media.',
                'features' => ['Akses semua template Premium', 'Download HD tanpa watermark', 'Filter eksklusif Studio', 'Prioritas rilis frame baru'],
            ],
            'yearly' => [
                'name' => 'Tahunan',
                'price' => 299000,
                'duration' => '365 Hari',
                'days' => 365,
                'badge' => 'Hemat 36%',
                'desc' => 'Akses penuh sepanjang tahun dengan harga paling ekonomis.',
                'features' => ['Semua fitur paket Bulanan', 'Hemat Rp169.000 per tahun', 'Akses awal koleksi seasonal'],
            ],
        ];

        return view('pricing', compact('plans'));
    }

    public function startTrial(Request $request)
    {
        $user = $request->user();

        if (!$user->canStartTrial()) {
            return back()->with('error', 'Akun kamu sudah pernah menggunakan uji coba gratis 7 hari.');
        }

        $user->update([
            'subscription_plan' => 'trial',
            'subscription_expires_at' => now()->addDays(7),
            'has_used_trial' => true,
        ]);

        return redirect()->route('frames.index')->with('success', 'Selamat! Uji coba gratis 7 hari Snaptic Pro sudah aktif.');
    }

    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'plan' => 'required|in:weekly,monthly,yearly',
        ]);

        $daysMap = ['weekly' => 7, 'monthly' => 30, 'yearly' => 365];
        $user = $request->user();
        $baseDate = ($user->isPro()) ? $user->subscription_expires_at : now();

        $user->update([
            'subscription_plan' => $validated['plan'],
            'subscription_expires_at' => $baseDate->copy()->addDays($daysMap[$validated['plan']]),
        ]);

        return redirect()->route('frames.index')->with('success', 'Langganan Snaptic Pro berhasil diaktifkan!');
    }
}