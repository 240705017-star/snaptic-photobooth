@extends('layouts.admin')

@section('title', 'Edit Frame — Snaptic Studio')

@section('content')
<div>
    <!-- Header Editorial -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F5EFEA] border border-[#E8DFD5] mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">
                    Konfigurasi Bingkai &bull; {{ $frame->name }}
                </span>
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-[#141B34] tracking-tight leading-none">
                Edit <span class="italic font-normal text-[#4E131D]">Frame.</span>
            </h1>
            <p class="text-sm text-[#36454F] mt-2.5 max-w-xl leading-relaxed">
                Sesuaikan identitas bingkai, gambar overlay PNG, serta koordinat presisi setiap slot foto.
            </p>
        </div>

        <a href="{{ route('admin.frames.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-white border border-[#E8DFD5] text-xs font-semibold text-[#141B34] hover:border-[#4E131D] hover:text-[#4E131D] shadow-xs transition self-start sm:self-auto">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <form method="POST" action="{{ route('admin.frames.update', $frame->id) }}" enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-12 gap-7 mt-8 items-start">
        @csrf
        @method('PUT')

        <!-- Kolom Kiri: Form Pengaturan Frame -->
        <div class="lg:col-span-7 bg-white border border-[#E8DFD5] rounded-[28px] p-7 sm:p-8 shadow-xs space-y-5">
            <div class="pb-4 border-b border-[#E8DFD5]">
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">Detail Utama</span>
                <h2 class="font-serif text-xl font-bold text-[#141B34] mt-0.5">Informasi & Tampilan</h2>
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Nama Frame</label>
                <input type="text" name="name" value="{{ old('name', $frame->name) }}" required
                       class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] text-sm font-medium text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
            </div>

            @php
                $defaultLayouts = [
                    'Editorial Collage',
                    'Cinema Ticket',
                    'Collage 10',
                    'Twin Strip 8',
                    'Twin Strip 6',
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
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Jenis Layout</label>
                <select name="layout_type"
                        class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] text-sm font-medium text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    @foreach($layoutOptions as $option)
                        <option value="{{ $option }}" {{ old('layout_type', $frame->layout_type) === $option ? 'selected' : '' }}>
                            {{ $option }}
                        </option>
                    @endforeach
                </select>
            </div>

            <input type="hidden" name="slot_count" value="{{ $frame->slot_count }}">

            @php
                $bgVal = old('bg_color', $frame->bg_color ?: '#FFFFFF');
                $textVal = old('text_color', $frame->text_color ?: '#141B34');
                $swatches = ['#FFFFFF', '#FDFBF8', '#F5EFEA', '#E7E2DA', '#4E131D', '#141B34', '#36454F', '#000000', '#FDE2E4', '#E2ECE9', '#FFF1E6', '#DFE7FD'];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Warna Latar (Klik untuk Pilih)</label>
                    <div class="flex items-center gap-2.5">
                        <input type="color" id="bgColorPicker" value="{{ preg_match('/^#[0-9A-Fa-f]{6}$/', $bgVal) ? $bgVal : '#FFFFFF' }}"
                               oninput="document.getElementById('bgColorInput').value = this.value.toUpperCase(); document.getElementById('framePreviewCanvas').style.backgroundColor = this.value;"
                               class="w-11 h-11 rounded-xl border border-[#E8DFD5] shadow-2xs shrink-0 cursor-pointer bg-transparent p-0.5">
                        <input type="text" id="bgColorInput" name="bg_color" value="{{ $bgVal }}" required
                               oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)){document.getElementById('bgColorPicker').value = this.value;} document.getElementById('framePreviewCanvas').style.backgroundColor = this.value;"
                               class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-xs font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    </div>
                    <div class="flex flex-wrap gap-1.5 mt-2.5">
                        @foreach($swatches as $hex)
                            <button type="button" title="{{ $hex }}"
                                    onclick="document.getElementById('bgColorInput').value='{{ $hex }}'; document.getElementById('bgColorPicker').value='{{ $hex }}'; document.getElementById('framePreviewCanvas').style.backgroundColor='{{ $hex }}';"
                                    class="w-5 h-5 rounded-full border border-[#E8DFD5] hover:scale-110 transition cursor-pointer"
                                    style="background-color: {{ $hex }};"></button>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Warna Teks (Klik untuk Pilih)</label>
                    <div class="flex items-center gap-2.5">
                        <input type="color" id="textColorPicker" value="{{ preg_match('/^#[0-9A-Fa-f]{6}$/', $textVal) ? $textVal : '#141B34' }}"
                               oninput="document.getElementById('textColorInput').value = this.value.toUpperCase();"
                               class="w-11 h-11 rounded-xl border border-[#E8DFD5] shadow-2xs shrink-0 cursor-pointer bg-transparent p-0.5">
                        <input type="text" id="textColorInput" name="text_color" value="{{ $textVal }}" required
                               oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)){document.getElementById('textColorPicker').value = this.value;}"
                               class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-xs font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    </div>
                    <div class="flex flex-wrap gap-1.5 mt-2.5">
                        @foreach($swatches as $hex)
                            <button type="button" title="{{ $hex }}"
                                    onclick="document.getElementById('textColorInput').value='{{ $hex }}'; document.getElementById('textColorPicker').value='{{ $hex }}';"
                                    class="w-5 h-5 rounded-full border border-[#E8DFD5] hover:scale-110 transition cursor-pointer"
                                    style="background-color: {{ $hex }};"></button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">
                    Ganti Overlay PNG (Opsional)
                </label>
                <div class="p-4 rounded-2xl bg-[#F7F3EC] border border-dashed border-[#D6C7B8]">
                    <input type="file" name="overlay_image" accept="image/png" id="overlayFileInput"
                           class="w-full text-xs text-[#36454F] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#4E131D] file:text-white hover:file:bg-[#3A0D15] file:transition cursor-pointer">
                    <p class="font-mono text-[11px] text-[#36454F] mt-2.5">
                        File aktif: <span class="font-semibold text-[#141B34]">{{ $frame->overlay_image ? basename($frame->overlay_image) : 'Belum ada overlay PNG' }}</span>
                    </p>
                </div>
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Status Katalog</label>
                <select name="is_active"
                        class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] text-sm font-medium text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    <option value="1" {{ $frame->is_active ? 'selected' : '' }}>Aktif (Tampil di Bilik Foto)</option>
                    <option value="0" {{ !$frame->is_active ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
                </select>
            </div>
            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Akses Template</label>
                <select name="is_premium"
                        class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] text-sm font-medium text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    <option value="0" {{ !(\->is_premium ?? false) ? 'selected' : '' }}>Gratis (Semua Pengguna)</option>
                    <option value="1" {{ (\->is_premium ?? false) ? 'selected' : '' }}>Premium &bull; Snaptic Pro (Berlangganan)</option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-5 border-t border-[#E8DFD5]">
                <button type="submit"
                        class="px-7 py-3 rounded-full bg-[#4E131D] text-white text-xs font-semibold shadow-sm hover:bg-[#3A0D15] transition cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.frames.index') }}"
                   class="px-6 py-3 rounded-full bg-white border border-[#E8DFD5] text-[#141B34] text-xs font-semibold hover:border-[#4E131D] hover:text-[#4E131D] transition">
                    Batal
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Visual Preview Frame + Koordinat Slot -->
        <div class="lg:col-span-5 space-y-6">
            @php
                $fname = $frame->overlay_image ? basename($frame->overlay_image) : '';
                $slugName = \Illuminate\Support\Str::slug($frame->name) . '.png';
                $primaryUrl = $frame->overlay_image ? asset('storage/' . ltrim($frame->overlay_image, '/')) : asset('images/frames/' . $slugName);
                $fallbackUrl = $fname && file_exists(public_path('images/frames/' . $fname))
                    ? asset('images/frames/' . $fname)
                    : (file_exists(public_path('images/frames/' . $slugName)) ? asset('images/frames/' . $slugName) : '');
            @endphp

            <!-- Live Preview Frame PNG -->
            <div class="bg-white border border-[#E8DFD5] rounded-[28px] p-7 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">Visual Frame</span>
                        <h2 class="font-serif text-lg font-bold text-[#141B34] mt-0.5">Preview Desain Aktif</h2>
                    </div>
                    <span class="font-mono text-[10px] font-semibold text-[#36454F] px-3 py-1 rounded-full bg-[#F7F3EC] border border-[#E8DFD5]">
                        {{ $frame->canvas_width }}&times;{{ $frame->canvas_height }}px
                    </span>
                </div>

                <div class="w-full py-7 px-4 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] flex items-center justify-center">
                    <div id="framePreviewCanvas"
                         class="relative w-48 rounded-xl overflow-hidden shadow-[0_14px_32px_rgba(20,27,52,0.14)] border border-[#E8DFD5] "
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
                            <div class="absolute bg-white/75 border border-dashed border-[#4E131D]/35 flex items-center justify-center"
                                 style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;">
                                <span class="font-mono text-[8px] font-bold text-[#4E131D]/70">#{{ $slot->slot_number }}</span>
                            </div>
                        @endforeach

                        @if($frame->overlay_image || $fallbackUrl)
                            <img id="overlayPreviewImg"
                                 src="{{ $primaryUrl }}?v={{ time() }}"
                                 @if($fallbackUrl) onerror="this.onerror=null; this.src='{{ $fallbackUrl }}?v={{ time() }}';" @else onerror="this.style.display='none';" @endif
                                 alt="{{ $frame->name }}"
                                 class="relative w-full h-full object-cover z-10">
                        @else
                            <img id="overlayPreviewImg" src="" alt="" class="hidden relative w-full h-full object-cover z-10">
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tabel Koordinat Slot -->
            <div class="bg-white border border-[#E8DFD5] rounded-[28px] p-7 shadow-xs">
                <div class="mb-4 pb-3 border-b border-[#E8DFD5]">
                    <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">Kalibrasi Area Foto</span>
                    <h2 class="font-serif text-lg font-bold text-[#141B34] mt-0.5">
                        Koordinat Slot ({{ $frame->slots->count() }} Slot)
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#36454F] border-b border-[#E8DFD5]">
                                <th class="pb-2.5 font-semibold">Slot</th>
                                <th class="pb-2.5 font-semibold">X</th>
                                <th class="pb-2.5 font-semibold">Y</th>
                                <th class="pb-2.5 font-semibold">Lebar</th>
                                <th class="pb-2.5 font-semibold">Tinggi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0E9DF]">
                            @foreach($frame->slots as $idx => $slot)
                                <tr>
                                    <td class="py-2.5 font-mono text-[11px] font-bold text-[#4E131D]">
                                        #{{ $slot->slot_number }}
                                    </td>
                                    <td class="py-2 pr-1.5">
                                        <input type="number" name="slots[{{ $idx }}][x]" value="{{ $slot->x }}"
                                               class="w-16 px-2.5 py-1.5 rounded-xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-[11px] font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                                    </td>
                                    <td class="py-2 pr-1.5">
                                        <input type="number" name="slots[{{ $idx }}][y]" value="{{ $slot->y }}"
                                               class="w-16 px-2.5 py-1.5 rounded-xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-[11px] font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                                    </td>
                                    <td class="py-2 pr-1.5">
                                        <input type="number" name="slots[{{ $idx }}][width]" value="{{ $slot->width }}"
                                               class="w-16 px-2.5 py-1.5 rounded-xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-[11px] font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                                    </td>
                                    <td class="py-2">
                                        <input type="number" name="slots[{{ $idx }}][height]" value="{{ $slot->height }}"
                                               class="w-16 px-2.5 py-1.5 rounded-xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-[11px] font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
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
        previewImg.style.display = 'block';
        previewImg.classList.remove('hidden');
    });
</script>
@endpush