<section id="beranda" class="relative max-w-7xl mx-auto px-6 pt-14 pb-20 lg:pt-20 lg:pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Editorial Copy -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#141115] border border-white/10 shadow-[0_8px_20px_rgba(0,0,0,0.8)]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#D4D7DF]"></span>
                <span class="font-mono text-[10px] text-[#D4D4D8] uppercase tracking-[0.24em]">Bespoke Photobooth Atelier</span>
            </div>

            <h1 class="font-serif text-4xl sm:text-6xl font-bold text-[#FFFFFF] leading-[1.06] tracking-tight">
                Abadikan momen,<br>
                <span class="italic font-normal text-gold-gradient">dalam balutan klasik.</span>
            </h1>

            <p class="text-[#A1A1AA] text-base sm:text-lg max-w-xl leading-relaxed">
                Masuk ke bilik foto digital eksklusif kami. Dilengkapi <strong class="text-[#FFFFFF]">Live Photo Motion</strong>, 8 filter studio real-time, timer fleksibel, dan cetak Twin Strip resolusi tinggi dalam hitungan detik.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-luxury-primary group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-full font-bold text-sm">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                    <span>Masuk ke Bilik Foto</span>
                    <x-snaptic-icon name="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                </a>
                <a href="#frame-populer"
                   class="group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-full bg-[#110E12] border border-white/12 text-[#FFFFFF] font-semibold text-sm shadow-[0_12px_24px_rgba(0,0,0,0.85)] hover:border-[#D4D7DF]/45 transition">
                    <x-snaptic-icon name="frames" class="w-4 h-4 text-[#D4D7DF]" />
                    <span>Lihat Katalog Frame</span>
                </a>
            </div>

            <div class="grid grid-cols-3 gap-6 pt-6 border-t border-white/10 max-w-md">
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-[#FFFFFF]">0{{ $totalFrames }}+</div>
                    <div class="font-mono text-[10px] text-[#71717A] uppercase tracking-wider mt-1">Koleksi Frame</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-[#FFFFFF]">Live</div>
                    <div class="font-mono text-[10px] text-[#71717A] uppercase tracking-wider mt-1">Motion Clip</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-[#FFFFFF]">QR</div>
                    <div class="font-mono text-[10px] text-[#71717A] uppercase tracking-wider mt-1">Unduh ke HP</div>
                </div>
            </div>
        </div>

        <!-- Right Interactive Mini Booth Machine (Clean Dark Shadow, Zero Yellow Glow) -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm luxury-card rounded-[2rem] p-5 border border-white/12 shadow-[0_32px_64px_-12px_rgba(0,0,0,0.96)]">
                <!-- Studio Header -->
                <div class="flex items-center justify-between mb-3.5 pb-3 border-b border-white/[0.08]">
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="snaptic-mascot" onclick="triggerMiniSnap()" title="Uji kilat kamera"
                                class="w-9 h-9 rounded-xl bg-[#181419] border border-[#D4D7DF]/35 text-[#D4D7DF] flex items-center justify-center hover:border-[#FFFFFF] transition cursor-pointer">
                            <x-snaptic-icon name="aperture" class="w-4 h-4" />
                        </button>
                        <div>
                            <p class="font-serif italic text-sm font-bold text-[#FFFFFF]">Snaptic Mini Booth</p>
                            <p class="font-mono text-[9px] text-[#71717A]">Klik shutter untuk uji kilat</p>
                        </div>
                    </div>
                    <span id="demo-pose-badge" data-count="1" class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-[#1C030A] border border-white/10 text-[#D4D7DF]">
                        Pose #1/4
                    </span>
                </div>

                <!-- Printed Strip Chamber -->
                <div class="relative bg-[#050405] rounded-2xl p-4 border border-white/[0.08] flex flex-col items-center overflow-hidden">
                    <div id="demo-flash" class="pointer-events-none absolute inset-0 bg-[#FFFFFF] opacity-0 transition-opacity duration-150 z-20"></div>

                    <!-- Dispenser Slot Bar -->
                    <div class="w-48 h-1.5 rounded-full bg-[#1F030B] border border-white/10 mb-3"></div>

                    <div id="demo-strip" class="animate-float w-44 p-2.5 rounded-xl shadow-[0_22px_40px_rgba(0,0,0,0.95)] transition-all duration-300" style="background-color: #FFFFFF;">
                        <div class="space-y-1.5">
                            @foreach(array_slice($samplePortraits, 0, 3) as $idx => $imgUrl)
                                <div class="aspect-[16/10] rounded overflow-hidden bg-zinc-900">
                                    <img src="{{ $imgUrl }}" alt="Demo Pose {{ $idx + 1 }}" loading="lazy"
                                         class="demo-photo w-full h-full object-cover transition-all duration-300">
                                </div>
                            @endforeach
                        </div>
                        <div id="demo-strip-label" class="text-center font-serif italic font-bold text-[10px] tracking-[0.22em] mt-2 text-[#160207]">
                            SNAPTIC • {{ date('Y') }}
                        </div>
                    </div>
                </div>

                <!-- Interactive Controls -->
                <div class="mt-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5" title="Ganti warna kertas strip">
                        <button type="button" onclick="setDemoPaper('#FFFFFF','#160207')" class="w-5 h-5 rounded-full bg-[#FFFFFF] border border-white/30 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#140207','#D4D7DF')" class="w-5 h-5 rounded-full bg-[#140207] border border-white/30 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#3D0716','#FFFFFF')" class="w-5 h-5 rounded-full bg-[#3D0716] border border-white/30 hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#192B23','#EFE2C8')" class="w-5 h-5 rounded-full bg-[#192B23] border border-white/30 hover:scale-110 transition cursor-pointer"></button>
                    </div>

                    <div class="flex items-center gap-1 text-[10px] font-mono">
                        <button type="button" onclick="setDemoFilter('none')" class="px-2 py-1 rounded-lg bg-[#141115] border border-white/10 text-[#D4D4D8] hover:border-[#D4D7DF]/40 cursor-pointer">Normal</button>
                        <button type="button" onclick="setDemoFilter('sepia(0.45) contrast(1.08)')" class="px-2 py-1 rounded-lg bg-[#141115] border border-white/10 text-[#D4D4D8] hover:border-[#D4D7DF]/40 cursor-pointer">Vintage</button>
                        <button type="button" onclick="setDemoFilter('grayscale(1) contrast(1.25)')" class="px-2 py-1 rounded-lg bg-[#141115] border border-white/10 text-[#D4D4D8] hover:border-[#D4D7DF]/40 cursor-pointer">Noir</button>
                    </div>

                    <button type="button" onclick="triggerMiniSnap()" title="Jepret Demo"
                            class="w-9 h-9 rounded-full btn-luxury-primary flex items-center justify-center cursor-pointer">
                        <x-snaptic-icon name="aperture" class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>