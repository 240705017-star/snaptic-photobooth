<section id="beranda" class="relative max-w-7xl mx-auto px-6 pt-14 pb-20 lg:pt-20 lg:pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Editorial Copy -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#191318] border border-white/10 shadow-[0_8px_20px_rgba(0,0,0,0.75)]">
                <x-snaptic-icon name="sparkle" class="w-3.5 h-3.5 text-[#F47280]" />
                <span class="font-mono text-[10px] text-zinc-200 uppercase tracking-[0.22em]">Self-Photo &amp; Strip Booth Studio</span>
            </div>

            <h1 class="font-serif text-4xl sm:text-6xl font-bold text-white leading-[1.06] tracking-tight">
                Abadikan momen,<br>
                <span class="italic font-medium text-studio-gradient">dalam balutan klasik.</span>
            </h1>

            <p class="text-zinc-300 text-base sm:text-lg max-w-xl leading-relaxed">
                Masuk ke bilik foto digital dengan nuansa studio modern. Dilengkapi <strong class="text-white">Live Photo Motion</strong>, 8 filter real-time, timer fleksibel, dan cetak Twin Strip HD dalam hitungan detik.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-luxury-primary group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-full font-bold text-sm">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#E11D48]" />
                    <span>Masuk ke Bilik Foto</span>
                    <x-snaptic-icon name="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                </a>
                <a href="#frame-populer"
                   class="group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-full bg-[#161115] border border-white/12 text-white font-semibold text-sm shadow-[0_12px_24px_rgba(0,0,0,0.85)] hover:border-[#F47280]/50 transition">
                    <x-snaptic-icon name="frames" class="w-4 h-4 text-[#F47280]" />
                    <span>Lihat Katalog Frame</span>
                </a>
            </div>

            <div class="grid grid-cols-3 gap-6 pt-6 border-t border-white/10 max-w-md">
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-white">0{{ $totalFrames }}+</div>
                    <div class="font-mono text-[10px] text-zinc-400 uppercase tracking-wider mt-1">Koleksi Frame</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-white">Live</div>
                    <div class="font-mono text-[10px] text-zinc-400 uppercase tracking-wider mt-1">Motion Clip</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-white">QR</div>
                    <div class="font-mono text-[10px] text-zinc-400 uppercase tracking-wider mt-1">Unduh ke HP</div>
                </div>
            </div>
        </div>

        <!-- Right Interactive Mini Booth -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm luxury-card rounded-[2rem] p-5 border border-white/12 shadow-[0_32px_64px_-12px_rgba(0,0,0,0.95)]">
                <!-- Studio Header -->
                <div class="flex items-center justify-between mb-3.5 pb-3 border-b border-white/[0.08]">
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="snaptic-mascot" onclick="triggerMiniSnap()" title="Uji kilat kamera"
                                class="w-9 h-9 rounded-xl bg-[#F47280]/15 border border-[#F47280]/35 text-[#F9A8B4] flex items-center justify-center hover:bg-[#F47280] hover:text-white transition cursor-pointer">
                            <x-snaptic-icon name="aperture" class="w-4 h-4" />
                        </button>
                        <div>
                            <p class="font-serif italic text-sm font-bold text-white">Snaptic Mini Booth</p>
                            <p class="font-mono text-[9px] text-zinc-400">Klik shutter untuk uji kilat</p>
                        </div>
                    </div>
                    <span id="demo-pose-badge" data-count="1" class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-[#1E171D] border border-white/10 text-[#F9A8B4]">
                        Pose #1/4
                    </span>
                </div>

                <!-- Printed Strip Chamber -->
                <div class="relative bg-[#090709] rounded-2xl p-4 border border-white/[0.08] flex flex-col items-center overflow-hidden">
                    <div id="demo-flash" class="pointer-events-none absolute inset-0 bg-white opacity-0 transition-opacity duration-150 z-20"></div>

                    <!-- Dispenser Slot Bar -->
                    <div class="w-48 h-1.5 rounded-full bg-[#221A21] border border-white/10 mb-3"></div>

                    <div id="demo-strip" class="animate-float w-44 p-2.5 rounded-xl shadow-[0_22px_40px_rgba(0,0,0,0.95)] transition-all duration-300" style="background-color: #FFFDFB;">
                        <div class="space-y-1.5">
                            @foreach(array_slice($samplePortraits, 0, 3) as $idx => $imgUrl)
                                <div class="aspect-[16/10] rounded overflow-hidden bg-zinc-900">
                                    <img src="{{ $imgUrl }}" alt="Demo Pose {{ $idx + 1 }}" loading="lazy"
                                         class="demo-photo w-full h-full object-cover transition-all duration-300">
                                </div>
                            @endforeach
                        </div>
                        <div id="demo-strip-label" class="text-center font-serif italic font-bold text-[10px] tracking-[0.22em] mt-2 text-[#140B10]">
                            SNAPTIC &bull; {{ date('Y') }}
                        </div>
                    </div>
                </div>

                <!-- Interactive Controls (4 Cute Strip Tones + 3 Filters + Shutter) -->
                <div class="mt-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5" title="Ganti warna kertas strip">
                        <button type="button" onclick="setDemoPaper('#FFFDFB','#140B10')" class="w-5 h-5 rounded-full bg-[#FFFDFB] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#141014','#F9A8B4')" class="w-5 h-5 rounded-full bg-[#141014] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#FCE7F3','#831843')" class="w-5 h-5 rounded-full bg-[#FCE7F3] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#E0F2FE','#0C4A6E')" class="w-5 h-5 rounded-full bg-[#E0F2FE] border border-white/40 hover:scale-110 transition cursor-pointer"></button>
                    </div>

                    <div class="flex items-center gap-1 text-[10px] font-mono">
                        <button type="button" onclick="setDemoFilter('none')" class="px-2 py-1 rounded-lg bg-[#1A1419] border border-white/10 text-zinc-200 hover:border-[#F47280]/50 cursor-pointer">Normal</button>
                        <button type="button" onclick="setDemoFilter('sepia(0.4) contrast(1.08)')" class="px-2 py-1 rounded-lg bg-[#1A1419] border border-white/10 text-zinc-200 hover:border-[#F47280]/50 cursor-pointer">Vintage</button>
                        <button type="button" onclick="setDemoFilter('grayscale(1) contrast(1.25)')" class="px-2 py-1 rounded-lg bg-[#1A1419] border border-white/10 text-zinc-200 hover:border-[#F47280]/50 cursor-pointer">Noir</button>
                    </div>

                    <button type="button" onclick="triggerMiniSnap()" title="Jepret Demo"
                            class="w-9 h-9 rounded-full bg-gradient-to-br from-[#F47280] to-[#E11D48] text-white flex items-center justify-center shadow-[0_6px_16px_rgba(225,29,72,0.4)] hover:scale-105 transition cursor-pointer">
                        <x-snaptic-icon name="aperture" class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>