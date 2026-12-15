@php
    $frameList = $featuredFrames ?? $frames ?? $popularFrames ?? collect();
    $frameCount = $totalFrames ?? (is_countable($frameList) ? count($frameList) : 14);
    $itemCount = is_countable($frameList) ? count($frameList) : 3;
    $gridCols = $itemCount === 4 ? 'lg:grid-cols-4' : 'md:grid-cols-3';
@endphp

<section id="katalog" class="pb-24 bg-transparent w-full">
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
                    $bgColor = $frame->bg_color ?: '#FFFFFF';
                    $textColor = $frame->text_color ?: '#141B34';
                    $canvasW = $frame->canvas_width ?: 1200;
                    $canvasH = $frame->canvas_height ?: 1750;
                    $slots = $frame->slots ?? collect();

                    $rawOverlay = $frame->overlay_image ?? null;
                    $primaryUrl = null;
                    $fallbackUrl = null;
                    if ($rawOverlay) {
                        $fname = basename($rawOverlay);
                        if (str_starts_with($rawOverlay, 'http') || str_starts_with($rawOverlay, '/') || str_starts_with($rawOverlay, 'data:')) {
                            $primaryUrl = $rawOverlay;
                        } else {
                            $clean = ltrim($rawOverlay, '/');
                            $primaryUrl = str_starts_with($clean, 'storage/') ? asset($clean) : asset('storage/' . $clean);
                        }
                        $fallbackUrl = asset('images/frames/' . $fname);
                    }
                @endphp

                <div class="frame-card group rounded-2xl bg-[#FFFFFF] luxury-card border border-[#E7E2DA] shadow-[0_10px_28px_-6px_rgba(20,27,52,0.09),0_2px_6px_rgba(78,19,29,0.04)] hover:shadow-[0_18px_36px_-8px_rgba(20,27,52,0.14),0_4px_12px_rgba(78,19,29,0.08)] p-5 flex flex-col items-center justify-between transition-all duration-300 hover:-translate-y-1">
                    <div class="w-full py-6 px-4 rounded-xl bg-[#F7F3EC] border border-[#E7E2DA]/80 flex items-center justify-center h-[300px]">
                        @if($primaryUrl)
                            <div class="relative rounded-lg overflow-hidden shadow-[0_14px_32px_rgba(20,27,52,0.16)] border border-black/10 group-hover:scale-[1.02] transition-transform duration-300"
                                 style="height: 255px; width: auto; aspect-ratio: {{ $canvasW }} / {{ $canvasH }}; background-color: {{ $bgColor }};">
                                @foreach($slots as $slot)
                                    @php
                                        $leftPct = ($slot->x / $canvasW) * 100;
                                        $topPct = ($slot->y / $canvasH) * 100;
                                        $widthPct = ($slot->width / $canvasW) * 100;
                                        $heightPct = ($slot->height / $canvasH) * 100;
                                    @endphp
                                    <div class="absolute bg-[#FFFFFF] border border-black/5"
                                         style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;"></div>
                                @endforeach
                                <img src="{{ $primaryUrl }}"
                                     data-fallback="{{ $fallbackUrl }}"
                                     onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src=this.dataset.fallback;}else{this.remove();}"
                                     alt="{{ $frame->name }}" loading="lazy"
                                     class="relative w-full h-full object-fill z-10">
                            </div>
                        @else
                            <div class="p-3 rounded-xl shadow-[0_14px_32px_rgba(20,27,52,0.16)] group-hover:scale-[1.02] transition-transform duration-300"
                                 style="background-color: {{ $bgColor }};">
                                <div class="{{ ($frame->layout_type ?? '') === 'Grid 2x2' ? 'grid grid-cols-2 gap-1.5 w-32' : 'space-y-1.5 w-24' }}">
                                    @forelse($slots as $slot)
                                        <div class="aspect-[4/3] rounded-sm bg-[#FFFFFF] border border-black/10"></div>
                                    @empty
                                        @for($s = 0; $s < 4; $s++)
                                            <div class="aspect-[4/3] rounded-sm bg-[#FFFFFF] border border-black/10"></div>
                                        @endfor
                                    @endforelse
                                </div>
                                <div class="text-center text-[7px] font-bold tracking-[0.25em] mt-2" style="color: {{ $textColor }};">SNAPTIC</div>
                            </div>
                        @endif
                    </div>

                    <div class="w-full text-center mt-5">
                        <h3 class="font-serif text-xl font-medium text-[#141B34] group-hover:text-[#4E131D] transition-colors">{{ $frame->name }}</h3>
                        <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
                           class="mt-4 inline-flex items-center justify-center gap-2 w-full py-3 rounded-full bg-[#4E131D] hover:bg-[#3A0D15] text-xs font-medium tracking-wide text-[#FFFFFF] shadow-[0_6px_16px_rgba(78,19,29,0.2)] transition">
                            <span>Pakai Frame Ini</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-[#E7E2DA] bg-[#FFFFFF] p-10 text-center text-[#36454F] text-sm">
                    Koleksi frame sedang disiapkan oleh studio.
                </div>
            @endforelse
        </div>
    </div>
</section>