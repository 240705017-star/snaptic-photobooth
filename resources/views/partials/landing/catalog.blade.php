@php
    $frameList = $featuredFrames ?? $frames ?? $popularFrames ?? collect();
    $frameCount = $totalFrames ?? (is_countable($frameList) ? count($frameList) : 14);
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

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
        @forelse($frameList as $frame)
            @php
                // Hitung jumlah pose dengan aman
                $rawSlots = $frame->slots ?? null;
                if (is_numeric($frame->total_slots ?? null)) {
                    $poseCount = (int) $frame->total_slots;
                } elseif (is_numeric($frame->slot_count ?? null)) {
                    $poseCount = (int) $frame->slot_count;
                } elseif (is_countable($rawSlots)) {
                    $poseCount = count($rawSlots);
                } elseif (is_string($rawSlots) && is_array(json_decode($rawSlots, true))) {
                    $poseCount = count(json_decode($rawSlots, true));
                } else {
                    $poseCount = 4;
                }

                // Cek seluruh kemungkinan atribut gambar frame di model/database
                $attrs = method_exists($frame, 'getAttributes') ? $frame->getAttributes() : (array) $frame;
                $rawImg = $frame->preview_image_url
                    ?? $frame->image_url
                    ?? $frame->frame_url
                    ?? $attrs['image_path']
                    ?? $attrs['frame_path']
                    ?? $attrs['file_path']
                    ?? $attrs['template_path']
                    ?? $attrs['preview_path']
                    ?? $attrs['image']
                    ?? null;

                if ($rawImg && !str_starts_with($rawImg, 'http') && !str_starts_with($rawImg, '/') && !str_starts_with($rawImg, 'data:')) {
                    $rawImg = str_starts_with($rawImg, 'storage/') ? asset($rawImg) : asset('storage/' . ltrim($rawImg, '/'));
                }
            @endphp

            <!-- Minimalist Frameless-Style Editorial Card -->
            <div class="group flex flex-col">
                <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
                   class="relative aspect-[3/4] rounded-2xl bg-[#EDE6DD]/65 border border-[#E2D9CE]/80 overflow-hidden mb-3.5 flex items-center justify-center p-4 transition-all duration-300 group-hover:bg-[#EDE6DD] group-hover:border-[#C9BCAF] group-hover:shadow-[0_18px_36px_-16px_rgba(110,31,47,0.16)]">
                    @if($rawImg)
                        <img src="{{ $rawImg }}"
                             alt="{{ $frame->name }}" loading="lazy"
                             onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                             class="w-full h-full object-contain group-hover:scale-[1.03] transition-transform duration-300">
                    @endif

                    <!-- Clean Studio Strip Mockup Preview jika file storage kosong -->
                    <div class="{{ $rawImg ? 'hidden' : '' }} w-28 h-44 rounded-lg bg-white border border-[#E2D9CE] p-2 flex flex-col justify-between shadow-xs group-hover:scale-[1.03] transition-transform duration-300">
                        <div class="space-y-1.5 flex-1 flex flex-col justify-center">
                            @for($s = 0; $s < min($poseCount, 4); $s++)
                                <div class="flex-1 rounded-[3px] bg-[#EDE6DD]"></div>
                            @endfor
                        </div>
                        <span class="font-serif italic text-[9px] text-center text-[#1B1416] mt-1.5">Snaptic</span>
                    </div>

                    <span class="absolute top-3 right-3 font-mono text-[10px] px-2.5 py-0.5 rounded-full bg-[#F8F5F0]/95 text-[#1B1416]">
                        {{ $poseCount }} Pose
                    </span>
                </a>

                <div class="flex items-center justify-between gap-3 px-0.5">
                    <div class="min-w-0">
                        <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#9A8F89]">{{ $frame->category ?? 'Editorial' }}</p>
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