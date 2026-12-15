@extends('layouts.snapbox')

@section('title', 'Galeri Saya — Snaptic Studio')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-24">
    <!-- Header & Kontrol Filter -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#4E131D]">Arsip Studio Pribadi</span>
            <h1 class="font-serif text-3xl sm:text-4xl lg:text-[42px] font-medium text-[#141B34] tracking-tight mt-1">Galeri <span class="italic font-normal text-[#4E131D]">Saya.</span></h1>
            <p class="text-sm text-[#36454F] mt-1.5">{{ $photostrips->total() }} foto tersimpan dalam koleksi pribadimu.</p>
        </div>

        <!-- Pencarian & Filter Pills -->
        <form method="GET" action="{{ route('gallery.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama frame..."
                class="px-4 py-1.5 rounded-full text-xs bg-[#F5EFEA] border border-[#E7E2DA] text-[#141B34] placeholder-[#36454F]/55 focus:bg-[#FFF8F0] focus:border-[#4E131D] focus:outline-none hover:border-[#4E131D]/40 transition w-44 sm:w-52"
            >

            <a href="{{ route('gallery.index', ['sort' => 'latest', 'search' => request('search')]) }}"
               class="{{ $sort === 'latest'
                   ? 'px-4 py-1.5 rounded-full text-xs font-medium bg-[#4E131D] text-[#FFFFFF] shadow transition'
                   : 'px-4 py-1.5 rounded-full text-xs font-semibold bg-[#FFFFFF] border border-[#E7E2DA] text-[#36454F] hover:border-[#4E131D]/40 hover:text-[#141B34] transition' }}">
                Terbaru
            </a>

            <a href="{{ route('gallery.index', ['sort' => 'oldest', 'search' => request('search')]) }}"
               class="{{ $sort === 'oldest'
                   ? 'px-4 py-1.5 rounded-full text-xs font-medium bg-[#4E131D] text-[#FFFFFF] shadow transition'
                   : 'px-4 py-1.5 rounded-full text-xs font-semibold bg-[#FFFFFF] border border-[#E7E2DA] text-[#36454F] hover:border-[#4E131D]/40 hover:text-[#141B34] transition' }}">
                Terlama
            </a>
        </form>
    </div>

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="mt-8 px-5 py-3.5 rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] text-xs text-[#141B34] flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Grid Kartu Galeri -->
    @if($photostrips->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7 mt-10">
            @foreach($photostrips as $strip)
                <div class="group rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_10px_28px_-6px_rgba(20,27,52,0.09),0_2px_6px_rgba(78,19,29,0.04)] p-6 flex flex-col items-center justify-between transition duration-300 hover:-translate-y-1 hover:border-[#E7E2DA]">

                    <!-- Area Preview Hasil Photostrip -->
                    <a href="{{ route('photobooth.result', $strip) }}"
                       class="group relative w-full py-6 px-4 rounded-2xl bg-[#F7F3EC] border border-[#E7E2DA]/80 flex items-center justify-center min-h-[290px] overflow-hidden">
                        <img src="{{ asset('storage/' . $strip->image_path) }}"
                             alt="{{ $strip->frame->name ?? 'Snaptic Photostrip' }}"
                             class="max-h-64 w-auto object-contain rounded-lg shadow-[0_14px_32px_rgba(20,27,52,0.16)] border border-[#E7E2DA] transition duration-500 group-hover:scale-105" onerror="this.style.display='none';this.nextElementSibling.classList.remove('hidden');"><div class="hidden flex flex-col items-center justify-center text-center px-4 py-8"><span class="w-11 h-11 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] flex items-center justify-center text-[#4E131D] mb-2.5 shadow-sm"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 15l-5-5L5 20"/></svg></span><span class="font-serif text-sm font-medium text-[#141B34]">{{ $strip->frame->name ?? 'Snaptic Edition' }}</span><span class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#36454F] mt-1">Arsip Tersimpan</span></div>

                        <div class="absolute inset-0 bg-[#141B34]/20 backdrop-blur-[1px] opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                            <span class="px-5 py-2 rounded-full text-xs font-medium bg-[#4E131D] text-[#FFFFFF] shadow">
                                Lihat Hasil & QR
                            </span>
                        </div>
                    </a>

                    <!-- Info & Aksi -->
                    <div class="w-full text-center mt-6">
                        <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#36454F]">
                            {{ $strip->created_at->translatedFormat('d M Y • H:i') }}
                        </span>
                        <h2 class="font-serif text-xl font-medium text-[#141B34] mt-1 truncate">
                            {{ $strip->frame->name ?? 'Snaptic Edition' }}
                        </h2>

                        <div class="mt-5 flex items-center gap-2.5">
                            <a href="{{ route('photobooth.result', $strip) }}"
                               class="flex-1 inline-flex items-center justify-center py-3 rounded-full bg-[#4E131D] hover:bg-[#3A0D15] text-xs font-medium text-[#FFFFFF] shadow-md transition">
                                Buka & Unduh
                            </a>

                            <form method="POST" action="{{ route('gallery.destroy', $strip) }}"
                                  onsubmit="return openDeleteGalleryModal(event, this, {{ \Illuminate\Support\Js::from($strip->frame->name ?? 'Snaptic Edition') }});">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        title="Hapus Foto"
                                        class="px-4 py-3 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] text-xs font-medium text-[#36454F] hover:bg-red-50 hover:border-red-300 hover:text-red-700 transition cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $photostrips->links() }}
        </div>
    @else
        <!-- Empty State Senada Koleksi Frame -->
        <div class="mt-10 text-center py-20 px-6 group rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_10px_28px_-6px_rgba(20,27,52,0.09),0_2px_6px_rgba(78,19,29,0.04)]">
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#4E131D]">Koleksi Kosong</span>
            <h2 class="font-serif text-2xl font-medium text-[#141B34] mt-2">Belum ada foto strip tersimpan</h2>
            <p class="text-sm text-[#36454F] max-w-md mx-auto mt-2">
                Mulai sesi pemotretan pertamamu di Bilik Foto dan simpan hasilnya untuk diunduh lewat QR Code.
            </p>
            <a href="{{ route('frames.index') }}"
               class="mt-6 inline-flex items-center justify-center px-8 py-3 rounded-full bg-[#4E131D] hover:bg-[#3A0D15] text-xs font-medium text-[#FFFFFF] shadow-md hover:opacity-90 transition">
                Mulai Foto Sekarang
            </a>
        </div>
    @endif
</div>
@endsection