@extends('layouts.snapbox')

@section('title', 'Koleksi Frame Ã¢â‚¬â€ Snaptic Maison Atelier')

@section('content')
<div class="max-w-6xl mx-auto px-6 pt-12 pb-20">
    <!-- Header & Filter -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#E5C185]">Katalog Studio</span>
            <h1 class="font-serif text-4xl font-bold text-[#FCF6EC] tracking-tight mt-1">Pilih Frame</h1>
            <p class="text-sm text-[#CBB8AE] mt-1.5">Tentukan tata letak dan nuansa bingkai terbaik sebelum memulai sesi foto.</p>
        </div>

        <!-- Filter Pills Dinamis -->
        @php
            $layoutFilters = $frames->pluck('layout_type')->unique()->values();
        @endphp
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="filterFrames('all')" data-filter="all"
                    class="filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-[#FCF6EC] text-[#190208] shadow transition cursor-pointer">
                Semua
            </button>
            @foreach($layoutFilters as $type)
                <button type="button" onclick="filterFrames('{{ $type }}')" data-filter="{{ $type }}"
                        class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/30 text-[#CBB8AE] hover:border-[#E5C185] hover:text-[#FCF6EC] transition cursor-pointer">
                    {{ $type }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Grid Kartu Frame -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7 mt-10">
        @forelse($frames as $frame)
            <div data-layout="{{ $frame->layout_type }}"
                 class="frame-card luxury-card rounded-3xl p-6 flex flex-col items-center justify-between transition duration-300 hover:-translate-y-1 hover:border-[#E5C185]/60">

                <!-- Area Preview Visual Desain Frame -->
                <div class="w-full py-6 px-4 rounded-2xl bg-[#0B0103]/70 border border-[#E5C185]/15 flex items-center justify-center min-h-[290px]">
                    @if($frame->overlay_image)
                        <div class="relative w-44 rounded-lg overflow-hidden shadow-[0_20px_45px_rgba(0,0,0,0.95)] border border-[#E5C185]/35"
                             style="aspect-ratio: {{ $frame->canvas_width }} / {{ $frame->canvas_height }}; background-color: {{ $frame->bg_color }};">
                            @foreach($frame->slots as $slot)
                                @php
                                    $leftPct   = ($slot->x / $frame->canvas_width) * 100;
                                    $topPct    = ($slot->y / $frame->canvas_height) * 100;
                                    $widthPct  = ($slot->width / $frame->canvas_width) * 100;
                                    $heightPct = ($slot->height / $frame->canvas_height) * 100;
                                @endphp
                                <div class="absolute bg-white/15"
                                     style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;">
                                </div>
                            @endforeach

                            <img src="{{ asset('storage/' . $frame->overlay_image) }}?v={{ time() }}"
                                 alt="{{ $frame- style="height:270px;width:100%;object-fit:contain;margin:0 auto;">name }}"
                                 class="relative w-full h-full object-cover z-10">
                        </div>
                    @else
                        <div class="p-3 rounded-xl shadow-[0_18px_38px_rgba(0,0,0,0.85)]"
                             style="background-color: {{ $frame->bg_color }};">
                            <div class="{{ $frame->layout_type === 'Grid 2x2' ? 'grid grid-cols-2 gap-1.5 w-32' : 'space-y-1.5 w-24' }}">
                                @foreach($frame->slots as $slot)
                                    <div class="aspect-[4/3] rounded-sm bg-white/20 border border-white/20"></div>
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
                    <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#CBB8AE]">
                        {{ $frame->layout_type }} Ã¢â‚¬Â¢ {{ $frame->slot_count }} FOTO
                    </span>
                    <h2 class="font-serif text-xl font-bold text-[#FCF6EC] mt-1">
                        {{ $frame->name }}
                    </h2>

                    <a href="{{ route('photobooth.booth', ['frame_id' => $frame->id]) }}"
                       class="mt-5 inline-flex items-center justify-center w-full py-3 rounded-full bg-[#190208] border border-[#E5C185]/40 text-xs font-bold text-[#FCF6EC] hover:bg-gradient-to-r hover:from-[#FCF6EC] hover:to-[#EAD5B5] hover:text-[#190208] hover:border-transparent shadow-md transition">
                        Pakai Frame Ini
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 luxury-card rounded-3xl">
                <p class="font-serif text-lg text-[#FCF6EC]">Belum ada frame tersedia.</p>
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
                ? 'filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-[#FCF6EC] text-[#190208] shadow transition cursor-pointer'
                : 'filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/30 text-[#CBB8AE] hover:border-[#E5C185] hover:text-[#FCF6EC] transition cursor-pointer';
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