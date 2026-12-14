@php
    $frameList = $featuredFrames ?? $frames ?? $popularFrames ?? collect();
    $frameCount = $totalFrames ?? (is_countable($frameList) ? count($frameList) : 14);
    $itemCount = is_countable($frameList) ? count($frameList) : 3;
    $gridCols = $itemCount === 4 ? 'lg:grid-cols-4' : 'md:grid-cols-3';
@endphp

<section id="katalog" class="pb-24 bg-[#F2EFE9]/85 border-y border-[#E7E2DA]/80 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <p class="font-mono text-[10px] font-medium uppercase tracking-[0.25em] text-[#4E131D] mb-2">Koleksi Pilihan</p>
            <h2 class="font-serif text-3xl sm:text-4xl font-medium text-[#141B34]">
                Bingkai terkurasi, <span class="italic font-normal text-[#4E131D]">siap cetak.</span>
            </h2>
        </div>
        <a href="{{ auth()->check() ? route('frames.index') : route('login') }}"
           class="font-mono text-xs font-medium text-[#4E131D] hover:text-[#141B34] inline-flex items-center gap-2 transition">
            <span>Lihat Semua ({{ $frameCount }})</span>
            <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
        </a>
    </div>

    <div class="grid grid-cols-1 {{ $gridCols }} gap-7">
        @forelse($frameList as $frame)
            @php
                $poseCount = (int) ($frame->slot_count ?? (is_countable($frame->slots ?? null) ? count($frame->slots) : 4));
                $bgColor = $frame->bg_color ?: '#FFFFFF';
                $textColor = $frame->text_color ?: '#141B34';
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
                   class="relative aspect-[4/4.3] rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_10px_28px_-6px_rgba(20,27,52,0.09),0_2px_6px_rgba(78,19,29,0.04)] hover:shadow-[0_18px_36px_-8px_rgba(20,27,52,0.14),0_4px_12px_rgba(78,19,29,0.08)] transition-all duration-300 overflow-hidden mb-3.5 flex items-center justify-center p-5">
                    @if($resolvedImg)
                        <img src="{{ $resolvedImg }}"
                             alt="{{ $frame->name }}" loading="lazy"
                             onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                             class="w-full h-full object-contain group-hover:scale-[1.03] transition-transform duration-300">
                    @endif

                    <!-- Fallback preview menggunakan bg_color & text_color asli dari database -->
                    <div style="background-color: {{ $bgColor }}; color: {{ $textColor }};"
                         class="{{ $resolvedImg ? 'hidden' : '' }} w-32 h-48 rounded-xl border border-[#E7E2DA] p-2.5 flex flex-col justify-between shadow-sm group-hover:scale-[1.03] transition-transform duration-300">
                        <div class="grid {{ $poseCount > 4 ? 'grid-cols-2 gap-1.5' : 'grid-cols-1 gap-1.5' }} flex-1">
                            @for($s = 0; $s < min($poseCount, 6); $s++)
                                <div class="rounded-[4px] bg-[#FFFFFF]/95 border border-black/5"></div>
                            @endfor
                        </div>
                        <div class="text-center font-serif italic text-[10px] tracking-[0.16em] mt-2 opacity-90 truncate">
                            {{ $frame->name }}
                        </div>
                    </div>

                    <span class="absolute top-3.5 right-3.5 font-mono text-[10px] px-2.5 py-0.5 rounded-full bg-[#F8F8F6] border border-[#E7E2DA] text-[#141B34]">
                        {{ $poseCount }} Pose
                    </span>
                </a>

                <div class="flex items-center justify-between gap-3 px-0.5">
                    <div class="min-w-0">
                        <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#36454F]">{{ $layoutLabel }}</p>
                        <h3 class="text-sm font-semibold text-[#141B34] truncate mt-0.5 group-hover:text-[#4E131D] transition-colors">{{ $frame->name }}</h3>
                    </div>

                    <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
                       title="Gunakan Frame"
                       class="w-8 h-8 rounded-full border border-[#E7E2DA] text-[#141B34] flex items-center justify-center shrink-0 group-hover:bg-[#4E131D] group-hover:border-[#4E131D] group-hover:text-[#F8F8F6] transition-colors">
                        <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-[#E7E2DA] bg-white p-10 text-center text-[#36454F] text-sm">
                Koleksi frame sedang disiapkan oleh studio.
            </div>
        @endforelse
    </div>
    </div>
</section>