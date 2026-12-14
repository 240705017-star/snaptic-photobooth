@extends('layouts.admin')

@section('title', 'Dashboard — Snaptic Maison Atelier')

@section('content')
<div>
    <!-- Header Editorial -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#E5C185]">Ringkasan Studio</span>
            <h1 class="font-serif text-4xl font-bold text-[#F5F0E1] tracking-tight mt-1">Dashboard</h1>
            <p class="text-[16px] text-[#CBB8AE] mt-1.5">Pantau aktivitas pemotretan, koleksi bingkai, dan pengguna studio.</p>
        </div>

        <a href="{{ route('admin.frames.create') }}"
           class="inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-gradient-to-r from-[#F5F0E1] to-[#EAD5B5] text-xs font-bold text-[#190208] shadow-md hover:opacity-90 transition self-start sm:self-auto">
            + Tambah Frame Baru
        </a>
    </div>

    <!-- 4 Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-8">
        <div class="luxury-card rounded-3xl p-6 transition hover:-translate-y-0.5 hover:border-[#E5C185]/45">
            <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#CBB8AE]">Total Pengguna</span>
            <div class="font-serif text-3xl font-bold text-[#F5F0E1] mt-2.5">
                {{ number_format($totalUsers, 0, ',', '.') }}
            </div>
            <div class="mt-3 pt-3 border-t border-[#E5C185]/12 font-mono text-[10px] text-[#E5C185]">
                Akun Terdaftar
            </div>
        </div>

        <div class="luxury-card rounded-3xl p-6 transition hover:-translate-y-0.5 hover:border-[#E5C185]/45">
            <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#CBB8AE]">Total Foto</span>
            <div class="font-serif text-3xl font-bold text-[#F5F0E1] mt-2.5">
                {{ number_format($totalPhotos, 0, ',', '.') }}
            </div>
            <div class="mt-3 pt-3 border-t border-[#E5C185]/12 font-mono text-[10px] text-[#E5C185]">
                Arsip Photostrip
            </div>
        </div>

        <div class="luxury-card rounded-3xl p-6 transition hover:-translate-y-0.5 hover:border-[#E5C185]/45">
            <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#CBB8AE]">Frame Aktif</span>
            <div class="font-serif text-3xl font-bold text-[#F5F0E1] mt-2.5">
                {{ $activeFrames }}
            </div>
            <div class="mt-3 pt-3 border-t border-[#E5C185]/12 font-mono text-[10px] text-[#E5C185]">
                Katalog Tersedia
            </div>
        </div>

        <div class="luxury-card rounded-3xl p-6 transition hover:-translate-y-0.5 hover:border-[#E5C185]/45">
            <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#CBB8AE]">Foto Hari Ini</span>
            <div class="font-serif text-3xl font-bold text-[#F5F0E1] mt-2.5">
                {{ $todayPhotos }}
            </div>
            <div class="mt-3 pt-3 border-t border-[#E5C185]/12 font-mono text-[10px] text-[#E5C185]">
                Sesi 24 Jam Terakhir
            </div>
        </div>
    </div>

    <!-- Grafik Bar 7 Hari Terakhir -->
    <div class="luxury-card rounded-3xl p-7 mt-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#E5C185]">Statistik Mingguan</span>
                <h2 class="font-serif text-lg font-bold text-[#F5F0E1] mt-0.5">Foto per Hari (7 Hari Terakhir)</h2>
            </div>
            <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#CBB8AE] px-3 py-1 rounded-full bg-[#0B0103]/70 border border-[#E5C185]/20">
                Real-time
            </span>
        </div>

        @php
            $maxCount = max(collect($chartData)->max('count'), 1);
        @endphp
        <div class="grid grid-cols-7 gap-4 items-end h-44 pt-6 px-2">
            @foreach($chartData as $item)
                @php
                    $heightPercent = $item['count'] > 0 ? max(($item['count'] / $maxCount) * 100, 18) : 10;
                @endphp
                <div class="flex flex-col items-center h-full justify-end">
                    <div class="w-full max-w-[46px] rounded-xl transition-all duration-300 relative group border border-[#E5C185]/40"
                         style="height: {{ $heightPercent }}%; background: {{ $item['count'] > 0 ? 'linear-gradient(180deg, #F5F0E1 0%, #E5C185 100%)' : 'rgba(229, 193, 133, 0.14)' }};">
                        <span class="opacity-0 group-hover:opacity-100 transition absolute -top-7 left-1/2 -translate-x-1/2 font-mono text-[10px] font-bold bg-[#190208] border border-[#E5C185]/40 px-2 py-0.5 rounded-full text-[#F5F0E1] whitespace-nowrap shadow">
                            {{ $item['count'] }} foto
                        </span>
                    </div>
                    <span class="font-mono text-[11px] text-[#CBB8AE] mt-3">{{ $item['day'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Tabel Foto Terbaru -->
    <div class="luxury-card rounded-3xl p-7 mt-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#E5C185]">Log Studio</span>
                <h2 class="font-serif text-lg font-bold text-[#F5F0E1] mt-0.5">Foto Terbaru</h2>
            </div>
            <a href="{{ route('admin.photos') }}" class="font-mono text-[11px] text-[#E5C185] hover:text-[#F5F0E1] transition">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#CBB8AE] border-b border-[#E5C185]/18">
                        <th class="pb-3.5 font-medium">Pengguna</th>
                        <th class="pb-3.5 font-medium">Frame</th>
                        <th class="pb-3.5 font-medium text-right">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5C185]/12">
                    @forelse($recentPhotos as $photo)
                        <tr class="hover:bg-[#E5C185]/5 transition">
                            <td class="py-4 font-semibold text-[#F5F0E1]">{{ $photo->user->name }}</td>
                            <td class="py-4 text-[#CBB8AE]">{{ $photo->frame->name }}</td>
                            <td class="py-4 font-mono text-[11px] text-[#CBB8AE] text-right">
                                {{ $photo->created_at->translatedFormat('d M Y • H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-[#CBB8AE]/70">
                                Belum ada aktivitas foto tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection