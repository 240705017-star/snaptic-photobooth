<section id="frame-populer" class="max-w-7xl mx-auto px-6 py-16 border-t border-white/[0.07]">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#D4D7DF]">Curated Templates</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#FFFFFF] mt-1">Koleksi Frame Unggulan</h2>
        </div>
        <a href="{{ auth()->check() ? route('frames.index') : route('login') }}"
           class="btn-luxury-primary px-6 py-3 rounded-full text-xs font-bold self-start sm:self-auto">
            <span class="inline-flex items-center gap-2"><x-snaptic-icon name="frames" class="w-3.5 h-3.5" /><span>Buka Semua Koleksi</span><x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" /></span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($popularFrames->take(4) as $frame)
            <a href="{{ auth()->check() ? route('photobooth.booth', ['frame_id' => $frame->id]) : route('login') }}"
               class="luxury-card rounded-3xl p-5 flex flex-col items-center group">
                <div class="w-full h-[290px] rounded-2xl bg-[#090002] border border-[#D4D7DF]/20 flex items-center justify-center p-3 overflow-hidden shadow-inner">
                    @if($frame->overlay_image)
                        <div class="relative rounded-lg overflow-hidden shadow-[0_16px_32px_rgba(0,0,0,0.9)] group-hover:scale-[1.03] transition-transform"
                             style="height: 255px; width: auto; aspect-ratio: {{ $frame->canvas_width }} / {{ $frame->canvas_height }}; background-color: {{ $frame->bg_color }};">
                            <img src="{{ asset('storage/' . $frame->overlay_image) }}"
                                 alt="{{ $frame->name }}"
                                 loading="lazy"
                                 class="w-full h-full object-fill">
                        </div>
                    @else
                        <div class="w-36 h-[255px] rounded-lg p-2.5 flex flex-col justify-between shadow-[0_16px_32px_rgba(0,0,0,0.9)]"
                             style="background-color: {{ $frame->bg_color }};">
                            <div class="space-y-1.5 flex-1 flex flex-col justify-center">
                                @for($s = 0; $s < min($frame->slot_count, 3); $s++)
                                    <div class="flex-1 rounded bg-black/25 border border-dashed border-[#D4D7DF]/50"></div>
                                @endfor
                            </div>
                            <span class="text-center font-serif italic text-[9px] tracking-[0.2em] mt-1.5" style="color: {{ $frame->text_color }};">SNAPTIC</span>
                        </div>
                    @endif
                </div>

                <div class="w-full mt-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-serif text-base font-bold text-[#FFFFFF] group-hover:text-[#D4D7DF] transition">{{ $frame->name }}</h3>
                        <p class="font-mono text-[10px] text-[#A89286] mt-0.5">{{ $frame->layout_type }} &bull; {{ $frame->slot_count }} Foto</p>
                    </div>
                    <span class="w-8 h-8 rounded-full bg-[#181419] border border-[#D4D7DF]/40 text-[#D4D7DF] flex items-center justify-center text-xs shadow group-hover:bg-[#D4D7DF] group-hover:text-[#190208] transition">
                        <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</section>