@extends('layouts.admin')

@section('title', 'Edit Frame — Snaptic Maison Atelier')

@section('content')
<div>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#E5C185]">Konfigurasi Bingkai</span>
            <h1 class="font-serif text-4xl font-bold text-[#F5F0E1] tracking-tight mt-1">
                Edit Frame: {{ $frame->name }}
            </h1>
            <p class="text-[16px] text-[#CBB8AE] mt-1.5">
                Sesuaikan identitas bingkai, gambar overlay PNG, serta koordinat presisi setiap slot foto.
            </p>
        </div>

        <a href="{{ route('admin.frames.index') }}"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#190208] border border-[#E5C185]/35 text-xs font-semibold text-[#F5F0E1] hover:border-[#E5C185] transition self-start sm:self-auto">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <form method="POST" action="{{ route('admin.frames.update', $frame->id) }}" enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-12 gap-7 mt-8 items-start">
        @csrf
        @method('PUT')

        <!-- Kolom Kiri: Form Pengaturan Frame -->
        <div class="lg:col-span-7 luxury-card rounded-3xl p-7 space-y-5">
            <div class="pb-3 border-b border-[#E5C185]/15">
                <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#E5C185]">Detail Utama</span>
                <h2 class="font-serif text-lg font-bold text-[#F5F0E1] mt-0.5">Informasi & Tampilan</h2>
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#CBB8AE] mb-2">Nama Frame</label>
                <input type="text" name="name" value="{{ old('name', $frame->name) }}" required
                       class="w-full px-4 py-3 rounded-2xl bg-[#0B0103] border border-[#E5C185]/28 text-sm text-[#F5F0E1] focus:outline-none focus:border-[#E5C185]">
            </div>

            @php
                $defaultLayouts = [
                    'Editorial Collage',
                    'Cinema Ticket',
                    'Collage 10',
                    'Strip 3',
                    'Strip 4',
                    'Grid 2x2',
                ];
                $layoutOptions = collect($defaultLayouts)
                    ->prepend($frame->layout_type)
                    ->filter()
                    ->unique()
                    ->values();
            @endphp

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#CBB8AE] mb-2">Jenis Layout</label>
                <select name="layout_type"
                        class="w-full px-4 py-3 rounded-2xl bg-[#0B0103] border border-[#E5C185]/28 text-sm text-[#F5F0E1] focus:outline-none focus:border-[#E5C185]">
                    @foreach($layoutOptions as $option)
                        <option value="{{ $option }}" {{ old('layout_type', $frame->layout_type) === $option ? 'selected' : '' }}>
                            {{ $option }}
                        </option>
                    @endforeach
                </select>
            </div>

            <input type="hidden" name="slot_count" value="{{ $frame->slot_count }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#CBB8AE] mb-2">Warna Latar (Hex)</label>
                    <div class="flex items-center gap-2.5">
                        <span class="w-10 h-10 rounded-xl border border-[#E5C185]/35 shrink-0"
                              id="bgColorSwatch"
                              style="background-color: {{ $frame->bg_color }};"></span>
                        <input type="text" name="bg_color" value="{{ old('bg_color', $frame->bg_color) }}" required
                               oninput="document.getElementById('bgColorSwatch').style.backgroundColor = this.value; document.getElementById('framePreviewCanvas').style.backgroundColor = this.value;"
                               class="w-full px-4 py-3 rounded-2xl bg-[#0B0103] border border-[#E5C185]/28 font-mono text-xs text-[#F5F0E1]">
                    </div>
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#CBB8AE] mb-2">Warna Teks (Hex)</label>
                    <div class="flex items-center gap-2.5">
                        <span class="w-10 h-10 rounded-xl border border-[#E5C185]/35 shrink-0"
                              id="textColorSwatch"
                              style="background-color: {{ $frame->text_color }};"></span>
                        <input type="text" name="text_color" value="{{ old('text_color', $frame->text_color) }}" required
                               oninput="document.getElementById('textColorSwatch').style.backgroundColor = this.value;"
                               class="w-full px-4 py-3 rounded-2xl bg-[#0B0103] border border-[#E5C185]/28 font-mono text-xs text-[#F5F0E1]">
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#CBB8AE] mb-2">
                    Ganti Overlay PNG (Opsional)
                </label>
                <div class="p-4 rounded-2xl bg-[#0B0103]/80 border border-dashed border-[#E5C185]/30">
                    <input type="file" name="overlay_image" accept="image/png" id="overlayFileInput"
                           class="w-full text-xs text-[#CBB8AE] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#F5F0E1] file:text-[#190208] hover:file:opacity-90 cursor-pointer">
                    <p class="font-mono text-[10px] text-[#CBB8AE]/70 mt-2">
                        File aktif: {{ $frame->overlay_image ?? 'Belum ada overlay PNG' }}
                    </p>
                </div>
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#CBB8AE] mb-2">Status Katalog</label>
                <select name="is_active"
                        class="w-full px-4 py-3 rounded-2xl bg-[#0B0103] border border-[#E5C185]/28 text-sm text-[#F5F0E1] focus:outline-none focus:border-[#E5C185]">
                    <option value="1" {{ $frame->is_active ? 'selected' : '' }}>Aktif (Tampil di Bilik Foto)</option>
                    <option value="0" {{ !$frame->is_active ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-[#E5C185]/15">
                <button type="submit"
                        class="px-7 py-3 rounded-full bg-gradient-to-r from-[#F5F0E1] to-[#EAD5B5] text-[#190208] text-xs font-bold shadow-md hover:opacity-90 transition cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.frames.index') }}"
                   class="px-6 py-3 rounded-full bg-[#190208] border border-[#E5C185]/30 text-[#F5F0E1] text-xs font-semibold hover:border-[#E5C185] transition">
                    Batal
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Visual Preview Frame + Koordinat Slot -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Live Preview Frame PNG -->
            <div class="luxury-card rounded-3xl p-7">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#E5C185]">Visual Frame</span>
                        <h2 class="font-serif text-base font-bold text-[#F5F0E1] mt-0.5">Preview Desain Aktif</h2>
                    </div>
                    <span class="font-mono text-[10px] text-[#CBB8AE] px-2.5 py-1 rounded-full bg-[#0B0103] border border-[#E5C185]/20">
                        {{ $frame->canvas_width }}×{{ $frame->canvas_height }}px
                    </span>
                </div>

                <div class="w-full py-6 px-4 rounded-2xl bg-[#0B0103]/80 border border-[#E5C185]/18 flex items-center justify-center">
                    <div id="framePreviewCanvas"
                         class="relative w-48 rounded-lg overflow-hidden shadow-[0_20px_45px_rgba(0,0,0,0.95)] border border-[#E5C185]/35"
                         style="aspect-ratio: {{ $frame->canvas_width ?: 600 }} / {{ $frame->canvas_height ?: 1800 }}; background-color: {{ $frame->bg_color }};">
                        @foreach($frame->slots as $slot)
                            @php
                                $cW = max($frame->canvas_width, 1);
                                $cH = max($frame->canvas_height, 1);
                                $leftPct   = ($slot->x / $cW) * 100;
                                $topPct    = ($slot->y / $cH) * 100;
                                $widthPct  = ($slot->width / $cW) * 100;
                                $heightPct = ($slot->height / $cH) * 100;
                            @endphp
                            <div class="absolute bg-white/15 border border-dashed border-[#E5C185]/50 flex items-center justify-center"
                                 style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;">
                                <span class="font-mono text-[8px] font-bold text-[#F5F0E1]/80">#{{ $slot->slot_number }}</span>
                            </div>
                        @endforeach

                        @if($frame->overlay_image)
                            <img id="overlayPreviewImg"
                                 src="{{ asset('storage/' . $frame->overlay_image) }}?v={{ time() }}"
                                 alt="{{ $frame->name }}"
                                 class="relative w-full h-full object-cover z-10">
                        @else
                            <img id="overlayPreviewImg" src="" alt="" class="hidden relative w-full h-full object-cover z-10">
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tabel Koordinat Slot -->
            <div class="luxury-card rounded-3xl p-7">
                <div class="mb-4">
                    <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#E5C185]">Kalibrasi Area Foto</span>
                    <h2 class="font-serif text-base font-bold text-[#F5F0E1] mt-0.5">
                        Koordinat Slot ({{ $frame->slots->count() }} Slot)
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#CBB8AE] border-b border-[#E5C185]/18">
                                <th class="pb-2.5">Slot</th>
                                <th class="pb-2.5">X</th>
                                <th class="pb-2.5">Y</th>
                                <th class="pb-2.5">Lebar</th>
                                <th class="pb-2.5">Tinggi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5C185]/12">
                            @foreach($frame->slots as $idx => $slot)
                                <tr>
                                    <td class="py-2.5 font-mono text-[11px] font-bold text-[#E5C185]">
                                        #{{ $slot->slot_number }}
                                    </td>
                                    <td class="py-2 pr-1.5">
                                        <input type="number" name="slots[{{ $idx }}][x]" value="{{ $slot->x }}"
                                               class="w-16 px-2 py-1.5 rounded-lg bg-[#0B0103] border border-[#E5C185]/22 font-mono text-[11px] text-[#F5F0E1]">
                                    </td>
                                    <td class="py-2 pr-1.5">
                                        <input type="number" name="slots[{{ $idx }}][y]" value="{{ $slot->y }}"
                                               class="w-16 px-2 py-1.5 rounded-lg bg-[#0B0103] border border-[#E5C185]/22 font-mono text-[11px] text-[#F5F0E1]">
                                    </td>
                                    <td class="py-2 pr-1.5">
                                        <input type="number" name="slots[{{ $idx }}][width]" value="{{ $slot->width }}"
                                               class="w-16 px-2 py-1.5 rounded-lg bg-[#0B0103] border border-[#E5C185]/22 font-mono text-[11px] text-[#F5F0E1]">
                                    </td>
                                    <td class="py-2">
                                        <input type="number" name="slots[{{ $idx }}][height]" value="{{ $slot->height }}"
                                               class="w-16 px-2 py-1.5 rounded-lg bg-[#0B0103] border border-[#E5C185]/22 font-mono text-[11px] text-[#F5F0E1]">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('overlayFileInput')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;
        const previewImg = document.getElementById('overlayPreviewImg');
        previewImg.src = URL.createObjectURL(file);
        previewImg.classList.remove('hidden');
    });
</script>
@endpush