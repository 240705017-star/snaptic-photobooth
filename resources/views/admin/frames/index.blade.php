@extends('layouts.admin')

@section('title', 'Kelola Frame — Snaptic Studio')

@section('content')
<div class="space-y-8">
    <!-- Header Editorial (Konsisten dengan Dashboard & Halaman User) -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-2">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FFF8F0] border border-[#E7E2DA] mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D]">
                    KATALOG STUDIO &bull; MANAJEMEN BINGKAI
                </span>
            </div>
            <h1 class="font-serif text-5xl sm:text-6xl lg:text-[64px] font-medium text-[#141B34] tracking-tight leading-[1.06]">
                Kelola <span class="italic font-normal text-[#4E131D]">Frame.</span>
            </h1>
            <p class="text-base sm:text-lg text-[#36454F] mt-4 max-w-xl leading-relaxed">
                Kelola koleksi bingkai studio, tata letak slot, dan status ketersediaan di layar bilik foto.
            </p>
        </div>

        <a href="{{ url('/booth') }}" target="_blank"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] text-[#141B34] text-[13px] font-medium hover:border-[#4E131D]/40 hover:text-[#4E131D] transition self-start sm:self-auto shrink-0">
            <x-snaptic-icon name="camera" class="w-4 h-4 text-[#4E131D]" />
            <span>Pratinjau Bilik Foto</span>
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
                        <th class="py-3.5 px-4 font-semibold">Status</th>
                        <th class="py-3.5 px-4 font-semibold text-right rounded-r-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E7E2DA]">
                    @forelse($frames as $frame)
                        <tr class="hover:bg-[#FFF8F0] transition">
                            <td class="py-4 px-4 font-medium text-[#141B34] flex items-center gap-4">
                                <div class="w-11 h-16 rounded-xl overflow-hidden border border-[#E7E2DA] shadow-xs shrink-0 flex items-center justify-center relative"
                                     style="background-color: {{ $frame->bg_color ?: '#FFFFFF' }};">
                                    @if($frame->overlay_image)
                                        <img src="{{ asset('storage/' . $frame->overlay_image) }}"
                                             alt="{{ $frame->name }}"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                             class="w-full h-full object-contain">
                                    @endif
                                    <div style="display: {{ $frame->overlay_image ? 'none' : 'flex' }};"
                                         class="w-full h-full flex-col items-center justify-center gap-1 p-1.5">
                                        <span class="w-full flex-1 rounded-[3px] bg-[#FFFFFF]/90 border border-[#141B34]/15"></span>
                                        <span class="w-full flex-1 rounded-[3px] bg-[#FFFFFF]/90 border border-[#141B34]/15"></span>
                                    </div>
                                </div>
                                <div>
                                    <div class="font-serif text-base font-semibold text-[#141B34]">{{ $frame->name }}</div>
                                    <div class="font-mono text-[11px] text-[#36454F] mt-0.5">
                                        {{ strtoupper($frame->bg_color) }} &bull; {{ $frame->canvas_width }}&times;{{ $frame->canvas_height }}px
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-medium text-[#141B34]">{{ $frame->layout_type }}</td>
                            <td class="py-4 px-4 font-mono text-xs font-medium text-[#4E131D]">{{ $frame->slot_count }} Slot</td>
                            <td class="py-4 px-4">
                                @if($frame->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F5EFEA] border border-[#4E131D]/20 text-[#4E131D] font-mono text-[10px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FAF6F0] border border-[#E7E2DA] text-[#36454F] font-mono text-[10px]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#36454F]/50"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.frames.edit', $frame->id) }}"
                                       class="px-3.5 py-1.5 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] text-[11px] font-medium text-[#141B34] hover:border-[#4E131D] hover:text-[#4E131D] transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.frames.destroy', $frame->id) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus frame {{ $frame->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3.5 py-1.5 rounded-full bg-[#FFF8F0] border border-[#E7E2DA] text-[11px] font-medium text-[#4E131D] hover:bg-[#4E131D] hover:text-[#FFFFFF] hover:border-[#4E131D] transition cursor-pointer">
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
@endsection