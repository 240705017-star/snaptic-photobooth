@extends('layouts.admin')

@section('title', 'Tambah Frame Baru — Snaptic Studio')

@section('content')
<div>
    <!-- Header Editorial -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F5EFEA] border border-[#E8DFD5] mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">
                    Katalog Studio &bull; Bingkai Baru
                </span>
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-[#141B34] tracking-tight leading-none">
                Tambah <span class="italic font-normal text-[#4E131D]">Frame.</span>
            </h1>
            <p class="text-sm text-[#36454F] mt-2.5 max-w-xl leading-relaxed">
                Buat bingkai baru lengkap dengan pilihan warna, gambar overlay PNG, serta koordinat presisi setiap slot foto.
            </p>
        </div>

        <a href="{{ route('admin.frames.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-white border border-[#E8DFD5] text-xs font-semibold text-[#141B34] hover:border-[#4E131D] hover:text-[#4E131D] shadow-xs transition self-start sm:self-auto">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <form method="POST" action="{{ route('admin.frames.store') }}" enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-12 gap-7 mt-8 items-start">
        @csrf

        <!-- Kolom Kiri: Form Pengaturan Frame -->
        <div class="lg:col-span-7 bg-white border border-[#E8DFD5] rounded-[28px] p-7 sm:p-8 shadow-xs space-y-5">
            <div class="pb-4 border-b border-[#E8DFD5]">
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">Detail Utama</span>
                <h2 class="font-serif text-xl font-bold text-[#141B34] mt-0.5">Informasi & Tampilan</h2>
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Nama Frame</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Sunset Pop"
                       class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] text-sm font-medium text-[#141B34] placeholder-[#36454F]/50 focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Jenis Layout</label>
                <select id="layout-select" name="layout_type" onchange="applyLayoutPreset()"
                        class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] text-sm font-medium text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    <option value="Strip 3">Strip 3</option>
                    <option value="Strip 4">Strip 4</option>
                    <option value="Grid 2x2">Grid 2&times;2</option>
                </select>
            </div>

            <input type="hidden" id="slot-count-input" name="slot_count" value="3">

            @php
                $swatches = ['#FFFFFF', '#FDFBF8', '#F5EFEA', '#E7E2DA', '#4E131D', '#141B34', '#36454F', '#000000', '#FDE2E4', '#E2ECE9', '#FFF1E6', '#DFE7FD'];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Warna Latar (Klik untuk Pilih)</label>
                    <div class="flex items-center gap-2.5">
                        <input type="color" id="bg-color-picker" value="#FFFFFF"
                               oninput="syncColor('bg', this.value)"
                               class="w-11 h-11 rounded-xl border border-[#E8DFD5] shadow-2xs shrink-0 cursor-pointer bg-transparent p-0.5">
                        <input type="text" id="bg-color-text" name="bg_color" value="{{ old('bg_color', '#FFFFFF') }}" required
                               oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)){syncColor('bg', this.value)}"
                               class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-xs font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    </div>
                    <div class="flex flex-wrap gap-1.5 mt-2.5">
                        @foreach($swatches as $hex)
                            <button type="button" title="{{ $hex }}" onclick="syncColor('bg', '{{ $hex }}')"
                                    class="w-5 h-5 rounded-full border border-[#E8DFD5] hover:scale-110 transition cursor-pointer"
                                    style="background-color: {{ $hex }};"></button>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Warna Teks (Klik untuk Pilih)</label>
                    <div class="flex items-center gap-2.5">
                        <input type="color" id="text-color-picker" value="#141B34"
                               oninput="syncColor('text', this.value)"
                               class="w-11 h-11 rounded-xl border border-[#E8DFD5] shadow-2xs shrink-0 cursor-pointer bg-transparent p-0.5">
                        <input type="text" id="text-color-text" name="text_color" value="{{ old('text_color', '#141B34') }}" required
                               oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)){syncColor('text', this.value)}"
                               class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-xs font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    </div>
                    <div class="flex flex-wrap gap-1.5 mt-2.5">
                        @foreach($swatches as $hex)
                            <button type="button" title="{{ $hex }}" onclick="syncColor('text', '{{ $hex }}')"
                                    class="w-5 h-5 rounded-full border border-[#E8DFD5] hover:scale-110 transition cursor-pointer"
                                    style="background-color: {{ $hex }};"></button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">
                    Upload Overlay PNG (Opsional)
                </label>
                <div class="p-4 rounded-2xl bg-[#F7F3EC] border border-dashed border-[#D6C7B8]">
                    <input type="file" name="overlay_image" accept="image/png" id="overlayFileInput"
                           class="w-full text-xs text-[#36454F] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#4E131D] file:text-white hover:file:bg-[#3A0D15] file:transition cursor-pointer">
                    <p class="font-mono text-[11px] text-[#36454F] mt-2.5">
                        Gunakan file PNG transparan agar slot foto terlihat rapi.
                    </p>
                </div>
            </div>

            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Status Katalog</label>
                <select name="is_active"
                        class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] text-sm font-medium text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    <option value="1" selected>Aktif (Tampil di Bilik Foto)</option>
                    <option value="0">Nonaktif (Disembunyikan)</option>
                </select>
            </div>
            <div>
                <label class="block font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] font-semibold mb-2">Akses Template</label>
                <select name="is_premium"
                        class="w-full px-4 py-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] text-sm font-medium text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition">
                    <option value="0" selected>Gratis (Semua Pengguna)</option>
                    <option value="1" >Premium &bull; Snaptic Pro (Berlangganan)</option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-5 border-t border-[#E8DFD5]">
                <button type="submit"
                        class="px-7 py-3 rounded-full bg-[#4E131D] text-white text-xs font-semibold shadow-sm hover:bg-[#3A0D15] transition cursor-pointer">
                    Simpan Frame
                </button>
                <a href="{{ route('admin.frames.index') }}"
                   class="px-6 py-3 rounded-full bg-white border border-[#E8DFD5] text-[#141B34] text-xs font-semibold hover:border-[#4E131D] hover:text-[#4E131D] transition">
                    Batal
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Visual Preview Frame + Koordinat Slot -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Live Preview Frame -->
            <div class="bg-white border border-[#E8DFD5] rounded-[28px] p-7 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">Visual Frame</span>
                        <h2 class="font-serif text-lg font-bold text-[#141B34] mt-0.5">Preview Desain</h2>
                    </div>
                    <span id="preview-slot-badge" class="font-mono text-[10px] font-semibold text-[#36454F] px-3 py-1 rounded-full bg-[#F7F3EC] border border-[#E8DFD5]">
                        3 Slot
                    </span>
                </div>

                <div class="w-full py-7 px-4 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] flex items-center justify-center">
                    <div id="preview-box" class="relative p-3 rounded-xl shadow-[0_14px_32px_rgba(20,27,52,0.14)] border border-[#E8DFD5] transition-all overflow-hidden"
                         style="background-color: #FFFFFF;">
                        <img id="overlayPreviewImg" src="" alt="" class="hidden absolute inset-0 w-full h-full object-cover z-10 pointer-events-none">
                        <div id="preview-slots-container" class="space-y-2 w-40"></div>
                        <div id="preview-brand" class="text-center font-mono text-[8px] font-bold tracking-[0.25em] mt-2.5" style="color: #141B34;">
                            SNAPTIC
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Koordinat Slot -->
            <div class="bg-white border border-[#E8DFD5] rounded-[28px] p-7 shadow-xs">
                <div class="mb-4 pb-3 border-b border-[#E8DFD5]">
                    <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">Kalibrasi Area Foto</span>
                    <h2 class="font-serif text-lg font-bold text-[#141B34] mt-0.5">
                        Koordinat Slot (<span id="slot-count-label">3</span> Slot)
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
                        <tbody id="slots-table-body" class="divide-y divide-[#F0E9DF]"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const presets = {
        'Strip 3': [
            { x: 40, y: 40,  width: 560, height: 420 },
            { x: 40, y: 484, width: 560, height: 420 },
            { x: 40, y: 928, width: 560, height: 420 },
        ],
        'Strip 4': [
            { x: 40, y: 40,   width: 560, height: 410 },
            { x: 40, y: 474,  width: 560, height: 410 },
            { x: 40, y: 908,  width: 560, height: 410 },
            { x: 40, y: 1342, width: 560, height: 410 },
        ],
        'Grid 2x2': [
            { x: 40,  y: 40,  width: 560, height: 420 },
            { x: 640, y: 40,  width: 560, height: 420 },
            { x: 40,  y: 484, width: 560, height: 420 },
            { x: 640, y: 484, width: 560, height: 420 },
        ]
    };

    function syncColor(type, val) {
        const upper = val.toUpperCase();
        if (type === 'bg') {
            document.getElementById('bg-color-picker').value = val;
            document.getElementById('bg-color-text').value = upper;
            document.getElementById('preview-box').style.backgroundColor = val;
        } else {
            document.getElementById('text-color-picker').value = val;
            document.getElementById('text-color-text').value = upper;
            document.getElementById('preview-brand').style.color = val;
        }
    }

    document.getElementById('overlayFileInput')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;
        const previewImg = document.getElementById('overlayPreviewImg');
        previewImg.src = URL.createObjectURL(file);
        previewImg.classList.remove('hidden');
    });

    function applyLayoutPreset() {
        const layout = document.getElementById('layout-select').value;
        const slots = presets[layout];

        document.getElementById('slot-count-input').value = slots.length;
        document.getElementById('slot-count-label').textContent = slots.length;
        document.getElementById('preview-slot-badge').textContent = slots.length + ' Slot';

        const container = document.getElementById('preview-slots-container');
        container.className = layout === 'Grid 2x2' ? 'grid grid-cols-2 gap-2 w-52' : 'space-y-2 w-40';
        container.innerHTML = '';

        const tbody = document.getElementById('slots-table-body');
        tbody.innerHTML = '';

        slots.forEach((s, idx) => {
            container.innerHTML += `
                <div class="aspect-[4/3] bg-white/75 border border-dashed border-[#4E131D]/35 flex items-center justify-center">
                    <span class="font-mono text-[8px] font-bold text-[#4E131D]/70">#${idx + 1}</span>
                </div>`;

            tbody.innerHTML += `
                <tr>
                    <td class="py-2.5 font-mono text-[11px] font-bold text-[#4E131D]">#${idx + 1}</td>
                    <td class="py-2 pr-1.5"><input type="number" name="slots[${idx}][x]" value="${s.x}" class="w-16 px-2.5 py-1.5 rounded-xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-[11px] font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition"></td>
                    <td class="py-2 pr-1.5"><input type="number" name="slots[${idx}][y]" value="${s.y}" class="w-16 px-2.5 py-1.5 rounded-xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-[11px] font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition"></td>
                    <td class="py-2 pr-1.5"><input type="number" name="slots[${idx}][width]" value="${s.width}" class="w-16 px-2.5 py-1.5 rounded-xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-[11px] font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition"></td>
                    <td class="py-2"><input type="number" name="slots[${idx}][height]" value="${s.height}" class="w-16 px-2.5 py-1.5 rounded-xl bg-[#F7F3EC] border border-[#E8DFD5] font-mono text-[11px] font-semibold text-[#141B34] focus:outline-none focus:bg-white focus:border-[#4E131D] transition"></td>
                </tr>`;
        });
    }

    applyLayoutPreset();
</script>
@endpush