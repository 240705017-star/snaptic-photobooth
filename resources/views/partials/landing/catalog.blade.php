@php
    $frameList = $featuredFrames ?? $frames ?? $popularFrames ?? collect();
    $frameCount = $totalFrames ?? (is_countable($frameList) ? count($frameList) : 14);
@endphp

<section id="katalog" class="max-w-7xl mx-auto px-6 pb-24">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <p class="font-mono text-[10px] font-medium uppercase tracking-[0.25em] text-[#6E1F2F] mb-2">Koleksi Pilihan</p>
            <h2 class="text-3xl sm:text-4xl font-semibold text-[#1B1416]">
                Bingkai terkurasi, <span class="font-serif italic font-normal text-[#6E1F2F]">siap cetak.</span>
            </h2>
        </div>
        <a href="{{ auth()->check() ? route('frames.index') : route('login') }}"
           class="font-mono text-xs font-medium text-[#6E1F2F] hover:text-[#1B1416] inline-flex items-center gap-2">
            <span>Lihat Semua ({{ $frameCount }})</span>
            <span>&rarr;</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($frameList as $frame)
            <div class="luxury-card rounded-3xl p-4 flex flex-col group">
                <div class="relative aspect-[3/4] rounded-2xl bg-[#EDE6DD]/75 border border-[#E2D9CE] overflow-hidden mb-4 flex items-center justify-center p-3">
                    <img src="{{ $frame->preview_image_url ?? $frame->image_url ?? asset('storage/' . ($frame->image_path ?? '')) }}"
                         alt="{{ $frame->name }}" loading="lazy"
                         class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                    <span class="absolute top-3 right-3 font-mono text-[10px] font-medium px-2.5 py-1 rounded-full bg-[#F8F5F0] border border-[#E2D9CE] text-[#1B1416]">
                        {{ $frame->total_slots ?? $frame->slots ?? 4 }} Pose
                    </span>
                </div>

                <div class="flex-1 flex flex-col justify-between">
                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-wider text-[#9A8F89]">{{ $frame->category ?? 'Editorial' }}</p>
                        <h3 class="text-base font-semibold text-[#1B1416] mt-0.5 line-clamp-1">{{ $frame->name }}</h3>
                    </div>

                    <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
                       class="mt-4 w-full py-2.5 rounded-full bg-[#EDE6DD] text-center text-xs font-medium text-[#1B1416] hover:bg-[#6E1F2F] hover:text-[#F8F5F0] transition">
                        Pakai Frame Ini
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full luxury-card rounded-3xl p-10 text-center text-[#9A8F89] text-sm">
                Koleksi frame sedang disiapkan oleh studio.
            </div>
        @endforelse
    </div>
</section>