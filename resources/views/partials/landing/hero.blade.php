<section id="beranda" class="relative max-w-7xl mx-auto px-6 pt-14 pb-20 lg:pt-20 lg:pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Editorial Copy -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#2B040F] border border-[#E5C185]/40 shadow-[0_8px_22px_rgba(0,0,0,0.75)]">
                <span class="w-2 h-2 rounded-full bg-[#E5C185] animate-ping"></span>
                <span class="font-mono text-[10px] text-[#F7E8D0] uppercase tracking-[0.24em]">Bespoke Photobooth Atelier</span>
            </div>

            <h1 class="font-serif text-4xl sm:text-6xl font-bold text-[#FFF9EE] leading-[1.06] tracking-tight drop-shadow-[0_10px_28px_rgba(0,0,0,0.85)]">
                Abadikan momen,<br>
                <span class="italic font-normal text-gold-gradient">dalam balutan klasik.</span>
            </h1>

            <p class="text-[#D4C2B8] text-base sm:text-lg max-w-xl leading-relaxed">
                Masuk ke bilik foto digital eksklusif kami. Dilengkapi <strong class="text-[#FFF9EE]">Live Photo Motion</strong>, 8 filter studio real-time, timer fleksibel, dan cetak Twin Strip resolusi tinggi dalam hitungan detik.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-luxury-primary group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-full font-bold text-sm">
                    <x-snaptic-icon name="camera" class="w-4 h-4" />
                    <span>Masuk ke Bilik Foto</span>
                    <x-snaptic-icon name="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                </a>
                <a href="#frame-populer"
                   class="group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-full bg-[#1C0209] border border-[#E5C185]/35 text-[#FFF9EE] font-semibold text-sm shadow-[0_10px_24px_rgba(0,0,0,0.75)] hover:border-[#E5C185] transition">
                    <x-snaptic-icon name="frames" class="w-4 h-4 text-[#E5C185] group-hover:scale-110 transition-transform" />
                    <span>Lihat Katalog Frame</span>
                </a>
            </div>

            <div class="grid grid-cols-3 gap-6 pt-6 border-t border-[#E5C185]/15 max-w-md">
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-[#FFF9EE]">0{{ $totalFrames }}+</div>
                    <div class="font-mono text-[10px] text-[#A89286] uppercase tracking-wider mt-1">Koleksi Frame</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-[#FFF9EE]">Live</div>
                    <div class="font-mono text-[10px] text-[#A89286] uppercase tracking-wider mt-1">Motion Clip</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-[#FFF9EE]">QR</div>
                    <div class="font-mono text-[10px] text-[#A89286] uppercase tracking-wider mt-1">Unduh ke HP</div>
                </div>
            </div>
        </div>

        <!-- Right Interactive Mini Booth Machine -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm luxury-card rounded-[2rem] p-5 border border-[#E5C185]/45 shadow-[0_32px_64px_-12px_rgba(0,0,0,0.95),0_0_40px_-10px_rgba(229,193,133,0.18)]">
                <!-- Cute Mascot Header -->
                <div class="flex items-center justify-between mb-3.5 pb-3 border-b border-[#E5C185]/15">
                    <div class="flex items-center gap-2.5">
                        <span id="snaptic-mascot"
                              onclick="triggerMiniSnap()"
                              title="Klik aku!"
                              class="px-3 py-1.5 rounded-2xl bg-gradient-to-br from-[#FFF6E8] to-[#E5C185] text-[#190208] font-mono text-xs font-extrabold tracking-tight shadow-[0_4px_12px_rgba(229,193,133,0.35)] cursor-pointer select-none hover:scale-105 transition-transform">
                            • ‿ •
                        </span>
                        <div>
                            <p class="font-serif italic text-sm font-bold text-[#FFF9EE]">Snaptic Mini Booth</p>
                            <p class="font-mono text-[9px] text-[#A89286]">Klik kamera untuk uji kilat</p>
                        </div>
                    </div>
                    <span id="demo-pose-badge" data-count="1" class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-[#2B040F] border border-[#E5C185]/40 text-[#E5C185] shadow-inner">
                        Pose #1/4
                    </span>
                </div>

                <!-- Printed Strip Chamber -->
                <div class="relative bg-gradient-to-b from-[#080002] to-[#140106] rounded-2xl p-4 border border-[#E5C185]/25 flex flex-col items-center overflow-hidden shadow-inner">
                    <div id="demo-flash" class="pointer-events-none absolute inset-0 bg-[#FFF9EE] opacity-0 transition-opacity duration-150 z-20"></div>

                    <!-- Dispenser Slot Bar -->
                    <div class="w-48 h-2 rounded-full bg-[#2B040F] border border-[#E5C185]/30 mb-3 shadow-[0_4px_12px_rgba(0,0,0,0.9)]"></div>

                    <div id="demo-strip" class="animate-float w-44 p-2.5 rounded-xl shadow-[0_22px_40px_rgba(0,0,0,0.95)] transition-all duration-300" style="background-color: #FCF6EC;">
                        <div class="space-y-1.5">
                            @foreach(array_slice($samplePortraits, 0, 3) as $idx => $imgUrl)
                                <div class="aspect-[16/10] rounded overflow-hidden bg-zinc-900 shadow-sm">
                                    <img src="{{ $imgUrl }}" alt="Demo Pose {{ $idx + 1 }}" loading="lazy"
                                         class="demo-photo w-full h-full object-cover transition-all duration-300">
                                </div>
                            @endforeach
                        </div>
                        <div id="demo-strip-label" class="text-center font-serif italic font-bold text-[10px] tracking-[0.22em] mt-2 text-[#190208]">
                            SNAPTIC • {{ date('Y') }}
                        </div>
                    </div>
                </div>

                <!-- Interactive Controls (4 Paper Colors + 4 Filters + Shutter) -->
                <div class="mt-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5" title="Ganti warna kertas strip">
                        <button type="button" onclick="setDemoPaper('#FCF6EC','#190208')" class="w-5 h-5 rounded-full bg-[#FCF6EC] border border-[#E5C185] shadow hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#190208','#E5C185')" class="w-5 h-5 rounded-full bg-[#190208] border border-[#E5C185] shadow hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#4A0919','#FCF6EC')" class="w-5 h-5 rounded-full bg-[#4A0919] border border-[#E5C185] shadow hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#1F332A','#F3E5C8')" class="w-5 h-5 rounded-full bg-[#1F332A] border border-[#E5C185] shadow hover:scale-110 transition cursor-pointer"></button>
                    </div>

                    <div class="flex items-center gap-1 text-[10px] font-mono">
                        <button type="button" onclick="setDemoFilter('none')" class="px-2 py-1 rounded-lg bg-[#2B040F] border border-[#E5C185]/20 text-[#EADBD0] hover:border-[#E5C185] cursor-pointer">Normal</button>
                        <button type="button" onclick="setDemoFilter('sepia(0.45) contrast(1.08)')" class="px-2 py-1 rounded-lg bg-[#2B040F] border border-[#E5C185]/20 text-[#EADBD0] hover:border-[#E5C185] cursor-pointer">Vintage</button>
                        <button type="button" onclick="setDemoFilter('grayscale(1) contrast(1.25)')" class="px-2 py-1 rounded-lg bg-[#2B040F] border border-[#E5C185]/20 text-[#EADBD0] hover:border-[#E5C185] cursor-pointer">Noir</button>
                    </div>

                    <button type="button" onclick="triggerMiniSnap()" title="Jepret Demo"
                            class="w-9 h-9 rounded-full btn-luxury-primary flex items-center justify-center font-bold text-sm cursor-pointer">
                        <x-snaptic-icon name="camera" class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>