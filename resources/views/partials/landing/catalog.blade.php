@php
    $frameList = $featuredFrames ?? $frames ?? $popularFrames ?? collect();
    $frameCount = $totalFrames ?? (is_countable($frameList) ? count($frameList) : 14);
@endphp

<section id="katalog" class="bg-[#F3F6F7] text-[#0E222B] py-24">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Left Editorial Intro (02 —) -->
            <div class="lg:col-span-4 space-y-5">
                <div class="flex items-center gap-3 font-mono text-[10px] tracking-[0.26em] text-[#4A6470] uppercase">
                    <span>02</span>
                    <span class="w-8 h-[1px] bg-[#0E222B]/25"></span>
                    <span>KOLEKSI TERKURASI</span>
                </div>

                <h2 class="font-serif text-4xl sm:text-5xl font-normal text-[#0E222B] leading-[1.06]">
                    Bingkai untuk<br>
                    <span class="italic text-[#2B5364]">setiap suasana.</span>
                </h2>

                <p class="text-[#4A6470] text-sm leading-relaxed">
                    Dari siluet minimalis monokrom hingga edisi warna pastel lembut—setiap bingkai dirancang presisi untuk cetakan Twin Strip 1200&times;1750 HD.
                </p>

                <div class="pt-2">
                    <a href="{{ auth()->check() ? route('frames.index') : route('login') }}"
                       class="btn-champagne inline-flex items-center gap-3 pl-5 pr-1.5 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase shadow-sm">
                        <span>Semua Frame ({{ $frameCount }})</span>
                        <span class="w-7 h-7 rounded-full bg-[#0E222B] text-[#E8D5BE] flex items-center justify-center">
                            <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
                        </span>
                    </a>
                </div>
            </div>

            <!-- Right 4-Card Horizontal Editorial Grid -->
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse($frameList as $frame)
                    <div class="luxury-card rounded-2xl p-3.5 flex flex-col justify-between group">
                        <div>
                            <div class="relative aspect-[3/4] rounded-xl bg-[#EDF2F4] overflow-hidden mb-3.5 flex items-center justify-center p-2.5">
                                <img src="{{ $frame->preview_image_url ?? $frame->image_url ?? asset('storage/' . ($frame->image_path ?? '')) }}"
                                     alt="{{ $frame->name }}" loading="lazy"
                                     class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                                <span class="absolute top-2 right-2 font-mono text-[9px] px-2 py-0.5 rounded-full bg-white/90 text-[#0E222B]">
                                    {{ $frame->total_slots ?? $frame->slots ?? 4 }}P
                                </span>
                            </div>

                            <p class="font-mono text-[9px] font-semibold uppercase tracking-[0.18em] text-[#4A6470]">
                                {{ $frame->category ?? 'SIGNATURE' }}
                            </p>
                            <h3 class="font-semibold text-sm text-[#0E222B] mt-0.5 line-clamp-1">{{ $frame->name }}</h3>
                        </div>

                        <div class="mt-4 pt-2 flex items-center justify-between">
                            <span class="font-mono text-[10px] text-[#647D88]">HD Strip</span>
                            <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
                               title="Gunakan Frame Ini"
                               class="w-8 h-8 rounded-full bg-[#0E222B] text-[#E8D5BE] flex items-center justify-center group-hover:bg-[#E8D5BE] group-hover:text-[#0E222B] transition-colors">
                                <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full luxury-card rounded-2xl p-8 text-center text-[#4A6470] text-sm">
                        Koleksi frame sedang disiapkan oleh studio.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>