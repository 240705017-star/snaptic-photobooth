@extends('layouts.snapbox')

@section('title', 'Koleksi Frame â€” Snaptic Studio')

@section('content')
@php $frames = $frames->whereIn('name', ['Snaptic Royal Collage','Snaptic Silver Lace','Snaptic Crimson Pop','Snaptic Cinema Ticket','Snaptic Captured with Love','Snaptic Olive Sparkle','Snaptic Pink Hearts & Bunny'])->values(); @endphp
<div class="max-w-6xl mx-auto px-6 pt-12 pb-20">
    <!-- Header & Filter -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#9E7B36] font-semibold">Katalog Studio</span>
            <h1 class="font-serif text-4xl font-bold text-[#141B34] tracking-tight mt-1">Pilih Frame</h1>
            <p class="text-sm text-[#36454F] mt-1.5">Tentukan tata letak dan nuansa bingkai terbaik sebelum memulai sesi foto.</p>
        </div>

        <!-- Filter Pills Dinamis -->
        @php
            $layoutFilters = $frames->pluck('layout_type')->filter()->unique()->values();
        @endphp
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="filterFrames('all')" data-filter="all"
                    class="filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-[#4E131D] text-[#FFFFFF] shadow-[0_6px_16px_rgba(78,19,29,0.22)] transition cursor-pointer">
                Semua
            </button>
            @foreach($layoutFilters as $type)
                <button type="button" onclick="filterFrames('{{ $type }}')" data-filter="{{ $type }}"
                        class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-[#FFFFFF] border border-[#E7E2DA] text-[#36454F] hover:border-[#4E131D]/50 hover:text-[#4E131D] transition cursor-pointer">
                    {{ $type }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Grid Kartu Frame -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7 mt-10">
        @forelse($frames as $frame)
            <div data-layout="{{ $frame->layout_type }}"
                 class="frame-card rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_10px_28px_-10px_rgba(20,27,52,0.08)] p-6 flex flex-col items-center justify-between transition duration-300 hover:-translate-y-1 hover:border-[#C8A45D]/70">

                <!-- Area Preview Visual Desain Frame (Ukuran & Proporsi Asli) -->
                <div class="w-full py-6 px-4 rounded-2xl bg-[#F7F3EC] border border-[#E7E2DA]/80 flex items-center justify-center h-[300px]">
                    @if($frame->overlay_image)
                        @php
                            $fname = basename($frame->overlay_image);
                            $primaryUrl = asset('storage/' . ltrim($frame->overlay_image, '/'));
                            $fallbackUrl = asset('images/frames/' . $fname);
                        @endphp
                        <div class="relative rounded-lg overflow-hidden shadow-[0_14px_32px_rgba(20,27,52,0.18)] border border-black/10"
                             style="height: 255px; width: auto; aspect-ratio: {{ $frame->canvas_width }} / {{ $frame->canvas_height }}; background-color: {{ $frame->bg_color }};">
                            @foreach($frame->slots as $slot)
                                @php
                                    $leftPct   = ($slot->x / $frame->canvas_width) * 100;
                                    $topPct    = ($slot->y / $frame->canvas_height) * 100;
                                    $widthPct  = ($slot->width / $frame->canvas_width) * 100;
                                    $heightPct = ($slot->height / $frame->canvas_height) * 100;
                                @endphp
                                <div class="absolute bg-[#F7F3EC]/85 border border-black/5"
                                     style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;">
                                </div>
                            @endforeach

                            <img src="{{ $primaryUrl }}"
                                 data-fallback="{{ $fallbackUrl }}"
                                 onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src=this.dataset.fallback;}else{this.remove();}"
                                 alt="{{ $frame->name }}"
                                 class="relative w-full h-full object-fill z-10">
                        </div>
                    @else
                        <div class="p-3 rounded-xl shadow-[0_14px_32px_rgba(20,27,52,0.16)]"
                             style="background-color: {{ $frame->bg_color }};">
                            <div class="{{ $frame->layout_type === 'Grid 2x2' ? 'grid grid-cols-2 gap-1.5 w-32' : 'space-y-1.5 w-24' }}">
                                @foreach($frame->slots as $slot)
                                    <div class="aspect-[4/3] rounded-sm bg-[#F7F3EC]/85 border border-black/10"></div>
                                @endforeach
                            </div>
                            <div class="text-center text-[7px] font-bold tracking-[0.25em] mt-2"
                                 style="color: {{ $frame->text_color }};">
                                SNAPTIC
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Info & Tombol Pakai Frame -->
                <div class="w-full text-center mt-6">
                    <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#6B7280]">
                        {{ $frame->layout_type }} &bull; {{ $frame->slot_count }} FOTO
                    </span>
                    <h2 class="font-serif text-xl font-bold text-[#141B34] mt-1">
                        {{ $frame->name }}
                    </h2>

                    <a href="{{ route('photobooth.booth', ['frame_id' => $frame->id]) }}"
                       class="mt-5 inline-flex items-center justify-center w-full py-3 rounded-full bg-[#4E131D] hover:bg-[#3A0D15] text-xs font-bold text-[#FFFFFF] shadow-[0_6px_16px_rgba(78,19,29,0.22)] transition">
                        Pakai Frame Ini
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA]">
                <p class="font-serif text-lg text-[#141B34]">Belum ada frame tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filterFrames(layoutType) {
        const cards = document.querySelectorAll('.frame-card');
        const buttons = document.querySelectorAll('.filter-btn');

        buttons.forEach(btn => {
            const active = btn.dataset.filter === layoutType;
            btn.className = active
                ? 'filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-[#4E131D] text-[#FFFFFF] shadow-[0_6px_16px_rgba(78,19,29,0.22)] transition cursor-pointer'
                : 'filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-[#FFFFFF] border border-[#E7E2DA] text-[#36454F] hover:border-[#4E131D]/50 hover:text-[#4E131D] transition cursor-pointer';
        });

        cards.forEach(card => {
            if (layoutType === 'all' || card.dataset.layout === layoutType) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    }
</script>
@endpush