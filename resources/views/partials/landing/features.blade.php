<section id="pengalaman" class="relative overflow-hidden bg-gradient-to-br from-[#0E222B] via-[#15313E] to-[#0B1B22] text-white">
    <div class="max-w-7xl mx-auto px-6 py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Feature List (03 —) -->
        <div class="lg:col-span-6 space-y-8">
            <div class="space-y-4">
                <div class="flex items-center gap-3 font-mono text-[10px] tracking-[0.26em] text-[#E8D5BE] uppercase">
                    <span>03</span>
                    <span class="w-8 h-[1px] bg-[#E8D5BE]/45"></span>
                    <span>PENGALAMAN BILIK</span>
                </div>

                <h2 class="font-serif text-4xl sm:text-6xl font-normal text-white leading-[1.04]">
                    Kualitas studio,<br>
                    <span class="italic text-[#E8D5BE]">tanpa antre.</span>
                </h2>

                <p class="text-white/75 text-sm sm:text-base max-w-md leading-relaxed">
                    Teknologi kamera browser berlatensi rendah dengan pencahayaan filter terkalibrasi dan hasil unduhan instan.
                </p>
            </div>

            <div class="space-y-5">
                <div class="flex items-start gap-4">
                    <span class="w-10 h-10 rounded-full border border-white/20 bg-white/[0.06] text-[#E8D5BE] flex items-center justify-center shrink-0">
                        <x-snaptic-icon name="aperture" class="w-4 h-4" />
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-white">Live Photo Motion 2 Detik</h3>
                        <p class="text-xs text-white/65 mt-0.5 leading-relaxed">Setiap jepretan menyimpan klip gerak lembut yang siap diunggah ke media sosial.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <span class="w-10 h-10 rounded-full border border-white/20 bg-white/[0.06] text-[#E8D5BE] flex items-center justify-center shrink-0">
                        <x-snaptic-icon name="sparkle" class="w-4 h-4" />
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-white">8 Filter Sinematik Real-Time</h3>
                        <p class="text-xs text-white/65 mt-0.5 leading-relaxed">Pratinjau langsung tone warna Soft Glow, Vintage Film, hingga Classic Noir.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <span class="w-10 h-10 rounded-full border border-white/20 bg-white/[0.06] text-[#E8D5BE] flex items-center justify-center shrink-0">
                        <x-snaptic-icon name="frames" class="w-4 h-4" />
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-white">Cetak Twin Strip &amp; QR Instan</h3>
                        <p class="text-xs text-white/65 mt-0.5 leading-relaxed">Simpan file PNG resolusi penuh atau pindai QR Code langsung ke ponsel.</p>
                    </div>
                </div>
            </div>

            <div>
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-champagne inline-flex items-center gap-3 pl-6 pr-2 py-2 rounded-full text-xs font-semibold tracking-wider uppercase">
                    <span>Coba Sekarang</span>
                    <span class="w-8 h-8 rounded-full bg-[#0E222B] text-[#E8D5BE] flex items-center justify-center">
                        <x-snaptic-icon name="arrow-right" class="w-4 h-4" />
                    </span>
                </a>
            </div>
        </div>

        <!-- Right Architectural Studio Showcase & Quote -->
        <div class="lg:col-span-6 relative flex flex-col items-center lg:items-end">
            <div class="relative w-full max-w-md rounded-[2rem] overflow-hidden border border-white/15 bg-white/[0.05] p-4 shadow-2xl">
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-3">
                        <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-[#0A181E]">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80" alt="Studio Portrait 1" loading="lazy" class="w-full h-full object-cover">
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#0B1A21]/90 border border-white/10">
                            <p class="font-mono text-[9px] text-[#E8D5BE] uppercase tracking-widest">TWIN STRIP</p>
                            <p class="font-serif italic text-lg text-white mt-0.5">1200 &times; 1750 px</p>
                        </div>
                    </div>
                    <div class="space-y-3 pt-6">
                        <div class="p-3.5 rounded-2xl bg-[#E8D5BE] text-[#0E222B]">
                            <p class="font-serif italic text-xl leading-tight">&ldquo;Cahaya, ekspresi, dan bingkai abadi.&rdquo;</p>
                        </div>
                        <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-[#0A181E]">
                            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=500&q=80" alt="Studio Portrait 2" loading="lazy" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Glass Stats & Quick-Book Bar -->
    <div class="border-t border-white/10 bg-white/[0.04] backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 py-6 grid grid-cols-2 lg:grid-cols-4 gap-6 items-center">
            <div class="border-r border-white/10 pr-4">
                <div class="font-serif italic text-3xl text-white">0{{ $totalFrames ?? 14 }}+</div>
                <div class="font-mono text-[9px] tracking-[0.2em] text-white/60 uppercase mt-0.5">Koleksi Frame</div>
            </div>
            <div class="lg:border-r lg:border-white/10 pr-4">
                <div class="font-serif italic text-3xl text-[#E8D5BE]">8 Filter</div>
                <div class="font-mono text-[9px] tracking-[0.2em] text-white/60 uppercase mt-0.5">Color Grading Studio</div>
            </div>
            <div>
                <div class="font-serif italic text-3xl text-white">2 Detik</div>
                <div class="font-mono text-[9px] tracking-[0.2em] text-white/60 uppercase mt-0.5">Live Motion Clip</div>
            </div>
            <div class="col-span-2 lg:col-span-1">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-white/[0.08] border border-white/15 hover:border-[#E8D5BE]/60 transition">
                    <div>
                        <p class="text-xs font-semibold text-white">Mulai Sesi Foto</p>
                        <p class="text-[10px] text-white/60">Gratis langsung dari browser</p>
                    </div>
                    <span class="w-8 h-8 rounded-full bg-[#E8D5BE] text-[#0E222B] flex items-center justify-center shrink-0">
                        <x-snaptic-icon name="arrow-right" class="w-4 h-4" />
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>