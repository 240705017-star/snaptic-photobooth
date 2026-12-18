@extends('layouts.admin')

@section('title', 'Kelola Frame — Snaptic Studio')

@section('content')
<div class="space-y-8">
    <!-- Header Editorial -->
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FFF8F0] border border-[#E7E2DA] mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D]">
                    KATALOG STUDIO &bull; SINKRON REAL-TIME
                </span>
            </div>
            <h1 class="font-serif text-5xl sm:text-6xl font-medium text-[#141B34] tracking-tight leading-[1.06]">
                Kelola <span class="italic font-normal text-[#4E131D]">Frame.</span>
            </h1>
            <p class="text-sm sm:text-base text-[#36454F] mt-3 max-w-xl leading-relaxed">
                Setiap penambahan, perubahan status, atau penghapusan bingkai di sini otomatis terhubung langsung ke katalog pengguna.
            </p>
        </div>

        <a href="{{ route('photobooth.booth') }}" target="_blank"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] text-[#141B34] text-[13px] font-medium hover:border-[#4E131D]/40 hover:text-[#4E131D] transition self-start sm:mt-1 shrink-0">
            <svg class="w-4 h-4 text-[#4E131D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <circle cx="12" cy="13" r="3"/>
            </svg>
            <span>Buka Bilik Foto</span>
            <span class="text-xs text-[#36454F]">&nearr;</span>
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.frames.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama frame..."
                       class="w-60 sm:w-72 pl-4 pr-9 py-2.5 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] text-xs text-[#141B34] placeholder-[#36454F]/60 focus:outline-none focus:border-[#4E131D] transition">
                <svg class="w-3.5 h-3.5 text-[#36454F] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                </svg>
            </div>

            @foreach(['semua' => 'Semua', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $key => $label)
                <a href="{{ route('admin.frames.index', ['status' => $key, 'search' => request('search')]) }}"
                   class="px-4 py-2 rounded-full text-xs font-medium transition {{ $statusFilter === $key ? 'bg-[#4E131D] text-[#FFFFFF] shadow-sm' : 'bg-[#FFFFFF] border border-[#E7E2DA] text-[#36454F] hover:border-[#4E131D]/40 hover:text-[#141B34]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </form>

        <span class="font-mono text-[11px] text-[#36454F]">
            Total <strong class="text-[#141B34]">{{ $frames->total() }}</strong> bingkai terdaftar
        </span>
    </div>

    <!-- Tabel Daftar Frame -->
    <div class="luxury-card rounded-3xl p-6 sm:p-8">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#36454F] bg-[#FAF6F0] border-y border-[#E7E2DA]">
                        <th class="py-3.5 px-4 font-semibold rounded-l-xl">Frame &amp; Pratinjau</th>
                        <th class="py-3.5 px-4 font-semibold">Jenis Tata Letak</th>
                        <th class="py-3.5 px-4 font-semibold">Jumlah Slot</th>
                        <th class="py-3.5 px-4 font-semibold">Status (Klik Ubah)</th>
                        <th class="py-3.5 px-4 font-semibold text-right rounded-r-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E7E2DA]">
                    @forelse($frames as $frame)
                        <tr class="hover:bg-[#FFF8F0] transition">
                            <td class="py-4 px-4 font-medium text-[#141B34] flex items-center gap-4">
                                @php
                                    $fname = $frame->overlay_image ? basename($frame->overlay_image) : '';
                                    $slugName = \Illuminate\Support\Str::slug($frame->name) . '.png';
                                    $primaryUrl = $frame->overlay_image ? asset('storage/' . ltrim($frame->overlay_image, '/')) : asset('images/frames/' . $slugName);
                                    $fallbackUrl = $fname && file_exists(public_path('images/frames/' . $fname))
                                        ? asset('images/frames/' . $fname)
                                        : (file_exists(public_path('images/frames/' . $slugName)) ? asset('images/frames/' . $slugName) : '');
                                    $ratioW = max((int) ($frame->canvas_width ?: 1200), 1);
                                    $ratioH = max((int) ($frame->canvas_height ?: 1750), 1);
                                @endphp
                                <div class="relative h-20 rounded-lg overflow-hidden border border-[#E7E2DA] shadow-sm shrink-0 flex items-center justify-center"
                                     style="width: auto; aspect-ratio: {{ $ratioW }} / {{ $ratioH }}; background-color: {{ $frame->bg_color ?: '#FFFFFF' }};">
                                    @foreach($frame->slots as $slot)
                                        @php
                                            $leftPct = ($slot->x / $ratioW) * 100;
                                            $topPct = ($slot->y / $ratioH) * 100;
                                            $widthPct = ($slot->width / $ratioW) * 100;
                                            $heightPct = ($slot->height / $ratioH) * 100;
                                        @endphp
                                        <div class="absolute bg-[#FFFFFF] border border-black/10"
                                             style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;"></div>
                                    @endforeach
                                    @if($frame->overlay_image || $fallbackUrl)
                                        <img src="{{ $primaryUrl }}"
                                             data-fallback="{{ $fallbackUrl }}"
                                             onerror="if(!this.dataset.tried && this.dataset.fallback){this.dataset.tried='1';this.src=this.dataset.fallback;}else{this.remove();}"
                                             alt="{{ $frame->name }} @if($frame->is_premium)<span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full bg-[#4E131D] text-[#FDFBF8] font-mono text-[9px] font-bold uppercase tracking-wider">PRO</span>@endif"
                                             class="relative w-full h-full object-fill z-10">
                                    @endif
                                </div>
                                <div>
                                    <div class="font-serif text-base font-semibold text-[#141B34]">{{ $frame->name }} @if($frame->is_premium)<span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full bg-[#4E131D] text-[#FDFBF8] font-mono text-[9px] font-bold uppercase tracking-wider">PRO</span>@endif</div>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-medium text-[#141B34]">{{ $frame->layout_type }}</td>
                            <td class="py-4 px-4 font-mono text-xs font-medium text-[#4E131D]">{{ $frame->slot_count }} Slot</td>
                            <td class="py-4 px-4">
                                <form method="POST" action="{{ route('admin.frames.toggle', $frame->id) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" data-status-toggle title="Klik untuk mengubah status tampil di user"
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-mono text-[10px] font-semibold transition cursor-pointer {{ $frame->is_active ? '!bg-[#F5EFEA] !border !border-[#4E131D]/25 !text-[#4E131D] hover:!bg-[#4E131D] hover:!text-[#FFFFFF]' : '!bg-[#FAF6F0] !border !border-[#E7E2DA] !text-[#36454F] hover:!border-[#4E131D]/40' }}"
                                            style="box-shadow: none !important;">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $frame->is_active ? 'bg-current' : 'bg-[#36454F]/50' }}"></span>
                                        <span>{{ $frame->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </button>
                                </form>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.frames.edit', $frame->id) }}"
                                       class="px-3.5 py-1.5 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] text-[11px] font-medium text-[#141B34] hover:border-[#4E131D] hover:text-[#4E131D] transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.frames.destroy', $frame->id) }}"
                                          onsubmit="return openDeleteFrameModal(event, this, {{ \Illuminate\Support\Js::from($frame->name) }})">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3.5 py-1.5 rounded-full !bg-[#4E131D] !text-[#FFFFFF] text-[11px] font-medium hover:!bg-[#3A0D15] transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-[#36454F]">Tidak ada data frame ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Info Pagination -->
        <div class="mt-6 pt-4 border-t border-[#E7E2DA] flex flex-col sm:flex-row items-center justify-between gap-3 font-mono text-[11px] text-[#36454F]">
            <span>Menampilkan {{ $frames->count() }} dari {{ $frames->total() }} frame &bull; Halaman {{ $frames->currentPage() }} dari {{ $frames->lastPage() }}</span>
            <div class="snaptic-pagination">{{ $frames->links() }}</div>
        </div>
    </div>
</div>

<style>
    .snaptic-pagination nav span[aria-current="page"] > span {
        background-color: #4E131D !important;
        color: #FFFFFF !important;
        border-color: #4E131D !important;
    }
    .snaptic-pagination nav a,
    .snaptic-pagination nav span[aria-disabled="true"] > span {
        background-color: #FFFFFF !important;
        color: #141B34 !important;
        border-color: #E7E2DA !important;
    }
    .snaptic-pagination nav a:hover {
        background-color: #F5EFEA !important;
        color: #4E131D !important;
    }
</style>

<!-- Modal Konfirmasi Hapus Frame -->
<div id="deleteFrameModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#141B34]/50 backdrop-blur-xs p-4">
    <div class="bg-[#FDFBF8] border border-[#E7E2DA] rounded-3xl max-w-sm w-full p-7 shadow-2xl text-center">
        <div class="w-12 h-12 rounded-full bg-[#4E131D]/10 text-[#4E131D] flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-7 0V5a1 1 0 011-1h4a1 1 0 011 1v2"/>
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold text-[#141B34]">Hapus Frame?</h3>
        <p class="text-xs text-[#36454F] mt-2 leading-relaxed">
            Apakah kamu yakin ingin menghapus frame <strong id="deleteFrameName" class="text-[#141B34]"></strong>? Tindakan ini tidak bisa dibatalkan.
        </p>
        <div class="flex items-center justify-center gap-3 mt-6">
            <button type="button" onclick="closeDeleteFrameModal()"
                    class="px-5 py-2.5 rounded-full bg-white border border-[#E7E2DA] text-xs font-semibold text-[#141B34] hover:border-[#4E131D] transition cursor-pointer">
                Batal
            </button>
            <button type="button" id="confirmDeleteFrameBtn"
                    class="px-5 py-2.5 rounded-full bg-[#4E131D] text-white text-xs font-semibold hover:bg-[#3A0D15] transition cursor-pointer">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
    let pendingDeleteForm = null;
    function openDeleteFrameModal(event, form, frameName) {
        event.preventDefault();
        pendingDeleteForm = form;
        document.getElementById('deleteFrameName').textContent = frameName;
        const modal = document.getElementById('deleteFrameModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        return false;
    }
    function closeDeleteFrameModal() {
        pendingDeleteForm = null;
        const modal = document.getElementById('deleteFrameModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.getElementById('confirmDeleteFrameBtn')?.addEventListener('click', function () {
        if (pendingDeleteForm) pendingDeleteForm.submit();
    });
</script>
@endsection