@php
    $frameList = $featuredFrames ?? $frames ?? $popularFrames ?? collect();
    $frameCount = $totalFrames ?? (is_countable($frameList) ? count($frameList) : 0);
@endphp

<section id="frame-populer" class="max-w-7xl mx-auto px-6 pb-24">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.25em] text-indigo-600 mb-2">Curated Frames</p>
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">Koleksi Bingkai Pilihan</h2>
        </div>
        <a href="{{ auth()->check() ? route('frames.index') : route('login') }}"
           class="font-mono text-xs font-semibold text-indigo-600 hover:text-indigo-800 inline-flex items-center gap-2">
            <span>Jelajahi Semua ({{ $frameCount }})</span>
            <span>&rarr;</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($frameList as $frame)
            <div class="luxury-card rounded-3xl p-4 flex flex-col">
                <div class="relative aspect-[3/4] rounded-2xl bg-slate-100 border border-slate-200/70 overflow-hidden mb-4 flex items-center justify-center p-3">
                    <img src="{{ $frame->preview_image_url ?? $frame->image_url ?? asset('storage/' . ($frame->image_path ?? '')) }}"
                         alt="{{ $frame->name }}" loading="lazy"
                         class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                    <span class="absolute top-3 right-3 font-mono text-[10px] font-semibold px-2.5 py-1 rounded-full bg-white/95 border border-slate-200 text-slate-800 shadow-xs">
                        {{ $frame->total_slots ?? $frame->slots ?? 4 }} Pose
                    </span>
                </div>

                <div class="flex-1 flex flex-col justify-between">
                    <div>
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-indigo-600">{{ $frame->category ?? 'Editorial' }}</p>
                        <h3 class="font-display text-lg font-bold text-slate-900 mt-0.5 line-clamp-1">{{ $frame->name }}</h3>
                    </div>

                    <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
                       class="mt-4 w-full py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-center text-xs font-bold text-slate-900 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition">
                        Pakai Frame Ini
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full luxury-card rounded-3xl p-10 text-center text-slate-500 text-sm">
                Koleksi frame sedang disiapkan oleh studio.
            </div>
        @endforelse
    </div>
</section>