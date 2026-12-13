@php
    $frameList = $featuredFrames ?? $frames ?? $popularFrames ?? collect();
    $frameCount = $totalFrames ?? (is_countable($frameList) ? count($frameList) : 14);
    $itemCount = is_countable($frameList) ? count($frameList) : 3;
    $gridCols = $itemCount === 4 ? 'lg:grid-cols-4' : 'md:grid-cols-3';
@endphp

<section id="katalog" class="max-w-7xl mx-auto px-6 pb-24">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <p class="font-mono text-[10px] font-medium uppercase tracking-[0.25em] text-[#6E1F2F] mb-2">Koleksi Pilihan</p>
            <h2 class="font-serif text-3xl sm:text-4xl font-medium text-[#1B1416]">
                Bingkai terkurasi, <span class="italic font-normal text-[#6E1F2F]">siap cetak.</span>
            </h2>
        </div>
        <a href="{{ auth()->check() ? route('frames.index') : route('login') }}"
           class="font-mono text-xs font-medium text-[#6E1F2F] hover:text-[#1B1416] inline-flex items-center gap-2 transition">
            <span>Lihat Semua ({{ $frameCount }})</span>
            <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
        </a>
    </div>

    <div class="grid grid-cols-1 {{ $gridCols }} gap-7">
        @forelse($frameList as $frame)
            @php
                $poseCount = (int) ($frame->slot_count ?? (is_countable($frame->slots ?? null) ? count($frame->slots) : 4));
                $bgColor = $frame->bg_color ?: '#FFFFFF';
                $textColor = $frame->text_color ?: '#1B1416';
                $layoutLabel = strtoupper(str_replace('_', ' ', $frame->layout_type ?? 'EDITORIAL'));

                $rawOverlay = $frame->overlay_image ?? null;
                $resolvedImg = null;
                if ($rawOverlay) {
                    if (str_starts_with($rawOverlay, 'http') || str_starts_with($rawOverlay, '/') || str_starts_with($rawOverlay, 'data:')) {
                        $resolvedImg = $rawOverlay;
                    } else {
                        $clean = ltrim($rawOverlay, '/');
                        $resolvedImg = str_starts_with($clean, 'storage/') ? asset($clean) : asset('storage/' . $clean);
                    }
                }
            @endphp

            <div class="group flex flex-col">
                <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
                   class="relative aspect-[4/4.3] rounded-2xl bg-[#EDE6DD]/70 border border-[#E2D9CE] overflow-hidden mb-3.5 flex items-center justify-center p-5 transition-all duration-300 group-hover:bg-[#EDE6DD] group-hover:border-[#C9BCAF] group-hover:shadow-[0_18px_36px_-16px_rgba(110,31,47,0.16)]">
                    @if($resolvedImg)
                        <img src="{{ $resolvedImg }}"
                             alt="{{ $frame->name }}" loading="lazy"
                             onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                             class="w-full h-full object-contain group-hover:scale-[1.03] transition-transform duration-300">
                    @endif

                    <!-- Fallback preview menggunakan bg_color & text_color asli dari database -->
                    <div style="background-color: {{ $bgColor }}; color: {{ $textColor }};"
                         class="{{ $resolvedImg ? 'hidden' : '' }} w-32 h-48 rounded-xl border border-[#E2D9CE] p-2.5 flex flex-col justify-between shadow-sm group-hover:scale-[1.03] transition-transform duration-300">
                        <div class="grid {{ $poseCount > 4 ? 'grid-cols-2 gap-1.5' : 'grid-cols-1 gap-1.5' }} flex-1">
                            @for($s = 0; $s < min($poseCount, 6); $s++)
                                <div class="rounded-[4px] bg-[#EDE6DD]/90 border border-black/5"></div>
                            @endfor
                        </div>
                        <div class="text-center font-serif italic text-[10px] tracking-[0.16em] mt-2 opacity-90 truncate">
                            {{ $frame->name }}
                        </div>
                    </div>

                    <span class="absolute top-3.5 right-3.5 font-mono text-[10px] px-2.5 py-0.5 rounded-full bg-[#F8F5F0] border border-[#E2D9CE] text-[#1B1416]">
                        {{ $poseCount }} Pose
                    </span>
                </a>

                <div class="flex items-center justify-between gap-3 px-0.5">
                    <div class="min-w-0">
                        <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#9A8F89]">{{ $layoutLabel }}</p>
                        <h3 class="text-sm font-semibold text-[#1B1416] truncate mt-0.5 group-hover:text-[#6E1F2F] transition-colors">{{ $frame->name }}</h3>
                    </div>

                    <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
                       title="Gunakan Frame"
                       class="w-8 h-8 rounded-full border border-[#E2D9CE] text-[#1B1416] flex items-center justify-center shrink-0 group-hover:bg-[#6E1F2F] group-hover:border-[#6E1F2F] group-hover:text-[#F8F5F0] transition-colors">
                        <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-[#E2D9CE] bg-white p-10 text-center text-[#9A8F89] text-sm">
                Koleksi frame sedang disiapkan oleh studio.
            </div>
        @endforelse
    </div>
</section>