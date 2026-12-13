<section id="beranda" class="relative max-w-7xl mx-auto px-6 pt-14 pb-20 lg:pt-20 lg:pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Editorial Copy -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#1A1E2B] border border-white/10 shadow-[0_8px_20px_rgba(0,0,0,0.75)]">
                <x-snaptic-icon name="sparkle" class="w-3.5 h-3.5 text-[#94A3B8]" />
                <span class="font-mono text-[10px] text-slate-200 uppercase tracking-[0.22em]">Self-Photo &amp; Strip Booth Studio</span>
            </div>

            <h1 class="font-serif text-4xl sm:text-6xl font-bold text-white leading-[1.06] tracking-tight">
                Abadikan momen,<br>
                <span class="italic font-medium text-studio-gradient">dalam balutan klasik.</span>
            </h1>

            <p class="text-slate-300 text-base sm:text-lg max-w-xl leading-relaxed">
                Masuk ke bilik foto digital dengan nuansa studio modern. Dilengkapi <strong class="text-white">Live Photo Motion</strong>, 8 filter real-time, timer fleksibel, dan cetak Twin Strip HD dalam hitungan detik.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-luxury-primary group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-full font-bold text-sm">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#334155]" />
                    <span>Masuk ke Bilik Foto</span>
                    <x-snaptic-icon name="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                </a>
                <a href="#frame-populer"
                   class="group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-full bg-[#171B26] border border-white/12 text-white font-semibold text-sm shadow-[0_12px_24px_rgba(0,0,0,0.85)] hover:border-[#94A3B8]/50 transition">
                    <x-snaptic-icon name="frames" class="w-4 h-4 text-[#CBD5E1]" />
                    <span>Lihat Katalog Frame</span>
                </a>
            </div>

            <div class="grid grid-cols-3 gap-6 pt-6 border-t border-white/10 max-w-md">
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-white">0{{ $totalFrames }}+</div>
                    <div class="font-mono text-[10px] text-slate-400 uppercase tracking-wider mt-1">Koleksi Frame</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-white">Live</div>
                    <div class="font-mono text-[10px] text-slate-400 uppercase tracking-wider mt-1">Motion Clip</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-white">QR</div>
                    <div class="font-mono text-[10px] text-slate-400 uppercase tracking-wider mt-1">Unduh ke HP</div>
                </div>
            </div>
        </div>

        <!-- Right Interactive Mini Booth -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm luxury-card rounded-[2rem] p-5 border border-white/12 shadow-[0_26px_52px_-12px_rgba(6,8,14,0.82)]">
                <!-- Studio Header -->
                <div class="flex items-center justify-between mb-3.5 pb-3 border-b border-white/[0.08]">
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="snaptic-mascot" onclick="triggerMiniSnap()" title="Uji kilat kamera"
                                class="w-9 h-9 rounded-xl bg-[#94A3B8]/15 border border-[#94A3B8]/35 text-[#CBD5E1] flex items-center justify-center hover:bg-[#94A3B8] hover:text-white transition cursor-pointer">
                            <x-snaptic-icon name="aperture" class="w-4 h-4" />
                        </button>
                        <div>
                            <p class="font-serif italic text-sm font-bold text-white">Snaptic Mini Booth</p>
                            <p class="font-mono text-[9px] text-slate-400">Klik shutter untuk uji kilat</p>
                        </div>
                    </div>
                    <span id="demo-pose-badge" data-count="1" class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-[#202536] border border-white/10 text-[#CBD5E1]">
                        Pose #1/4
                    </span>
                </div>

                <!-- Printed Strip Chamber -->
                <div class="relative bg-[#161A26] rounded-2xl p-4 border border-white/[0.08] flex flex-col items-center overflow-hidden">
                    <div id="demo-flash" class="pointer-events-none absolute inset-0 bg-white opacity-0 transition-opacity duration-150 z-20"></div>

                    <!-- Dispenser Slot Bar -->
                    <div class="w-48 h-1.5 rounded-full bg-[#272D40] border border-white/10 mb-3"></div>

                    <div id="demo-strip" class="animate-float w-44 p-2.5 rounded-xl shadow-[0_18px_36px_rgba(6,8,14,0.65)] transition-all duration-300" style="background-color: #FFFFFF;">
                        <div class="space-y-1.5">
                            @foreach(array_slice($samplePortraits, 0, 3) as $idx => $imgUrl)
                                <div class="aspect-[16/10] rounded overflow-hidden bg-slate-900">
                                    <img src="{{ $imgUrl }}" alt="Demo Pose {{ $idx + 1 }}" loading="lazy"
                                         class="demo-photo w-full h-full object-cover transition-all duration-300">
                                </div>
                            @endforeach
                        </div>
                        <div id="demo-strip-label" class="text-center font-serif italic font-bold text-[10px] tracking-[0.22em] mt-2 text-[#090A0F]">
                            SNAPTIC &bull; {{ date('Y') }}
                        </div>
                    </div>
                </div>

                <!-- Interactive Controls (4 Aesthetic Strip Colors + 3 Filters + Shutter) -->
                <div class="mt-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5" title="Ganti warna kertas strip">
                        <button type="button" onclick="setDemoPaper('#FFFFFF','#090A0F')" class="w-5 h-5 rounded-full bg-[#FFFFFF] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#0F121D','#CBD5E1')" class="w-5 h-5 rounded-full bg-[#0F121D] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#E0E7FF','#1E1B4B')" class="w-5 h-5 rounded-full bg-[#E0E7FF] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#ECFDF5','#064E3B')" class="w-5 h-5 rounded-full bg-[#ECFDF5] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                    </div>

                    <div class="flex items-center gap-1 text-[10px] font-mono">
                        <button type="button" onclick="setDemoFilter('none')" class="px-2 py-1 rounded-lg bg-[#1A1E2B] border border-white/10 text-slate-200 hover:border-[#94A3B8]/50 cursor-pointer">Normal</button>
                        <button type="button" onclick="setDemoFilter('sepia(0.35) contrast(1.08)')" class="px-2 py-1 rounded-lg bg-[#1A1E2B] border border-white/10 text-slate-200 hover:border-[#94A3B8]/50 cursor-pointer">Vintage</button>
                        <button type="button" onclick="setDemoFilter('grayscale(1) contrast(1.25)')" class="px-2 py-1 rounded-lg bg-[#1A1E2B] border border-white/10 text-slate-200 hover:border-[#94A3B8]/50 cursor-pointer">Noir</button>
                    </div>

                    <button type="button" onclick="triggerMiniSnap()" title="Jepret Demo"
                            class="w-9 h-9 rounded-full btn-luxury-primary flex items-center justify-center cursor-pointer">
                        <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#334155]" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>