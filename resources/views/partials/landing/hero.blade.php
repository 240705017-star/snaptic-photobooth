@php
    $safeTotalFrames = $totalFrames ?? (isset($frames) ? count($frames) : (isset($featuredFrames) ? count($featuredFrames) : 14));
    $safePortraits = $samplePortraits ?? [
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80',
    ];
@endphp

<section id="beranda" class="relative   pt-14 pb-20 lg:pt-20 lg:pb-24 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Editorial Copy -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#FFFFFF] luxury-card border border-[#E7E2DA]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] font-medium text-[#4E131D] uppercase tracking-[0.22em]">Koleksi Studio &bull; Self-Photo Booth</span>
            </div>

            <h1 class="font-serif text-4xl sm:text-6xl font-medium text-[#141B34] leading-[1.08] tracking-tight">
                Abadikan momen,<br>
                <span class="font-serif italic font-normal text-[#4E131D] text-5xl sm:text-[68px]">dalam bingkai.</span>
            </h1>

            <p class="text-[#36454F] text-base sm:text-lg max-w-xl leading-relaxed">
                Bilik foto digital berestetika editorial yang hangat dan berkelas. Dilengkapi <strong class="text-[#141B34] font-medium">Live Photo Motion</strong>, 8 filter sinematik, dan cetak Twin Strip HD dalam hitungan detik.
            </p>

            <div class="flex flex-wrap items-center gap-3.5 pt-1">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-burgundy group inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full font-medium text-sm">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                    <span>Masuk ke Bilik Foto</span>
                    <x-snaptic-icon name="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                </a>
                <a href="#katalog"
                   class="group inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-[#FFFFFF] luxury-card border border-[#E7E2DA] text-[#141B34] font-medium text-sm hover:border-[#4E131D]/50 transition">
                    <x-snaptic-icon name="frames" class="w-4 h-4 text-[#4E131D]" />
                    <span>Lihat Koleksi</span>
                </a>
            </div>

            <div class="grid grid-cols-3 gap-6 pt-6 border-t border-[#E7E2DA] max-w-md">
                <div>
                    <div class="font-serif italic text-3xl sm:text-4xl text-[#141B34]">0{{ $safeTotalFrames }}+</div>
                    <div class="font-mono text-[10px] text-[#36454F] uppercase tracking-wider mt-1">Koleksi Frame</div>
                </div>
                <div>
                    <div class="font-serif italic text-3xl sm:text-4xl text-[#4E131D]">Live</div>
                    <div class="font-mono text-[10px] text-[#36454F] uppercase tracking-wider mt-1">Motion Clip</div>
                </div>
                <div>
                    <div class="font-serif italic text-3xl sm:text-4xl text-[#141B34]">QR</div>
                    <div class="font-mono text-[10px] text-[#36454F] uppercase tracking-wider mt-1">Unduh ke HP</div>
                </div>
            </div>
        </div>

        <!-- Right Interactive Mini Booth (Warm Sand & Burgundy Accent) -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm luxury-card snaptic-card-shadow rounded-[2rem] p-5">
                <div class="flex items-center justify-between mb-3.5 pb-3 border-b border-[#FFF8F0]">
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="snaptic-mascot" onclick="triggerMiniSnap()" title="Uji kilat kamera"
                                class="w-9 h-9 rounded-full bg-[#4E131D] text-[#FFFFFF] snaptic-cta-shadow snaptic-cta-shadow flex items-center justify-center hover:bg-[#141B34] transition cursor-pointer">
                            <x-snaptic-icon name="aperture" class="w-4 h-4" />
                        </button>
                        <div>
                            <p class="font-serif italic text-lg leading-none text-[#141B34]">Snaptic Mini Booth</p>
                            <p class="font-mono text-[9px] text-[#36454F] mt-1">Klik shutter untuk uji kilat</p>
                        </div><span class="ml-auto inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F7F3EC] border border-[#C8A45D]/40 font-mono text-[9px] uppercase tracking-[0.2em] text-[#4E131D] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-[#4E131D] animate-pulse"></span>Studio</span>
                    </div>
                    </div>

                <!-- Warm Sand Chamber -->
                <div class="relative bg-gradient-to-br from-[#59171B] via-[#9A5349] to-[#FED7B8] rounded-2xl p-4 border border-[#59171B]/20 shadow-inner flex flex-col items-center overflow-hidden">
                    <div id="demo-flash" class="pointer-events-none absolute inset-0 bg-white opacity-0 transition-opacity duration-150 z-20"></div>
                    <div class="w-44 h-1.5 rounded-full bg-[#FED7B8]/60 mb-3"></div>

                    <div id="demo-strip" class="animate-float w-44 p-2.5 rounded-xl shadow-[0_18px_36px_-10px_rgba(27,20,22,0.16)] border border-[#E7E2DA] transition-all duration-300" style="background-color: #FFFFFF;">
                        <div class="space-y-1.5">
                            @foreach(array_slice($safePortraits, 0, 3) as $idx => $imgUrl)
                                <div class="aspect-[16/10] rounded-lg overflow-hidden bg-transparent">
                                    <img src="{{ $imgUrl }}" alt="Demo Pose {{ $idx + 1 }}" loading="lazy"
                                         class="demo-photo w-full h-full object-cover transition-all duration-300">
                                </div>
                            @endforeach
                        </div>
                        <div id="demo-strip-label" class="text-center font-serif italic text-xs tracking-[0.18em] mt-2 text-[#141B34]">
                            SNAPTIC &bull; {{ date('Y') }}
                        </div>
                    </div>
                </div>

                <!-- Controls (Ivory, Burgundy, Espresso Paper Swatches + Filters + Burgundy Shutter) -->
                <div class="mt-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5" title="Ganti warna kertas strip">
                        <button type="button" onclick="setDemoPaper('#FFFFFF','#141B34')" class="w-5 h-5 rounded-full bg-[#FFFFFF] border border-[#9E7B36] hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#4E131D','#F8F8F6')" class="w-5 h-5 rounded-full bg-[#4E131D] border border-[#9E7B36] hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#FFF8F0','#141B34')" class="w-5 h-5 rounded-full bg-[#FFFFFF] luxury-card border border-[#9E7B36] hover:scale-110 transition cursor-pointer"></button>
                    </div>

                    <div class="flex items-center gap-1 text-[10px] font-mono">
                        <button type="button" onclick="setDemoFilter('none')" class="px-2 py-1 rounded-full bg-[#FFFFFF] luxury-card text-[#141B34] hover:bg-[#4E131D] hover:text-[#F8F8F6] transition cursor-pointer">Normal</button>
                        <button type="button" onclick="setDemoFilter('sepia(0.35) contrast(1.08)')" class="px-2 py-1 rounded-full bg-[#FFFFFF] luxury-card text-[#141B34] hover:bg-[#4E131D] hover:text-[#F8F8F6] transition cursor-pointer">Vintage</button>
                        <button type="button" onclick="setDemoFilter('grayscale(1) contrast(1.25)')" class="px-2 py-1 rounded-full bg-[#FFFFFF] luxury-card text-[#141B34] hover:bg-[#4E131D] hover:text-[#F8F8F6] transition cursor-pointer">Noir</button>
                    </div>

                    <button type="button" onclick="triggerMiniSnap()" title="Jepret Demo"
                            class="w-9 h-9 rounded-full btn-burgundy flex items-center justify-center cursor-pointer">
                        <x-snaptic-icon name="aperture" class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>