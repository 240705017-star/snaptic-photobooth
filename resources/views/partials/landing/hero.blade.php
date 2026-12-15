@php
    $safeTotalFrames = $totalFrames ?? (isset($frames) ? count($frames) : (isset($featuredFrames) ? count($featuredFrames) : 14));
    $safePortraits = $samplePortraits ?? [
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80',
    ];
@endphp

<section id="pengalaman" class="max-w-7xl mx-auto px-4 sm:px-6 mt-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Kartu 01 -->
            <div class="luxury-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-11 h-11 rounded-full bg-[#4E131D] text-[#FFFFFF] font-mono text-xs font-semibold flex items-center justify-center ring-4 ring-[#F5EFEA] group-hover:scale-105 transition-transform duration-300">
                            01
                        </span>
                        <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] bg-[#F5EFEA] px-3 py-1 rounded-full">01 &bull; Motion</span>
                    </div>
                    <h3 class="font-sans text-base font-semibold text-[#141B34] tracking-tight">Live Photo Motion</h3>
                    <p class="text-xs text-[#36454F] mt-1.5 leading-relaxed">
                        Setiap pose merekam klip gerak lembut 2 detik yang hidup di dalam bingkai&mdash;siap dibagikan ke Instagram Story &amp; Reels.
                    </p>
                </div>
            </div>

            <!-- Kartu 02 -->
            <div class="luxury-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-11 h-11 rounded-full bg-[#4E131D] text-[#FFFFFF] font-mono text-xs font-semibold flex items-center justify-center ring-4 ring-[#F5EFEA] group-hover:scale-105 transition-transform duration-300">
                            02
                        </span>
                        <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] bg-[#F5EFEA] px-3 py-1 rounded-full">02 &bull; Filter</span>
                    </div>
                    <h3 class="font-sans text-base font-semibold text-[#141B34] tracking-tight">8 Filter Sinematik</h3>
                    <p class="text-xs text-[#36454F] mt-1.5 leading-relaxed">
                        Dari <em class="text-[#141B34]">Soft Glow</em>, <em class="text-[#141B34]">Vintage Film</em>, hingga <em class="text-[#141B34]">Classic Noir</em>&mdash;langsung terlihat di layar kamera sebelum rana ditekan.
                    </p>
                </div>
            </div>

            <!-- Kartu 03 -->
            <div class="luxury-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-11 h-11 rounded-full bg-[#4E131D] text-[#FFFFFF] font-mono text-xs font-semibold flex items-center justify-center ring-4 ring-[#F5EFEA] group-hover:scale-105 transition-transform duration-300">
                            03
                        </span>
                        <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] bg-[#F5EFEA] px-3 py-1 rounded-full">03 &bull; Instan</span>
                    </div>
                    <h3 class="font-sans text-base font-semibold text-[#141B34] tracking-tight">Twin Strip &amp; QR Instan</h3>
                    <p class="text-xs text-[#36454F] mt-1.5 leading-relaxed">
                        Cetakan ganda 1200&times;1750 resolusi tinggi dengan kode QR instan untuk diunduh langsung ke ponsel.
                    </p>
                </div>
            </div>
        </div>
    </section>