@extends('layouts.snapbox')

@section('title', 'Katalog Frame — Snaptic Studio')

@section('content')
<div class="w-full max-w-6xl mx-auto px-6 py-10 sm:py-12">

    <!-- Header & Filter Kategori -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
        <div>
            <p class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#9E7B36] font-semibold mb-2">
                Katalog Studio
            </p>
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-[42px] font-medium tracking-tight text-[#141B34] leading-tight">
                Pilih <span class="italic font-normal text-[#4E131D]">Frame.</span>
            </h1>
            <p class="mt-2.5 text-sm text-[#36454F] max-w-md leading-relaxed">
                Tentukan tata letak dan nuansa bingkai terbaik sebelum memulai sesi foto.
            </p>
        </div>

        <!-- Filter Pills -->
        <div id="frameFilterBar" class="flex flex-wrap items-center gap-2">
            <button type="button" data-filter="all"
                    class="filter-pill px-4 py-2 rounded-full text-xs font-medium bg-[#4E131D] text-[#FFFFFF] shadow-[0_6px_16px_rgba(78,19,29,0.22)] transition-colors cursor-pointer">
                Semua
            </button>
            @php
                $categories = collect($frames ?? [])->map(function($f) {
                    return $f->category ?? ($f->layout_type ? ucwords(str_replace(['_', '-'], ' ', $f->layout_type)) : null);
                })->filter()->unique()->values();
            @endphp
            @foreach($categories as $cat)
                <button type="button" data-filter="{{ \Illuminate\Support\Str::slug($cat) }}"
                        class="filter-pill px-4 py-2 rounded-full text-xs font-medium bg-[#FFFFFF] text-[#36454F] border border-[#E7E2DA] hover:border-[#4E131D]/45 hover:text-[#4E131D] transition-colors cursor-pointer">
                    {{ $cat }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Grid Katalog Bingkai -->
    <div id="framesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
        @forelse(($frames ?? []) as $frame)
            @php
                $catLabel = $frame->category ?? ($frame->layout_type ? ucwords(str_replace(['_', '-'], ' ', $frame->layout_type)) : 'all');
                $catSlug = \Illuminate\Support\Str::slug($catLabel);
                $rawPath = $frame->overlay_image ?: ($frame->preview_image ?? null);
                $imgSrc = null;
                $altSrc = null;

                if ($rawPath) {
                    $cleanPath = ltrim($rawPath, '/');
                    if (\Illuminate\Support\Str::startsWith($cleanPath, ['http://', 'https://'])) {
                        $imgSrc = $cleanPath;
                    } elseif (\Illuminate\Support\Str::startsWith($cleanPath, ['storage/', 'images/', 'assets/'])) {
                        $imgSrc = asset($cleanPath);
                        $altSrc = asset('storage/frames/' . basename($cleanPath));
                    } else {
                        $imgSrc = asset('storage/' . $cleanPath);
                        $altSrc = asset('images/frames/' . basename($cleanPath));
                    }
                }
                $slots = max(1, min(6, (int) ($frame->slot_count ?? 3)));
            @endphp

            <div class="frame-card group rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] p-5 shadow-[0_10px_28px_-10px_rgba(20,27,52,0.08)] hover:border-[#C8A45D]/70 hover:shadow-[0_14px_34px_-8px_rgba(78,19,29,0.12)] transition-all duration-200 flex flex-col"
                 data-category="{{ $catSlug }}">

                <!-- Panggung Preview Bingkai -->
                <div class="w-full h-80 rounded-2xl bg-[#F7F3EC] border border-[#E7E2DA]/80 p-5 flex items-center justify-center overflow-hidden">
                    @if($imgSrc)
                        <img src="{{ $imgSrc }}"
                             @if($altSrc) data-alt-src="{{ $altSrc }}" @endif
                             alt="{{ $frame->name }}"
                             loading="lazy"
                             onerror="if(this.dataset.altSrc && !this.dataset.triedAlt){this.dataset.triedAlt='1';this.src=this.dataset.altSrc;}else{this.classList.add('hidden');this.nextElementSibling.classList.remove('hidden');}"
                             class="max-h-full max-w-full w-auto h-auto object-contain rounded-lg shadow-[0_10px_24px_rgba(20,27,52,0.14)] group-hover:scale-[1.02] transition-transform duration-200">
                    @endif

                    <!-- Pratinjau Strip Rapi (Tampil jika overlay_image kosong atau belum ter-upload ke server) -->
                    <div class="{{ $imgSrc ? 'hidden' : '' }} w-36 h-64 rounded-xl border border-[#E7E2DA] shadow-[0_10px_24px_rgba(20,27,52,0.12)] flex flex-col justify-between p-3"
                         style="background-color: {{ $frame->bg_color ?: '#FFFFFF' }}; color: {{ $frame->text_color ?: '#141B34' }};">
                        <div class="flex-1 grid {{ $slots > 4 ? 'grid-cols-2 gap-1.5' : 'grid-cols-1 gap-2' }}">
                            @for($i = 0; $i < $slots; $i++)
                                <div class="rounded bg-[#F7F3EC]/85 border border-black/10"></div>
                            @endfor
                        </div>
                        <p class="pt-2 text-center font-mono text-[7px] tracking-[0.22em] uppercase opacity-80">
                            Snaptic Studio
                        </p>
                    </div>
                </div>

                <!-- Judul Bingkai & Aksi -->
                <div class="pt-5 text-center flex-1 flex flex-col justify-between">
                    <h2 class="font-serif text-xl font-medium text-[#141B34] group-hover:text-[#4E131D] transition-colors">
                        {{ $frame->name }}
                    </h2>

                    <a href="{{ route('photobooth.booth', ['frame' => $frame->id]) }}"
                       class="mt-4 w-full h-11 rounded-full bg-[#4E131D] hover:bg-[#3A0D15] text-[#FFFFFF] text-xs sm:text-sm font-medium shadow-[0_6px_16px_rgba(78,19,29,0.22)] transition-colors flex items-center justify-center gap-2">
                        <span>Pakai Frame Ini</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] p-12 text-center">
                <p class="font-serif text-xl text-[#141B34]">Belum ada bingkai tersedia.</p>
                <p class="mt-1 text-sm text-[#36454F]">Silakan tambahkan bingkai melalui panel admin studio.</p>
            </div>
        @endforelse
    </div>
</div>

<script>
    (function () {
        const pills = document.querySelectorAll('.filter-pill');
        const cards = document.querySelectorAll('.frame-card');

        pills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                const selected = pill.getAttribute('data-filter');

                pills.forEach(function (p) {
                    p.className = 'filter-pill px-4 py-2 rounded-full text-xs font-medium bg-[#FFFFFF] text-[#36454F] border border-[#E7E2DA] hover:border-[#4E131D]/45 hover:text-[#4E131D] transition-colors cursor-pointer';
                });
                pill.className = 'filter-pill px-4 py-2 rounded-full text-xs font-medium bg-[#4E131D] text-[#FFFFFF] shadow-[0_6px_16px_rgba(78,19,29,0.22)] transition-colors cursor-pointer';

                cards.forEach(function (card) {
                    const cat = card.getAttribute('data-category');
                    card.style.display = (selected === 'all' || cat === selected) ? '' : 'none';
                });
            });
        });
    })();
</script>
@endsection