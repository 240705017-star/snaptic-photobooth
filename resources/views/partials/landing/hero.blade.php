@php
    $safeTotalFrames = $totalFrames ?? (isset($frames) ? count($frames) : (isset($featuredFrames) ? count($featuredFrames) : 14));
    $safePortraits = $samplePortraits ?? [
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80',
    ];
@endphp

<section id="beranda" class="relative overflow-hidden bg-gradient-to-br from-[#0E222B] via-[#142F3B] to-[#0B1B22] text-white pt-12 pb-20 lg:pt-16 lg:pb-24">
    <!-- Ambient Optical Glow & Glass Lens Orb -->
    <div class="pointer-events-none absolute -top-24 right-1/4 w-[480px] h-[480px] rounded-full bg-[#2C5B6E]/25 blur-3xl"></div>
    <div class="pointer-events-none hidden lg:flex lens-orb absolute -right-16 top-1/2 -translate-y-1/2 w-64 h-64 rounded-full items-center justify-center p-8 text-center">
        <div class="space-y-2">
            <p class="font-serif italic text-lg text-white/90 leading-snug">Presisi lensa studio di setiap jepretan.</p>
            <span class="inline-flex w-7 h-7 rounded-full border border-white/25 items-center justify-center text-[#E8D5BE]">
                <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
            </span>
        </div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Editorial Copy -->
        <div class="lg:col-span-7 space-y-6">
            <div class="flex items-center gap-3 font-mono text-[10px] tracking-[0.26em] text-[#E8D5BE] uppercase">
                <span>01</span>
                <span class="w-8 h-[1px] bg-[#E8D5BE]/45"></span>
                <span>ESTETIKA &bull; LIVE MOTION &bull; STUDIO</span>
            </div>

            <h1 class="font-serif text-5xl sm:text-7xl font-normal text-white leading-[1.02] tracking-tight">
                Lebih dari<br>
                <span class="italic text-[#E8D5BE]">sekadar foto strip.</span>
            </h1>

            <p class="text-white/75 text-base sm:text-lg max-w-lg leading-relaxed font-normal">
                Masuk ke bilik foto digital berestetika galeri modern. Dilengkapi <span class="text-white font-medium">Live Photo Motion</span>, 8 filter sinematik real-time, dan cetak Twin Strip HD dalam hitungan detik.
            </p>

            <div class="flex flex-wrap items-center gap-5 pt-2">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-champagne inline-flex items-center gap-3 pl-6 pr-2 py-2 rounded-full text-xs font-semibold tracking-wider uppercase">
                    <span>Masuk Bilik Foto</span>
                    <span class="w-8 h-8 rounded-full bg-[#0E222B] text-[#E8D5BE] flex items-center justify-center">
                        <x-snaptic-icon name="arrow-right" class="w-4 h-4" />
                    </span>
                </a>
                <a href="#katalog"
                   class="font-mono text-[11px] tracking-[0.2em] uppercase text-white/85 hover:text-[#E8D5BE] pb-1 border-b border-white/30 hover:border-[#E8D5BE] transition">
                    Lihat Katalog Frame
                </a>
            </div>

            <!-- Numbered Section Indicator (01 02 03) -->
            <div class="flex items-center gap-4 pt-8 font-mono text-xs">
                <a href="#beranda" class="text-white font-semibold pb-1 border-b-2 border-[#E8D5BE]">01</a>
                <a href="#katalog" class="text-white/45 hover:text-white transition pb-1">02</a>
                <a href="#pengalaman" class="text-white/45 hover:text-white transition pb-1">03</a>
            </div>
        </div>

        <!-- Right Glassmorphic Mini Booth Card -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm rounded-[2rem] p-5 bg-white/[0.07] backdrop-blur-md border border-white/15 shadow-[0_28px_60px_-12px_rgba(6,16,20,0.65)]">
                <div class="flex items-center justify-between mb-3.5 pb-3 border-b border-white/10">
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="snaptic-mascot" onclick="triggerMiniSnap()" title="Uji kilat kamera"
                                class="w-9 h-9 rounded-full bg-white/10 border border-white/20 text-[#E8D5BE] flex items-center justify-center hover:bg-[#E8D5BE] hover:text-[#0E222B] transition cursor-pointer">
                            <x-snaptic-icon name="aperture" class="w-4 h-4" />
                        </button>
                        <div>
                            <p class="font-serif italic text-lg leading-none text-white">Snaptic Mini Booth</p>
                            <p class="font-mono text-[9px] text-white/60 mt-1">Klik shutter untuk uji kilat</p>
                        </div>
                    </div>
                    <span id="demo-pose-badge" data-count="1" class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-[#E8D5BE]">
                        Pose #1/4
                    </span>
                </div>

                <div class="relative bg-[#0B1A21]/80 rounded-2xl p-4 border border-white/10 flex flex-col items-center overflow-hidden">
                    <div id="demo-flash" class="pointer-events-none absolute inset-0 bg-white opacity-0 transition-opacity duration-150 z-20"></div>
                    <div class="w-44 h-1.5 rounded-full bg-white/15 mb-3"></div>

                    <div id="demo-strip" class="animate-float w-44 p-2.5 rounded-xl shadow-[0_20px_40px_rgba(0,0,0,0.45)] transition-all duration-300" style="background-color: #FFFFFF;">
                        <div class="space-y-1.5">
                            @foreach(array_slice($safePortraits, 0, 3) as $idx => $imgUrl)
                                <div class="aspect-[16/10] rounded-lg overflow-hidden bg-slate-200">
                                    <img src="{{ $imgUrl }}" alt="Demo Pose {{ $idx + 1 }}" loading="lazy"
                                         class="demo-photo w-full h-full object-cover transition-all duration-300">
                                </div>
                            @endforeach
                        </div>
                        <div id="demo-strip-label" class="text-center font-serif italic text-xs tracking-[0.2em] mt-2 text-[#0E222B]">
                            SNAPTIC &bull; {{ date('Y') }}
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5" title="Ganti warna kertas strip">
                        <button type="button" onclick="setDemoPaper('#FFFFFF','#0E222B')" class="w-5 h-5 rounded-full bg-[#FFFFFF] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#0E222B','#E8D5BE')" class="w-5 h-5 rounded-full bg-[#0E222B] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#E8D5BE','#0E222B')" class="w-5 h-5 rounded-full bg-[#E8D5BE] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                    </div>

                    <div class="flex items-center gap-1 text-[10px] font-mono">
                        <button type="button" onclick="setDemoFilter('none')" class="px-2 py-1 rounded-full bg-white/10 border border-white/15 text-white hover:border-[#E8D5BE] cursor-pointer">Normal</button>
                        <button type="button" onclick="setDemoFilter('sepia(0.35) contrast(1.08)')" class="px-2 py-1 rounded-full bg-white/10 border border-white/15 text-white hover:border-[#E8D5BE] cursor-pointer">Vintage</button>
                        <button type="button" onclick="setDemoFilter('grayscale(1) contrast(1.25)')" class="px-2 py-1 rounded-full bg-white/10 border border-white/15 text-white hover:border-[#E8D5BE] cursor-pointer">Noir</button>
                    </div>

                    <button type="button" onclick="triggerMiniSnap()" title="Jepret Demo"
                            class="w-9 h-9 rounded-full btn-champagne flex items-center justify-center cursor-pointer">
                        <x-snaptic-icon name="aperture" class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>