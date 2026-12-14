@extends('layouts.admin')

@section('title', 'Kelola Frame — Snaptic Maison Atelier')

@section('content')
<div>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#E5C185]">Katalog Studio</span>
            <h1 class="font-serif text-4xl font-bold text-[#F5F0E1] tracking-tight mt-1">Kelola Frame</h1>
            <p class="text-[16px] text-[#CBB8AE] mt-1.5">Kelola koleksi bingkai couture, tata letak slot, dan status ketersediaan di bilik foto.</p>
        </div>
        <a href="{{ route('admin.frames.create') }}"
           class="px-6 py-3 rounded-full bg-gradient-to-r from-[#F5F0E1] via-[#EAD5B5] to-[#D6B682] text-[#190208] text-xs font-bold shadow-[0_12px_28px_-6px_rgba(0,0,0,0.85),inset_0_1px_0_#FFFFFF] hover:-translate-y-0.5 active:scale-95 transition self-start sm:self-auto">
            + Tambah Frame
        </a>
    </div>

    <!-- Filter & Search -->
    <form method="GET" action="{{ route('admin.frames.index') }}" class="flex flex-wrap items-center gap-2.5 mt-7">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama frame..."
               class="px-4 py-2.5 rounded-full bg-[#0D0104] border border-[#E5C185]/25 text-xs text-[#F5F0E1] placeholder-[#7D645B] shadow-inner focus:outline-none focus:border-[#E5C185] transition">

        @foreach(['semua' => 'Semua', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $key => $label)
            <a href="{{ route('admin.frames.index', ['status' => $key, 'search' => request('search')]) }}"
               class="px-4 py-2 rounded-full text-xs font-semibold transition {{ $statusFilter === $key ? 'bg-gradient-to-r from-[#F5F0E1] to-[#EAD5B5] text-[#190208] shadow-md' : 'bg-[#160207] border border-[#E5C185]/20 text-[#CBB8AE] hover:border-[#E5C185]/50 hover:text-[#F5F0E1]' }}">
                {{ $label }}
            </a>
        @endforeach
    </form>

    <!-- Tabel Daftar Frame -->
    <div class="luxury-card rounded-3xl p-6 sm:p-8 mt-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#E5C185]/80 border-b border-[#E5C185]/15">
                        <th class="pb-4 font-medium">Frame &amp; Pratinjau</th>
                        <th class="pb-4 font-medium">Jenis Tata Letak</th>
                        <th class="pb-4 font-medium">Jumlah Slot</th>
                        <th class="pb-4 font-medium">Status</th>
                        <th class="pb-4 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5C185]/10">
                    @forelse($frames as $frame)
                        <tr class="hover:bg-white/[0.02] transition">
                            <td class="py-4 font-medium text-[#F5F0E1] flex items-center gap-4">
                                @if($frame->overlay_image)
                                    <div class="w-11 h-16 rounded-lg overflow-hidden border border-[#E5C185]/40 shadow-[0_8px_20px_rgba(0,0,0,0.85)] shrink-0 flex items-center justify-center"
                                         style="background-color: {{ $frame->bg_color }};">
                                        <img src="{{ asset('storage/' . $frame->overlay_image) }}?v={{ time() }}"
                                             alt="{{ $frame->name }}"
                                             class="w-full h-full object-contain">
                                    </div>
                                @else
                                    <span class="w-11 h-16 rounded-lg border border-[#E5C185]/35 shadow-inner inline-block shrink-0"
                                          style="background-color: {{ $frame->bg_color }};"></span>
                                @endif
                                <div>
                                    <div class="font-serif text-base font-bold text-[#F5F0E1]">{{ $frame->name }}</div>
                                    <div class="font-mono text-[10px] text-[#9E877C] mt-0.5">
                                        {{ $frame->bg_color }} &middot; {{ $frame->canvas_width }}&times;{{ $frame->canvas_height }}px
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 text-[#EADBD0]">{{ $frame->layout_type }}</td>
                            <td class="py-4 font-mono text-[#E5C185]">{{ $frame->slot_count }} Slot</td>
                            <td class="py-4">
                                @if($frame->is_active)
                                    <span class="px-3 py-1 rounded-full bg-emerald-950/70 border border-emerald-400/30 text-emerald-300 font-mono text-[10px]">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[#9E877C] font-mono text-[10px]">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.frames.edit', $frame->id) }}"
                                       class="font-mono text-[11px] text-[#E5C185] hover:text-[#F5F0E1] underline underline-offset-4 transition">
                                        Edit
                                    </a>
                                    <span class="text-[#E5C185]/30">&bull;</span>
                                    <form method="POST" action="{{ route('admin.frames.destroy', $frame->id) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus frame {{ $frame->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="font-mono text-[11px] text-rose-300 hover:text-rose-200 underline underline-offset-4 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-[#9E877C]">Tidak ada data frame ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Info Pagination -->
        <div class="mt-5 pt-4 border-t border-[#E5C185]/15 flex flex-col sm:flex-row items-center justify-between gap-3 font-mono text-[11px] text-[#9E877C]">
            <span>Menampilkan {{ $frames->count() }} dari {{ $frames->total() }} frame &middot; Halaman {{ $frames->currentPage() }} dari {{ $frames->lastPage() }}</span>
            <div>{{ $frames->links() }}</div>
        </div>
    </div>
</div>
@endsection