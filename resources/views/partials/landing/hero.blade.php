<section id="beranda" class="relative max-w-6xl mx-auto px-6 pt-14 pb-20 lg:pt-20 lg:pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Copy -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#24030B] border border-[#E5C185]/35">
                <span class="w-2 h-2 rounded-full bg-[#E5C185] animate-ping"></span>
                <span class="font-mono text-[10px] text-[#F2E2C9] uppercase tracking-[0.24em]">Bespoke Photobooth Atelier</span>
            </div>

            <h1 class="font-serif text-4xl sm:text-6xl font-bold text-[#FCF6EC] leading-[1.06] tracking-tight">
                Abadikan momen,<br>
                <span class="italic font-normal text-gold-gradient">dalam balutan klasik.</span>
            </h1>

            <p class="text-[#CBB8AE] text-base sm:text-lg max-w-xl leading-relaxed">
                Masuk ke bilik foto digital eksklusif kami. Dilengkapi <strong class="text-[#FCF6EC]">Live Photo Motion</strong>, 8 filter studio real-time, timer otomatis, dan cetak Twin Strip resolusi tinggi dalam hitungan detik.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-luxury-primary group inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full font-bold text-sm">
                    <span>Masuk ke Bilik Foto</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </a>
                <a href="#frame-populer"
                   class="inline-flex items-center justify-center px-7 py-3.5 rounded-full bg-[#180207] border border-[#E5C185]/35 text-[#FCF6EC] font-semibold text-sm hover:border-[#E5C185] transition">
                    Lihat Katalog Frame
                </a>
            </div>

            <div class="grid grid-cols-3 gap-6 pt-6 border-t border-[#E5C185]/15 max-w-md">
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-[#FCF6EC]">0{{ $totalFrames }}+</div>
                    <div class="font-mono text-[10px] text-[#9E877C] uppercase tracking-wider mt-1">Koleksi Frame</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-[#FCF6EC]">Live</div>
                    <div class="font-mono text-[10px] text-[#9E877C] uppercase tracking-wider mt-1">Motion Clip</div>
                </div>
                <div>
                    <div class="font-serif text-2xl sm:text-3xl font-bold text-[#FCF6EC]">QR</div>
                    <div class="font-mono text-[10px] text-[#9E877C] uppercase tracking-wider mt-1">Unduh ke HP</div>
                </div>
            </div>
        </div>

        <!-- Right Interactive Mini Booth Machine -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm luxury-card rounded-3xl p-5 border border-[#E5C185]/40">
                <!-- Cute Mascot Badge -->
                <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-[#E5C185]/15">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-xl bg-[#E5C185] text-[#190208] font-mono text-xs font-extrabold tracking-tight" id="snaptic-mascot">• ‿ •</span>
                        <div>
                            <p class="font-mono text-[10px] font-bold text-[#FCF6EC] uppercase">Mini Booth Demo</p>
                            <p class="font-mono text-[9px] text-[#9E877C]">Klik tombol kamera di bawah</p>
                        </div>
                    </div>
                    <span id="demo-pose-badge" data-count="1" class="font-mono text-[10px] px-2.5 py-0.5 rounded-full bg-[#24030B] border border-[#E5C185]/35 text-[#E5C185]">
                        Pose #1/4
                    </span>
                </div>

                <!-- Printed Strip Preview -->
                <div class="relative bg-[#080002] rounded-2xl p-4 border border-[#E5C185]/20 flex flex-col items-center overflow-hidden">
                    <div id="demo-flash" class="pointer-events-none absolute inset-0 bg-[#FFF8EB] opacity-0 transition-opacity duration-150 z-20"></div>

                    <div id="demo-strip" class="animate-float w-44 p-2.5 rounded-xl shadow-2xl transition-transform duration-300" style="background-color: #FCF6EC;">
                        <div class="space-y-1.5">
                            @foreach(array_slice($samplePortraits, 0, 3) as $idx => $imgUrl)
                                <div class="aspect-[16/10] rounded overflow-hidden bg-zinc-900">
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

                <!-- Interactive Controls (Paper Color + Filter + Snap) -->
                <div class="mt-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5" title="Ganti warna kertas strip">
                        <button type="button" onclick="setDemoPaper('#FCF6EC','#190208')" class="w-5 h-5 rounded-full bg-[#FCF6EC] border border-[#E5C185] cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#190208','#E5C185')" class="w-5 h-5 rounded-full bg-[#190208] border border-[#E5C185] cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#4A0919','#FCF6EC')" class="w-5 h-5 rounded-full bg-[#4A0919] border border-[#E5C185] cursor-pointer"></button>
                    </div>

                    <div class="flex items-center gap-1 text-[10px] font-mono">
                        <button type="button" onclick="setDemoFilter('none')" class="px-2 py-1 rounded-lg bg-[#24030B] text-[#EADBD0] hover:text-[#E5C185] cursor-pointer">Normal</button>
                        <button type="button" onclick="setDemoFilter('sepia(0.45) contrast(1.08)')" class="px-2 py-1 rounded-lg bg-[#24030B] text-[#EADBD0] hover:text-[#E5C185] cursor-pointer">Vintage</button>
                        <button type="button" onclick="setDemoFilter('grayscale(1) contrast(1.25)')" class="px-2 py-1 rounded-lg bg-[#24030B] text-[#EADBD0] hover:text-[#E5C185] cursor-pointer">Noir</button>
                    </div>

                    <button type="button" onclick="triggerMiniSnap()" title="Jepret Demo"
                            class="w-9 h-9 rounded-full btn-luxury-primary flex items-center justify-center font-bold text-xs cursor-pointer">
                        &#128248;
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>