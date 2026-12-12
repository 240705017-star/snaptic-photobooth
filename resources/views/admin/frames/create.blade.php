@extends('layouts.admin')

@section('title', 'Tambah Frame Baru — SnapBox Admin')

@section('content')
<div class="max-w-5xl">
    <h1 class="text-4xl font-extrabold text-white tracking-tight">Tambah frame baru</h1>

    <form method="POST" action="{{ route('admin.frames.store') }}" enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-8 items-start">
        @csrf

        <!-- Kolom Kiri: Form Input -->
        <div class="lg:col-span-7 bg-[#13161C] border border-[#222631] rounded-2xl p-7 space-y-5">
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Nama frame</label>
                <input type="text" name="name" required placeholder="Sunset Pop"
                       class="w-full px-4 py-3 rounded-xl bg-[#0B0D11] border border-[#222631] text-sm text-white focus:outline-none focus:border-[#D4FF33]">
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Jenis layout</label>
                <select id="layout-select" name="layout_type" onchange="applyLayoutPreset()"
                        class="w-full px-4 py-3 rounded-xl bg-[#0B0D11] border border-[#222631] text-sm text-white focus:outline-none focus:border-[#D4FF33]">
                    <option value="Strip 3">Strip 3</option>
                    <option value="Strip 4">Strip 4</option>
                    <option value="Grid 2x2">Grid 2×2</option>
                </select>
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Jumlah slot foto</label>
                <input type="number" id="slot-count-input" name="slot_count" value="3" readonly
                       class="w-full px-4 py-3 rounded-xl bg-[#0B0D11] border border-[#222631] text-sm text-gray-300">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Warna latar</label>
                    <div class="flex items-center gap-2.5 px-3 py-2 rounded-xl bg-[#0B0D11] border border-[#222631]">
                        <input type="color" id="bg-color-picker" value="#F4A259" oninput="syncColor('bg', this.value)" class="w-6 h-6 rounded bg-transparent border-0 cursor-pointer">
                        <input type="text" id="bg-color-text" name="bg_color" value="#F4A259" oninput="syncColor('bg', this.value)" class="w-full bg-transparent text-xs text-white focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1.5">Warna teks</label>
                    <div class="flex items-center gap-2.5 px-3 py-2 rounded-xl bg-[#0B0D11] border border-[#222631]">
                        <input type="color" id="text-color-picker" value="#1B1B1B" oninput="syncColor('text', this.value)" class="w-6 h-6 rounded bg-transparent border-0 cursor-pointer">
                        <input type="text" id="text-color-text" name="text_color" value="#1B1B1B" oninput="syncColor('text', this.value)" class="w-full bg-transparent text-xs text-white focus:outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Overlay PNG transparan (opsional)</label>
                <label class="flex flex-col items-center justify-center w-full h-24 border border-dashed border-[#222631] rounded-xl bg-[#0B0D11] cursor-pointer hover:border-gray-600 transition">
                    <span id="file-label" class="text-xs text-gray-400">Tarik file PNG ke sini atau klik upload</span>
                    <input type="file" name="overlay_image" accept="image/png" class="hidden"
                           onchange="document.getElementById('file-label').textContent = this.files[0]?.name || 'Tarik file PNG ke sini atau klik upload'">
                </label>
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-2">Status</label>
                <input type="hidden" id="status-input" name="is_active" value="1">
                <div class="flex gap-2.5">
                    <button type="button" id="btn-status-1" onclick="setStatus(1)"
                            class="px-5 py-2 rounded-full text-xs font-bold bg-[#D4FF33] text-black">Aktif</button>
                    <button type="button" id="btn-status-0" onclick="setStatus(0)"
                            class="px-5 py-2 rounded-full text-xs font-semibold bg-[#0B0D11] border border-[#222631] text-gray-300">Nonaktif</button>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#D4FF33] text-black text-xs font-bold hover:bg-[#c2ee22] transition">
                    Simpan frame
                </button>
                <a href="{{ route('admin.frames.index') }}" class="px-6 py-3 rounded-xl bg-[#0B0D11] border border-[#222631] text-white text-xs font-semibold hover:border-gray-600 transition">
                    Batal
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Pratinjau & Koordinat Slot -->
        <div class="lg:col-span-5 bg-[#13161C] border border-[#222631] rounded-2xl p-7">
            <h2 class="text-base font-bold text-white mb-5">Pratinjau dan posisi slot</h2>

            <div class="flex justify-center">
                <div id="preview-box" class="p-3 rounded-xl shadow-xl transition-all" style="background-color: #F4A259;">
                    <div id="preview-slots-container" class="space-y-2 w-44"></div>
                    <div id="preview-brand" class="text-center text-[8px] font-bold tracking-[0.25em] mt-2.5" style="color: #1B1B1B;">
                        SNAPBOX
                    </div>
                </div>
            </div>

            <!-- Tabel Koordinat Slot -->
            <div class="mt-6">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-gray-400 border-b border-[#222631]">
                            <th class="pb-2 font-medium">Slot</th>
                            <th class="pb-2 font-medium">X</th>
                            <th class="pb-2 font-medium">Y</th>
                            <th class="pb-2 font-medium">Lebar</th>
                            <th class="pb-2 font-medium">Tinggi</th>
                        </tr>
                    </thead>
                    <tbody id="slots-table-body" class="divide-y divide-[#222631]/60 text-gray-200"></tbody>
                </table>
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
        if (type === 'bg') {
            document.getElementById('bg-color-picker').value = val;
            document.getElementById('bg-color-text').value = val;
            document.getElementById('preview-box').style.backgroundColor = val;
        } else {
            document.getElementById('text-color-picker').value = val;
            document.getElementById('text-color-text').value = val;
            document.getElementById('preview-brand').style.color = val;
            applyLayoutPreset();
        }
    }

    function setStatus(val) {
        document.getElementById('status-input').value = val;
        document.getElementById('btn-status-1').className = val === 1
            ? 'px-5 py-2 rounded-full text-xs font-bold bg-[#D4FF33] text-black'
            : 'px-5 py-2 rounded-full text-xs font-semibold bg-[#0B0D11] border border-[#222631] text-gray-300';
        document.getElementById('btn-status-0').className = val === 0
            ? 'px-5 py-2 rounded-full text-xs font-bold bg-[#D4FF33] text-black'
            : 'px-5 py-2 rounded-full text-xs font-semibold bg-[#0B0D11] border border-[#222631] text-gray-300';
    }

    function applyLayoutPreset() {
        const layout = document.getElementById('layout-select').value;
        const slots = presets[layout];
        const textColor = document.getElementById('text-color-text').value;

        document.getElementById('slot-count-input').value = slots.length;

        const container = document.getElementById('preview-slots-container');
        container.className = layout === 'Grid 2x2' ? 'grid grid-cols-2 gap-2 w-60' : 'space-y-2 w-44';
        container.innerHTML = '';

        const tbody = document.getElementById('slots-table-body');
        tbody.innerHTML = '';

        slots.forEach((s, idx) => {
            container.innerHTML += `
                <div class="aspect-[4/3] border border-dashed flex items-center justify-center text-[10px] font-semibold"
                     style="border-color: ${textColor}; color: ${textColor};">
                    Slot ${idx + 1}
                </div>`;

            tbody.innerHTML += `
                <tr>
                    <td class="py-2.5">${idx + 1}</td>
                    <td class="py-2.5"><input type="number" name="slots[${idx}][x]" value="${s.x}" class="w-12 bg-transparent focus:outline-none"></td>
                    <td class="py-2.5"><input type="number" name="slots[${idx}][y]" value="${s.y}" class="w-12 bg-transparent focus:outline-none"></td>
                    <td class="py-2.5"><input type="number" name="slots[${idx}][width]" value="${s.width}" class="w-12 bg-transparent focus:outline-none"></td>
                    <td class="py-2.5"><input type="number" name="slots[${idx}][height]" value="${s.height}" class="w-12 bg-transparent focus:outline-none"></td>
                </tr>`;
        });
    }

    applyLayoutPreset();
</script>
@endpush