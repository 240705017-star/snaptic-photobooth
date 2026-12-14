@extends('layouts.admin')

@section('title', 'Dashboard — Snaptic Studio')

@section('content')
<div class="space-y-8">
    <!-- Header Editorial -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5 pb-2">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FFF8F0] border border-[#E7E2DA] mb-3.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D]">
                    CONTROL ROOM &bull; RINGKASAN STUDIO
                </span>
            </div>
            <h1 class="font-serif text-5xl sm:text-6xl lg:text-[64px] font-medium text-[#141B34] leading-[1.06] tracking-tight leading-[1.08]">
                Ringkasan <span class="italic font-normal text-[#4E131D]">Studio.</span>
            </h1>
            <p class="text-base sm:text-lg text-[#36454F] mt-4 leading-relaxed.5 max-w-xl leading-relaxed">
                Pantau aktivitas pemotretan, koleksi bingkai, dan pengguna terdaftar secara langsung.
            </p>
        </div>

        <a href="{{ route('admin.frames.create') }}"
           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#4E131D] text-[#FFFFFF] text-xs font-semibold shadow-[0_10px_24px_-8px_rgba(78,19,29,0.4)] hover:bg-[#661926] transition self-start sm:self-auto">
            <span>+ Tambah Frame Baru</span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>

    <!-- 4 Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="luxury-card rounded-3xl p-6 transition-all duration-300 hover:-translate-y-0.5 hover:border-[#4E131D]/30">
            <div class="flex items-center justify-between">
                <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F]">Total Pengguna</span>
                <span class="w-7 h-7 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] flex items-center justify-center text-[#4E131D]">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.5"/><path d="M5 19.5c1.6-3.2 4.2-4.8 7-4.8s5.4 1.6 7 4.8"/></svg>
                </span>
            </div>
            <div class="font-serif text-4xl font-medium text-[#141B34] mt-3">
                {{ str_pad(number_format($totalUsers, 0, ',', '.'), 2, '0', STR_PAD_LEFT) }}
            </div>
            <div class="mt-4 pt-3 border-t border-[#E7E2DA] font-mono text-[10px] uppercase tracking-[0.16em] text-[#4E131D]">
                Akun Terdaftar
            </div>
        </div>

        <div class="luxury-card rounded-3xl p-6 transition-all duration-300 hover:-translate-y-0.5 hover:border-[#4E131D]/30">
            <div class="flex items-center justify-between">
                <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F]">Total Foto</span>
                <span class="w-7 h-7 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] flex items-center justify-center text-[#4E131D]">
                    <x-snaptic-icon name="gallery" class="w-3.5 h-3.5" />
                </span>
            </div>
            <div class="font-serif text-4xl font-medium text-[#141B34] mt-3">
                {{ str_pad(number_format($totalPhotos, 0, ',', '.'), 2, '0', STR_PAD_LEFT) }}
            </div>
            <div class="mt-4 pt-3 border-t border-[#E7E2DA] font-mono text-[10px] uppercase tracking-[0.16em] text-[#4E131D]">
                Arsip Photostrip
            </div>
        </div>

        <div class="luxury-card rounded-3xl p-6 transition-all duration-300 hover:-translate-y-0.5 hover:border-[#4E131D]/30">
            <div class="flex items-center justify-between">
                <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F]">Frame Aktif</span>
                <span class="w-7 h-7 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] flex items-center justify-center text-[#4E131D]">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                </span>
            </div>
            <div class="font-serif text-4xl font-medium text-[#141B34] mt-3">
                {{ str_pad($activeFrames, 2, '0', STR_PAD_LEFT) }}
            </div>
            <div class="mt-4 pt-3 border-t border-[#E7E2DA] font-mono text-[10px] uppercase tracking-[0.16em] text-[#4E131D]">
                Katalog Tersedia
            </div>
        </div>

        <div class="luxury-card rounded-3xl p-6 transition-all duration-300 hover:-translate-y-0.5 hover:border-[#4E131D]/30">
            <div class="flex items-center justify-between">
                <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F]">Foto Hari Ini</span>
                <span class="w-7 h-7 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] flex items-center justify-center text-[#4E131D]">
                    <x-snaptic-icon name="camera" class="w-3.5 h-3.5" />
                </span>
            </div>
            <div class="font-serif text-4xl font-medium text-[#141B34] mt-3">
                {{ str_pad($todayPhotos, 2, '0', STR_PAD_LEFT) }}
            </div>
            <div class="mt-4 pt-3 border-t border-[#E7E2DA] font-mono text-[10px] uppercase tracking-[0.16em] text-[#4E131D]">
                Sesi 24 Jam Terakhir
            </div>
        </div>
    </div>

    <!-- Grafik Bar 7 Hari Terakhir -->
    <div class="luxury-card rounded-3xl p-7">
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#4E131D]">Statistik Mingguan</span>
                <h2 class="font-serif text-xl font-medium text-[#141B34] mt-0.5">
                    Foto per Hari <span class="italic font-normal text-[#4E131D]">(7 Hari Terakhir)</span>
                </h2>
            </div>
            <span class="inline-flex items-center gap-1.5 font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] px-3.5 py-1.5 rounded-full bg-[#FFF8F0] border border-[#E7E2DA]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                Real-time
            </span>
        </div>

        @php
            $maxCount = max(collect($chartData)->max('count'), 1);
        @endphp
        <div class="grid grid-cols-7 gap-4 items-end h-44 pt-8 px-2 border-t border-[#E7E2DA]/70">
            @foreach($chartData as $item)
                @php
                    $hasData = $item['count'] > 0;
                    $heightPercent = $hasData ? max(($item['count'] / $maxCount) * 100, 22) : 10;
                @endphp
                <div class="flex flex-col items-center h-full justify-end">
                    <div class="w-full max-w-[44px] rounded-xl transition-all duration-300 relative group border"
                         style="height: {{ $heightPercent }}%; background: {{ $hasData ? 'linear-gradient(180deg, #4E131D 0%, #6D1D2B 100%)' : '#F5EFEA' }}; border-color: {{ $hasData ? '#4E131D' : '#E7E2DA' }};">
                        <span class="opacity-0 group-hover:opacity-100 transition absolute -top-8 left-1/2 -translate-x-1/2 font-mono text-[10px] font-semibold bg-[#141B34] px-2.5 py-0.5 rounded-full text-[#FFFFFF] whitespace-nowrap shadow-sm">
                            {{ $item['count'] }} foto
                        </span>
                    </div>
                    <span class="font-mono text-[11px] {{ $hasData ? 'text-[#141B34] font-semibold' : 'text-[#36454F]' }} mt-3">{{ $item['day'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Tabel Foto Terbaru -->
    <div class="luxury-card rounded-3xl p-7">
        <div class="flex items-center justify-between mb-5">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#4E131D]">Log Studio</span>
                <h2 class="font-serif text-xl font-medium text-[#141B34] mt-0.5">
                    Foto <span class="italic font-normal text-[#4E131D]">Terbaru</span>
                </h2>
            </div>
            <a href="{{ route('admin.photos') }}" class="inline-flex items-center gap-1.5 font-mono text-[11px] text-[#4E131D] hover:underline transition">
                <span>Lihat Semua</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] bg-[#FAF6F0] border-y border-[#E7E2DA]">
                        <th class="py-3 px-4 font-semibold rounded-l-xl">Pengguna</th>
                        <th class="py-3 px-4 font-semibold">Frame</th>
                        <th class="py-3 px-4 font-semibold text-right rounded-r-xl">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E7E2DA]">
                    @forelse($recentPhotos as $photo)
                        <tr class="hover:bg-[#FFF8F0] transition">
                            <td class="py-4 px-4 font-semibold text-[#141B34]">{{ $photo->user->name }}</td>
                            <td class="py-4 px-4 text-[#36454F]">{{ $photo->frame->name }}</td>
                            <td class="py-4 px-4 font-mono text-[11px] text-[#36454F] text-right">
                                {{ $photo->created_at->translatedFormat('d M Y') }} &bull; {{ $photo->created_at->format('H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-[#36454F]">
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