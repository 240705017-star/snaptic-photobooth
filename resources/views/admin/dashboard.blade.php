@extends('layouts.admin')

@section('title', 'Dashboard — Snaptic Studio')

@section('content')
<div class="space-y-9">
    <!-- Header Editorial -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-2">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FFF8F0] border border-[#E7E2DA] mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D]">
                    CONTROL ROOM &bull; RINGKASAN STUDIO
                </span>
            </div>
            <h1 class="font-serif text-5xl sm:text-6xl lg:text-[64px] font-medium text-[#141B34] tracking-tight leading-[1.06]">
                Ringkasan <span class="italic font-normal text-[#4E131D]">Studio.</span>
            </h1>
            <p class="text-base sm:text-lg text-[#36454F] mt-4 max-w-xl leading-relaxed">
                Pantau aktivitas pemotretan, koleksi bingkai, dan pengguna terdaftar secara langsung.
            </p>
        </div>

        <a href="{{ route('photobooth.booth') }}" target="_blank"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] text-[#141B34] text-[13px] font-medium hover:border-[#4E131D]/40 hover:text-[#4E131D] transition self-start sm:mt-1 shrink-0">
            <svg class="w-4 h-4 text-[#4E131D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <circle cx="12" cy="13" r="3"/>
            </svg>
            <span>Buka Bilik Foto</span>
            <span class="text-xs text-[#36454F]">&nearr;</span>
        </a>
    </div>

    <!-- 4 Kartu Statistik Editorial (Konsisten dengan kartu fitur halaman user) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Pengguna -->
        <a href="{{ route('admin.users') }}" class="luxury-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <span class="w-11 h-11 rounded-full bg-[#4E131D] text-[#FFFFFF] flex items-center justify-center ring-4 ring-[#F5EFEA] group-hover:scale-105 transition-transform duration-300">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </span>
                    <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] bg-[#F5EFEA] px-3 py-1 rounded-full">01 &bull; Akun</span>
                </div>
                <div class="font-serif text-4xl sm:text-[42px] font-medium text-[#141B34] tracking-tight leading-none mb-2.5">
                    {{ str_pad(number_format($totalUsers, 0, ',', '.'), 2, '0', STR_PAD_LEFT) }}
                </div>
                <h3 class="font-sans text-base font-semibold text-[#141B34] tracking-tight">Total Pengguna</h3>
                <p class="text-xs text-[#36454F] mt-1 leading-relaxed">Akun studio terdaftar yang memiliki akses ke bilik foto.</p>
            </div>
            <div class="mt-6 pt-3.5 border-t border-[#E7E2DA]/80 flex items-center justify-between text-xs font-medium text-[#4E131D]">
                <span>Kelola Pengguna</span>
                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
            </div>
        </a>

        <!-- Card 2: Total Foto -->
        <a href="{{ route('admin.photos') }}" class="luxury-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <span class="w-11 h-11 rounded-full bg-[#4E131D] text-[#FFFFFF] flex items-center justify-center ring-4 ring-[#F5EFEA] group-hover:scale-105 transition-transform duration-300">
                        <x-snaptic-icon name="gallery" class="w-5 h-5 text-[#FFFFFF]" />
                    </span>
                    <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] bg-[#F5EFEA] px-3 py-1 rounded-full">02 &bull; Arsip</span>
                </div>
                <div class="font-serif text-4xl sm:text-[42px] font-medium text-[#141B34] tracking-tight leading-none mb-2.5">
                    {{ str_pad(number_format($totalPhotos, 0, ',', '.'), 2, '0', STR_PAD_LEFT) }}
                </div>
                <h3 class="font-sans text-base font-semibold text-[#141B34] tracking-tight">Total Photostrip</h3>
                <p class="text-xs text-[#36454F] mt-1 leading-relaxed">Cetakan digital Twin Strip HD tersimpan di galeri.</p>
            </div>
            <div class="mt-6 pt-3.5 border-t border-[#E7E2DA]/80 flex items-center justify-between text-xs font-medium text-[#4E131D]">
                <span>Lihat Hasil Foto</span>
                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
            </div>
        </a>

        <!-- Card 3: Frame Aktif -->
        <a href="{{ route('admin.frames.index') }}" class="luxury-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <span class="w-11 h-11 rounded-full bg-[#4E131D] text-[#FFFFFF] flex items-center justify-center ring-4 ring-[#F5EFEA] group-hover:scale-105 transition-transform duration-300">
                        <x-snaptic-icon name="frames" class="w-5 h-5 text-[#FFFFFF]" />
                    </span>
                    <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] bg-[#F5EFEA] px-3 py-1 rounded-full">03 &bull; Katalog</span>
                </div>
                <div class="font-serif text-4xl sm:text-[42px] font-medium text-[#141B34] tracking-tight leading-none mb-2.5">
                    {{ str_pad($activeFrames, 2, '0', STR_PAD_LEFT) }}
                </div>
                <h3 class="font-sans text-base font-semibold text-[#141B34] tracking-tight">Frame Aktif</h3>
                <p class="text-xs text-[#36454F] mt-1 leading-relaxed">Koleksi bingkai siap pakai di layar bilik foto.</p>
            </div>
            <div class="mt-6 pt-3.5 border-t border-[#E7E2DA]/80 flex items-center justify-between text-xs font-medium text-[#4E131D]">
                <span>Atur Katalog Frame</span>
                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
            </div>
        </a>

        <!-- Card 4: Foto Hari Ini -->
        <a href="{{ route('admin.photos') }}" class="luxury-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between group">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <span class="w-11 h-11 rounded-full bg-[#4E131D] text-[#FFFFFF] flex items-center justify-center ring-4 ring-[#F5EFEA] group-hover:scale-105 transition-transform duration-300">
                        <x-snaptic-icon name="camera" class="w-5 h-5 text-[#FFFFFF]" />
                    </span>
                    <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] bg-[#F5EFEA] px-3 py-1 rounded-full">04 &bull; Hari Ini</span>
                </div>
                <div class="font-serif text-4xl sm:text-[42px] font-medium text-[#141B34] tracking-tight leading-none mb-2.5">
                    {{ str_pad($todayPhotos, 2, '0', STR_PAD_LEFT) }}
                </div>
                <h3 class="font-sans text-base font-semibold text-[#141B34] tracking-tight">Sesi Hari Ini</h3>
                <p class="text-xs text-[#36454F] mt-1 leading-relaxed">Pemotretan aktif dalam 24 jam terakhir.</p>
            </div>
            <div class="mt-6 pt-3.5 border-t border-[#E7E2DA]/80 flex items-center justify-between text-xs font-medium text-[#4E131D]"><span>Pantau Aktivitas</span>
                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
            </div>
        </a>
    </div>

        <!-- Grafik Bar 7 Hari (Kiri) + Bingkai Terpopuler & Pintasan Studio (Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <!-- Kiri (7 kolom): Grafik Bar Minggu Ini (Senin - Minggu, Klik untuk Analitik Lengkap) -->
        <div class="lg:col-span-7 luxury-card rounded-3xl p-7 sm:p-8 flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#4E131D]">Statistik Mingguan</span>
                    <h2 class="font-serif text-2xl font-medium text-[#141B34] mt-1">
                        <a href="{{ route('admin.analytics', ['period' => 'daily']) }}" class="hover:text-[#4E131D] transition">Foto per Hari <span class="italic font-normal text-[#4E131D]">(Sen &ndash; Min)</span></a>
                    </h2>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    <span class="font-mono text-[11px] text-[#36454F] px-3 py-1 rounded-full bg-[#F5EFEA] border border-[#E7E2DA]">
                        Total: <strong class="text-[#141B34]">{{ collect($chartData)->sum('count') }}</strong> foto
                    </span>
                    <a href="{{ route('admin.analytics', ['period' => 'monthly', 'range' => 6]) }}" class="inline-flex items-center gap-1.5 font-mono text-[10px] uppercase tracking-[0.18em] bg-[#4E131D] !text-[#FFFFFF] px-3.5 py-1.5 rounded-full hover:bg-[#3A0D15] transition">
                        <span>Analitik Lengkap</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            @php
                $maxCount = max(collect($chartData)->max('count'), 1);
            @endphp
            <a href="{{ route('admin.analytics', ['period' => 'daily']) }}" title="Klik untuk membuka grafik detail per bulan & per tahun" class="grid grid-cols-7 gap-2.5 sm:gap-3.5 items-end h-48 pt-8 px-1 border-t border-[#E7E2DA]/70 cursor-pointer">
                @foreach($chartData as $item)
                    @php
                        $hasData = $item['count'] > 0;
                        $heightPercent = $hasData ? max(($item['count'] / $maxCount) * 100, 22) : 10;
                    @endphp
                    <div class="flex flex-col items-center h-full justify-end">
                        <div class="w-full max-w-[38px] rounded-xl transition-all duration-300 relative group border"
                             style="height: {{ $heightPercent }}%; background: {{ $hasData ? 'linear-gradient(180deg, #4E131D 0%, #6D1D2B 100%)' : '#F5EFEA' }}; border-color: {{ $hasData ? '#4E131D' : '#E7E2DA' }};">
                            <span class="opacity-0 group-hover:opacity-100 transition absolute -top-8 left-1/2 -translate-x-1/2 font-mono text-[10px] font-semibold bg-[#141B34] px-2.5 py-0.5 rounded-full text-[#FFFFFF] whitespace-nowrap shadow-sm z-10">
                                {{ $item['count'] }} foto
                            </span>
                        </div>
                        <span class="font-mono text-[11px] {{ $hasData ? 'text-[#141B34] font-semibold' : 'text-[#36454F]' }} mt-3">{{ $item['day'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Kanan (5 kolom): Bingkai Terpopuler & Pintasan Studio -->
        <div class="lg:col-span-5 luxury-card rounded-3xl p-7 sm:p-8 flex flex-col justify-between">
                        @php
                $usageMap = collect();
                try {
                    $photoModel = $recentPhotos->first();
                    $photoTable = $photoModel ? $photoModel->getTable() : (
                        \Illuminate\Support\Facades\Schema::hasTable('photostrips') ? 'photostrips' : (
                            \Illuminate\Support\Facades\Schema::hasTable('photos') ? 'photos' : null
                        )
                    );
                    if ($photoTable) {
                        $usageMap = \Illuminate\Support\Facades\DB::table($photoTable)
                            ->selectRaw('frame_id, COUNT(*) as total')
                            ->groupBy('frame_id')
                            ->pluck('total', 'frame_id');
                    }
                } catch (\Throwable $e) {
                    $usageMap = collect();
                }

                $topFrames = \App\Models\Frame::all()
                    ->map(function ($f) use ($usageMap) {
                        $f->photos_count = (int) ($usageMap[$f->id] ?? 0);
                        return $f;
                    })
                    ->sortByDesc('photos_count')
                    ->take(3)
                    ->values();
                $topMax = max($topFrames->max('photos_count') ?? 1, 1);
            @endphp

            <div>
                <div class="flex items-center justify-between gap-2 mb-5">
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#4E131D]">Favorit Studio</span>
                        <h2 class="font-serif text-2xl font-medium text-[#141B34] mt-1">
                            Bingkai <span class="italic font-normal text-[#4E131D]">Terpopuler</span>
                        </h2>
                    </div>
                    <a href="{{ route('admin.frames.index') }}" class="font-mono text-[11px] text-[#4E131D] hover:underline">
                        Semua &rarr;
                    </a>
                </div>

                <div class="space-y-4 pt-4 border-t border-[#E7E2DA]/70">
                    @forelse($topFrames as $idx => $frame)
                        @php
                            $barPct = $frame->photos_count > 0 ? max(($frame->photos_count / $topMax) * 100, 14) : 6;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-semibold text-[#141B34] truncate pr-2">
                                    <span class="font-mono text-[10px] text-[#4E131D] mr-1.5">0{{ $idx + 1 }}</span>
                                    {{ $frame->name }}
                                </span>
                                <span class="font-mono text-[11px] text-[#36454F] shrink-0">
                                    {{ $frame->photos_count }}x dipakai
                                </span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-[#F5EFEA] overflow-hidden border border-[#E7E2DA]/70">
                                <div class="h-full rounded-full transition-all duration-500"
                                     style="width: {{ $barPct }}%; background: {{ $frame->photos_count > 0 ? '#4E131D' : '#D9D1C5' }};"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#36454F] py-4">Belum ada data penggunaan bingkai.</p>
                    @endforelse
                </div>
            </div>

            <!-- Insight Ringkas Studio (Non-duplikatif & Informatif) -->
            @php
                $weeklyTotal = collect($chartData)->sum('count');
                $dailyAvg = number_format($weeklyTotal / 7, 1, ',', '.');
                $usedFramesCount = $usageMap->filter(fn($c) => $c > 0)->count();
                $adoptionPct = $activeFrames > 0 ? round(($usedFramesCount / $activeFrames) * 100) : 0;
            @endphp
            <div class="mt-6 pt-4 border-t border-[#E7E2DA]/70 grid grid-cols-2 gap-2.5">
                <div class="px-3.5 py-2.5 rounded-2xl bg-[#FAF6F0] border border-[#E7E2DA]/80">
                    <p class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#36454F]">Rata-rata / Hari</p>
                    <p class="font-serif text-lg font-semibold text-[#141B34] mt-0.5">{{ $dailyAvg }} <span class="font-sans text-[11px] font-normal text-[#36454F]">sesi</span></p>
                </div>
                <div class="px-3.5 py-2.5 rounded-2xl bg-[#FAF6F0] border border-[#E7E2DA]/80">
                    <p class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#36454F]">Adopsi Frame</p>
                    <p class="font-serif text-lg font-semibold text-[#4E131D] mt-0.5">{{ $adoptionPct }}% <span class="font-sans text-[11px] font-normal text-[#36454F]">terpakai</span></p>
                </div>
            </div>
        </div>
    </div>

    

    <!-- Tabel Foto Terbaru -->
    <div class="luxury-card rounded-3xl p-7 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#4E131D]">Log Studio</span>
                <h2 class="font-serif text-2xl font-medium text-[#141B34] mt-1">
                    Foto <span class="italic font-normal text-[#4E131D]">Terbaru</span>
                </h2>
            </div>
            <a href="{{ route('admin.photos') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] text-xs font-medium text-[#4E131D] hover:bg-[#4E131D] hover:text-[#FFFFFF] transition">
                <span>Lihat Semua</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] bg-[#FAF6F0] border-y border-[#E7E2DA]">
                        <th class="py-3.5 px-4 font-semibold rounded-l-xl">Pengguna</th>
                        <th class="py-3.5 px-4 font-semibold">Frame</th>
                        <th class="py-3.5 px-4 font-semibold text-right rounded-r-xl">Tanggal</th>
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