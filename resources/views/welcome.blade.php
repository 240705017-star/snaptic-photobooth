@extends('layouts.snapbox')

@section('title', 'Snaptic — Maison de Photographie')

@section('content')
@php
    // Kurasi potret editorial bernuansa studio klasik untuk mengisi slot frame di beranda
    $samplePortraits = [
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80',
    ];

    // Ambil 2 frame koleksi terbaikmu (prioritas yang sudah memiliki overlay PNG custom)
    $customFrames = $popularFrames->filter(fn($f) => !empty($f->overlay_image))->values();
    $heroFrame1 = $customFrames->get(0) ?? $popularFrames->get(0);
    $heroFrame2 = $customFrames->get(1) ?? $popularFrames->get(1) ?? $heroFrame1;
@endphp

<div class="relative overflow-hidden">
    <!-- Subtle Atelier Grid -->
    <div class="absolute inset-0 bg-atelier-grid pointer-events-none"></div>

    <!-- Floating Section Position Indicator (Right Edge) -->
    <div class="hidden xl:flex fixed right-7 top-1/2 -translate-y-1/2 z-40 flex-col items-end gap-4">
        <a href="#beranda" data-spy="beranda" class="group flex items-center gap-2.5 text-[10px] font-mono tracking-[0.2em] uppercase text-[#9E877C] hover:text-[#FCF6EC] transition">
            <span class="opacity-0 group-hover:opacity-100 transition">Beranda</span>
            <span class="w-2 h-2 rounded-full border border-[#E5C185]/60 bg-[#E5C185]/20 group-hover:bg-[#E5C185] transition"></span>
        </a>
        <a href="#fitur" data-spy="fitur" class="group flex items-center gap-2.5 text-[10px] font-mono tracking-[0.2em] uppercase text-[#9E877C] hover:text-[#FCF6EC] transition">
            <span class="opacity-0 group-hover:opacity-100 transition">Keunggulan</span>
            <span class="w-2 h-2 rounded-full border border-[#E5C185]/60 bg-[#E5C185]/20 group-hover:bg-[#E5C185] transition"></span>
        </a>
        <a href="#cara-kerja" data-spy="cara-kerja" class="group flex items-center gap-2.5 text-[10px] font-mono tracking-[0.2em] uppercase text-[#9E877C] hover:text-[#FCF6EC] transition">
            <span class="opacity-0 group-hover:opacity-100 transition">Alur Cetak</span>
            <span class="w-2 h-2 rounded-full border border-[#E5C185]/60 bg-[#E5C185]/20 group-hover:bg-[#E5C185] transition"></span>
        </a>
        <a href="#frame-populer" data-spy="frame-populer" class="group flex items-center gap-2.5 text-[10px] font-mono tracking-[0.2em] uppercase text-[#9E877C] hover:text-[#FCF6EC] transition">
            <span class="opacity-0 group-hover:opacity-100 transition">Koleksi</span>
            <span class="w-2 h-2 rounded-full border border-[#E5C185]/60 bg-[#E5C185]/20 group-hover:bg-[#E5C185] transition"></span>
        </a>
    </div>

    <!-- HERO SECTION -->
    <section id="beranda" class="relative max-w-6xl mx-auto px-6 pt-16 pb-20 lg:pt-24 lg:pb-28">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 items-center">
            <!-- Left Editorial Copy -->
            <div class="lg:col-span-7 space-y-7">
                <div class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#2D0510] to-[#160207] border border-[#E5C185]/35 shadow-[0_10px_24px_rgba(0,0,0,0.75)]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E5C185]"></span>
                    <span class="font-mono text-[10px] text-[#F2E2C9] uppercase tracking-[0.26em]">Bespoke Photobooth Atelier</span>
                </div>

                <h1 class="font-serif text-5xl sm:text-6xl lg:text-[68px] font-bold text-[#FCF6EC] leading-[1.04] tracking-tight drop-shadow-[0_10px_28px_rgba(0,0,0,0.85)]">
                    Abadikan momen,<br>
                    <span class="italic font-normal text-gold-gradient">
                        dalam balutan klasik.
                    </span>
                </h1>

                <p class="text-[#CBB8AE] text-base sm:text-lg max-w-xl leading-relaxed">
                    Masuk ke bilik foto digital eksklusif kami. Ambil pose langsung lewat kamera perangkat atau unggah potret terbaikmu, lalu cetak ke dalam strip bernuansa studio mewah.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2">
                    <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                       class="nav-fast-link btn-luxury-primary group inline-flex items-center justify-center gap-3 px-8 py-4 rounded-full font-bold text-sm hover:-translate-y-0.5">
                        <span>Masuk ke Bilik Foto</span>
                        <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                    </a>

                    <a href="#frame-populer"
                       class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-gradient-to-b from-[#29040D] to-[#130106] border border-[#E5C185]/35 text-[#FCF6EC] font-semibold text-sm shadow-[0_14px_28px_-6px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,255,255,0.12)] hover:border-[#E5C185] active:scale-95 transition">
                        Lihat Katalog Frame
                    </a>
                </div>

                <!-- Editorial Specs -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-[#E5C185]/15 max-w-lg">
                    <div>
                        <div class="font-serif text-3xl font-bold text-[#FCF6EC]">0{{ $totalFrames }}+</div>
                        <div class="font-mono text-[10px] text-[#9E877C] uppercase tracking-wider mt-1.5">Koleksi Frame</div>
                    </div>
                    <div>
                        <div class="font-serif text-3xl font-bold text-[#FCF6EC]">1920px</div>
                        <div class="font-mono text-[10px] text-[#9E877C] uppercase tracking-wider mt-1.5">Resolusi Cetak</div>
                    </div>
                    <div>
                        <div class="font-serif text-3xl font-bold text-[#FCF6EC]">Instan</div>
                        <div class="font-mono text-[10px] text-[#9E877C] uppercase tracking-wider mt-1.5">PNG &amp; JPG Export</div>
                    </div>
                </div>
            </div>

            <!-- Right Interactive Signature Frames Showcase (Dengan Potret Estetik) -->
            <div class="lg:col-span-5 flex justify-center items-center py-4">
                <div onclick="triggerHeroFlash()" title="Klik untuk simulasi kilatan studio!"
                     class="relative w-full max-w-md h-[455px] flex items-center justify-center cursor-pointer select-none group">

                    <!-- Warm Champagne Flash -->
                    <div id="hero-flash" class="pointer-events-none absolute inset-0 bg-[#FFF8EB] opacity-0 rounded-3xl z-30 transition-opacity duration-150"></div>

                    <!-- Decorative Double-Line Arch Frame Behind -->
                    <div class="absolute w-76 h-[415px] rounded-t-full border border-[#E5C185]/30 bg-gradient-to-b from-[#330612]/55 to-[#0D0104]/90 shadow-[0_38px_85px_rgba(0,0,0,0.95),inset_0_1px_0_rgba(255,246,232,0.14)]"></div>
                    <div class="absolute w-[286px] h-[400px] rounded-t-full border border-[#E5C185]/15 pointer-events-none"></div>

                    <!-- Frame 1 (Kiri Belakang): Bingkai Mewah Koleksimu + Contoh Potret -->
                    @if($heroFrame1)
                        <div class="animate-float-left relative z-10 w-44 rounded-xl overflow-hidden border border-[#E5C185]/50 shadow-[0_38px_75px_-15px_rgba(0,0,0,0.98),0_12px_28px_rgba(68,6,22,0.5)]"
                             style="{{ $heroFrame1->overlay_image ? 'aspect-ratio: ' . $heroFrame1->canvas_width . ' / ' . $heroFrame1->canvas_height . ';' : 'padding: 12px;' }} background-color: {{ $heroFrame1->bg_color }};">
                            @if($heroFrame1->overlay_image)
                                @foreach($heroFrame1->slots as $idx => $slot)
                                    @php
                                        $leftPct   = ($slot->x / $heroFrame1->canvas_width) * 100;
                                        $topPct    = ($slot->y / $heroFrame1->canvas_height) * 100;
                                        $widthPct  = ($slot->width / $heroFrame1->canvas_width) * 100;
                                        $heightPct = ($slot->height / $heroFrame1->canvas_height) * 100;
                                        $photoUrl  = $samplePortraits[$idx % count($samplePortraits)];
                                    @endphp
                                    <div class="absolute overflow-hidden z-10"
                                         style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;">
                                        <img src="{{ $photoUrl }}" alt="Editorial Portrait"
                                             class="w-full h-full object-cover contrast-105 brightness-95">
                                    </div>
                                @endforeach
                                <img src="{{ asset('storage/' . $heroFrame1->overlay_image) }}"
                                     alt="{{ $heroFrame1->name }}"
                                     class="absolute inset-0 w-full h-full object-cover pointer-events-none z-20">
                            @else
                                <div class="space-y-2">
                                    @for($i = 0; $i < min($heroFrame1->slot_count, 3); $i++)
                                        <div class="h-24 rounded overflow-hidden border border-[#E5C185]/25">
                                            <img src="{{ $samplePortraits[$i % count($samplePortraits)] }}" alt="Portrait" class="w-full h-full object-cover">
                                        </div>
                                    @endfor
                                </div>
                                <div class="text-center text-[9px] font-serif italic font-bold tracking-[0.25em] mt-2.5" style="color: {{ $heroFrame1->text_color }};">
                                    SNAPTIC
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Frame 2 (Kanan Depan): Bingkai Mewah Kedua Koleksimu + Contoh Potret -->
                    @if($heroFrame2)
                        <div class="animate-float-right relative z-20 w-44 rounded-xl overflow-hidden border border-[#E5C185]/70 shadow-[0_40px_80px_-15px_rgba(0,0,0,0.99)] -ml-7 mt-14"
                             style="{{ $heroFrame2->overlay_image ? 'aspect-ratio: ' . $heroFrame2->canvas_width . ' / ' . $heroFrame2->canvas_height . ';' : 'padding: 12px;' }} background-color: {{ $heroFrame2->bg_color }};">
                            @if($heroFrame2->overlay_image)
                                @foreach($heroFrame2->slots as $idx => $slot)
                                    @php
                                        $leftPct   = ($slot->x / $heroFrame2->canvas_width) * 100;
                                        $topPct    = ($slot->y / $heroFrame2->canvas_height) * 100;
                                        $widthPct  = ($slot->width / $heroFrame2->canvas_width) * 100;
                                        $heightPct = ($slot->height / $heroFrame2->canvas_height) * 100;
                                        $photoUrl  = $samplePortraits[($idx + 3) % count($samplePortraits)];
                                    @endphp
                                    <div class="absolute overflow-hidden z-10"
                                         style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;">
                                        <img src="{{ $photoUrl }}" alt="Editorial Portrait"
                                             class="w-full h-full object-cover contrast-105 brightness-95">
                                    </div>
                                @endforeach
                                <img src="{{ asset('storage/' . $heroFrame2->overlay_image) }}"
                                     alt="{{ $heroFrame2->name }}"
                                     class="absolute inset-0 w-full h-full object-cover pointer-events-none z-20">
                            @else
                                <div class="space-y-2">
                                    @for($i = 0; $i < min($heroFrame2->slot_count, 3); $i++)
                                        <div class="h-24 rounded overflow-hidden border border-[#E5C185]/25">
                                            <img src="{{ $samplePortraits[($i + 3) % count($samplePortraits)] }}" alt="Portrait" class="w-full h-full object-cover">
                                        </div>
                                    @endfor
                                </div>
                                <div class="text-center text-[9px] font-serif italic font-bold tracking-[0.25em] mt-2.5" style="color: {{ $heroFrame2->text_color }};">
                                    SNAPTIC
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Interactive Hint Pill -->
                    <div class="absolute bottom-2 right-2 z-30 px-4 py-1.5 rounded-full bg-gradient-to-r from-[#2D0510] to-[#140106] border border-[#E5C185]/40 flex items-center gap-2 shadow-[0_14px_28px_rgba(0,0,0,0.95)] group-hover:border-[#E5C185] transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#E5C185]"></span>
                        <span class="font-mono text-[10px] text-[#F2E2C9]">Klik untuk tes flash</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- LUXURY MARQUEE TICKER -->
    <div class="border-y border-[#E5C185]/15 bg-gradient-to-r from-[#0B0002] via-[#1E030A] to-[#0B0002] py-3.5 overflow-hidden">
        <div class="animate-marquee flex items-center gap-12 font-mono text-[10px] uppercase tracking-[0.28em] text-[#CBB8AE]">
            <span>Strip 3 Klasik</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Strip 4 Cinema</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Grid 2&times;2 Editorial</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Hitung Mundur Otomatis</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Cetakan PNG &amp; JPG</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Galeri Pribadi</span>
            <span class="text-[#E5C185]">&loz;</span>
            <!-- Duplicate -->
            <span>Strip 3 Klasik</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Strip 4 Cinema</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Grid 2&times;2 Editorial</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Hitung Mundur Otomatis</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Cetakan PNG &amp; JPG</span>
            <span class="text-[#E5C185]">&loz;</span>
            <span>Galeri Pribadi</span>
            <span class="text-[#E5C185]">&loz;</span>
        </div>
    </div>

    <!-- KEUNGGULAN STUDIO -->
    <section id="fitur" class="max-w-6xl mx-auto px-6 pt-28 reveal">
        <div class="text-center max-w-xl mx-auto">
            <span class="font-mono text-[10px] uppercase tracking-[0.28em] text-[#E5C185]">Pengalaman Studio</span>
            <h2 class="font-serif text-4xl sm:text-5xl font-bold text-[#FCF6EC] mt-2 drop-shadow-[0_6px_18px_rgba(0,0,0,0.75)]">
                Dua cara mengabadikan cerita.
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-7 mt-12">
            <!-- Card 1 -->
            <div class="luxury-card rounded-3xl p-9 hover:-translate-y-1">
                <div class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#E5C185]">01 &bull; Live Booth</div>
                <h3 class="font-serif text-2xl font-bold text-[#FCF6EC] mt-3">Jepret Langsung di Tempat</h3>
                <p class="text-sm text-[#CBB8AE] mt-3 leading-relaxed">
                    Gunakan kamera perangkat dengan pengatur waktu otomatis per pose. Dilengkapi kilatan lampu layar hangat agar wajah tampak bercahaya seperti di dalam bilik foto sungguhan.
                </p>
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="nav-fast-link btn-luxury-primary inline-block mt-6 px-6 py-2.5 rounded-full text-xs font-bold">
                    Gunakan Kamera
                </a>
            </div>

            <!-- Card 2 -->
            <div class="luxury-card rounded-3xl p-9 hover:-translate-y-1">
                <div class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#E5C185]">02 &bull; Gallery Upload</div>
                <h3 class="font-serif text-2xl font-bold text-[#FCF6EC] mt-3">Susun dari Galeri Pribadi</h3>
                <p class="text-sm text-[#CBB8AE] mt-3 leading-relaxed">
                    Sudah punya potret favorit bersama pasangan atau sahabat? Unggah langsung dari galeri dan padukan ke dalam tata letak strip pilihanmu secara presisi.
                </p>
                <a href="{{ auth()->check() ? route('frames.index') : route('login') }}"
                   class="nav-fast-link inline-block mt-6 px-6 py-2.5 rounded-full bg-[#1F030B] border border-[#E5C185]/40 text-[#FCF6EC] text-xs font-semibold hover:border-[#E5C185] active:scale-95 transition shadow-md">
                    Pilih Tata Letak
                </a>
            </div>
        </div>
    </section>

    <!-- CARA KERJA -->
    <section id="cara-kerja" class="max-w-6xl mx-auto px-6 pt-28 reveal">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E5C185]/15 pb-6">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.28em] text-[#E5C185]">Alur Cetak</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#FCF6EC] mt-1.5">Tiga langkah sederhana</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
            <div class="luxury-card rounded-2xl p-8 hover:-translate-y-1">
                <span class="font-serif italic text-3xl text-[#E5C185]">I.</span>
                <h3 class="font-serif text-xl font-bold text-[#FCF6EC] mt-3">Pilih Bingkai</h3>
                <p class="text-sm text-[#CBB8AE] mt-2 leading-relaxed">Tentukan gaya Strip 3, Strip 4, atau Grid 2&times;2 dengan palet warna yang sesuai suasana.</p>
            </div>

            <div class="luxury-card rounded-2xl p-8 hover:-translate-y-1">
                <span class="font-serif italic text-3xl text-[#E5C185]">II.</span>
                <h3 class="font-serif text-xl font-bold text-[#FCF6EC] mt-3">Ambil atau Unggah</h3>
                <p class="text-sm text-[#CBB8AE] mt-2 leading-relaxed">Mulai sesi pemotretan beruntun atau masukkan foto pilihan dari penyimpanan perangkatmu.</p>
            </div>

            <div class="luxury-card rounded-2xl p-8 hover:-translate-y-1">
                <span class="font-serif italic text-3xl text-[#E5C185]">III.</span>
                <h3 class="font-serif text-xl font-bold text-[#FCF6EC] mt-3">Simpan &amp; Unduh</h3>
                <p class="text-sm text-[#CBB8AE] mt-2 leading-relaxed">Unduh hasil jadi beresolusi tinggi atau simpan otomatis di arsip Galeri Saya.</p>
            </div>
        </div>
    </section>

    <!-- KOLEKSI FRAME POPULER -->
    <section id="frame-populer" class="max-w-6xl mx-auto px-6 pt-28 pb-12 reveal">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.28em] text-[#E5C185]">Katalog Studio</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#FCF6EC] mt-1.5">Koleksi frame pilihan</h2>
            </div>
            <a href="{{ auth()->check() ? route('frames.index') : route('login') }}"
               class="nav-fast-link font-mono text-xs text-[#E5C185] hover:text-[#FCF6EC] underline underline-offset-4 transition">
                LIHAT SEMUA FRAME &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($popularFrames as $frameIdx => $frame)
                <div class="luxury-card group rounded-3xl p-8 flex flex-col items-center justify-between hover:-translate-y-1.5">
                    <!-- Mini Frame Preview dengan Contoh Potret -->
                    @if($frame->overlay_image)
                        <div class="my-4 relative w-36 rounded-xl overflow-hidden border border-[#E5C185]/45 shadow-[0_26px_50px_rgba(0,0,0,0.95)] group-hover:scale-105 group-hover:-rotate-1 transition-transform duration-300"
                             style="aspect-ratio: {{ $frame->canvas_width }} / {{ $frame->canvas_height }}; background-color: {{ $frame->bg_color }};">
                            @foreach($frame->slots as $slotIdx => $slot)
                                @php
                                    $leftPct   = ($slot->x / $frame->canvas_width) * 100;
                                    $topPct    = ($slot->y / $frame->canvas_height) * 100;
                                    $widthPct  = ($slot->width / $frame->canvas_width) * 100;
                                    $heightPct = ($slot->height / $frame->canvas_height) * 100;
                                    $photoUrl  = $samplePortraits[($frameIdx * 3 + $slotIdx) % count($samplePortraits)];
                                @endphp
                                <div class="absolute overflow-hidden z-10"
                                     style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;">
                                    <img src="{{ $photoUrl }}" alt="Sample" class="w-full h-full object-cover">
                                </div>
                            @endforeach
                            <img src="{{ asset('storage/' . $frame->overlay_image) }}"
                                 alt="{{ $frame->name }}"
                                 class="absolute inset-0 w-full h-full object-cover pointer-events-none z-20">
                        </div>
                    @else
                        <div class="my-4 p-3 rounded-xl shadow-[0_26px_50px_rgba(0,0,0,0.95)] group-hover:scale-105 group-hover:-rotate-1 transition-transform duration-300"
                             style="background-color: {{ $frame->bg_color }};">
                            @if($frame->layout_type === 'Grid 2x2')
                                <div class="grid grid-cols-2 gap-1.5 w-36">
                                    @for($i = 0; $i < 4; $i++)
                                        <div class="h-12 rounded-sm overflow-hidden border border-white/10">
                                            <img src="{{ $samplePortraits[($frameIdx * 2 + $i) % count($samplePortraits)] }}" alt="Sample" class="w-full h-full object-cover">
                                        </div>
                                    @endfor
                                </div>
                            @else
                                <div class="space-y-1.5 w-20">
                                    @for($i = 0; $i < $frame->slot_count; $i++)
                                        <div class="h-11 rounded-sm overflow-hidden border border-white/10">
                                            <img src="{{ $samplePortraits[($frameIdx * 2 + $i) % count($samplePortraits)] }}" alt="Sample" class="w-full h-full object-cover">
                                        </div>
                                    @endfor
                                </div>
                            @endif
                            <div class="text-center text-[7px] font-serif italic font-bold tracking-[0.25em] mt-2.5"
                                 style="color: {{ $frame->text_color }};">
                                SNAPTIC
                            </div>
                        </div>
                    @endif

                    <div class="text-center mt-5 w-full">
                        <span class="font-mono text-[10px] uppercase tracking-widest text-[#9E877C]">
                            {{ $frame->layout_type }} &bull; {{ $frame->slot_count }} Slot
                        </span>
                        <h3 class="font-serif text-xl font-bold text-[#FCF6EC] mt-1">{{ $frame->name }}</h3>

                        <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
                           class="nav-fast-link mt-5 w-full inline-flex items-center justify-center py-3 rounded-full bg-gradient-to-r from-[#320511] to-[#1A0208] border border-[#E5C185]/35 text-[#FCF6EC] text-xs font-semibold shadow-lg group-hover:from-[#FCF6EC] group-hover:to-[#EAD5B5] group-hover:text-[#190208] active:scale-95 transition">
                            Gunakan Frame Ini
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function triggerHeroFlash() {
        const flash = document.getElementById('hero-flash');
        flash.style.opacity = '0.85';
        setTimeout(() => {
            flash.style.opacity = '0';
        }, 150);
    }
</script>
@endpush