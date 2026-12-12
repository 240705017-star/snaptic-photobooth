@extends('layouts.snapbox')

@section('title', 'Galeri Saya — Snaptic Maison Atelier')

@section('content')
<div class="max-w-6xl mx-auto px-6 pt-12 pb-20">
    <!-- Header & Kontrol Filter -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#E5C185]">Arsip Studio Pribadi</span>
            <h1 class="font-serif text-4xl font-bold text-[#FCF6EC] tracking-tight mt-1">Galeri Saya</h1>
            <p class="text-sm text-[#CBB8AE] mt-1.5">{{ $photostrips->total() }} foto tersimpan dalam koleksi pribadimu.</p>
        </div>

        <!-- Pencarian & Filter Pills -->
        <form method="GET" action="{{ route('gallery.index') }}" class="flex flex-wrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama frame..."
                class="px-4 py-1.5 rounded-full text-xs bg-[#160207] border border-[#E5C185]/30 text-[#FCF6EC] placeholder-[#CBB8AE]/60 focus:outline-none focus:border-[#E5C185] transition w-44 sm:w-52"
            >

            <a href="{{ route('gallery.index', ['sort' => 'latest', 'search' => request('search')]) }}"
               class="{{ $sort === 'latest'
                   ? 'px-4 py-1.5 rounded-full text-xs font-bold bg-[#FCF6EC] text-[#190208] shadow transition'
                   : 'px-4 py-1.5 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/30 text-[#CBB8AE] hover:border-[#E5C185] hover:text-[#FCF6EC] transition' }}">
                Terbaru
            </a>

            <a href="{{ route('gallery.index', ['sort' => 'oldest', 'search' => request('search')]) }}"
               class="{{ $sort === 'oldest'
                   ? 'px-4 py-1.5 rounded-full text-xs font-bold bg-[#FCF6EC] text-[#190208] shadow transition'
                   : 'px-4 py-1.5 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/30 text-[#CBB8AE] hover:border-[#E5C185] hover:text-[#FCF6EC] transition' }}">
                Terlama
            </a>
        </form>
    </div>

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="mt-8 px-5 py-3.5 rounded-2xl bg-[#160207]/90 border border-[#E5C185]/40 text-xs text-[#FCF6EC] flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Grid Kartu Galeri -->
    @if($photostrips->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7 mt-10">
            @foreach($photostrips as $strip)
                <div class="luxury-card rounded-3xl p-6 flex flex-col items-center justify-between transition duration-300 hover:-translate-y-1 hover:border-[#E5C185]/60">

                    <!-- Area Preview Hasil Photostrip -->
                    <a href="{{ route('photobooth.result', $strip) }}"
                       class="group relative w-full py-6 px-4 rounded-2xl bg-[#0B0103]/70 border border-[#E5C185]/15 flex items-center justify-center min-h-[290px] overflow-hidden">
                        <img src="{{ asset('storage/' . $strip->image_path) }}"
                             alt="{{ $strip->frame->name ?? 'Snaptic Photostrip' }}"
                             class="max-h-64 w-auto object-contain rounded-lg shadow-[0_20px_45px_rgba(0,0,0,0.95)] border border-[#E5C185]/30 transition duration-500 group-hover:scale-105">

                        <div class="absolute inset-0 bg-[#0B0103]/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                            <span class="px-5 py-2 rounded-full text-xs font-bold bg-[#FCF6EC] text-[#190208] shadow">
                                Lihat Hasil & QR
                            </span>
                        </div>
                    </a>

                    <!-- Info & Aksi -->
                    <div class="w-full text-center mt-6">
                        <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#CBB8AE]">
                            {{ $strip->created_at->translatedFormat('d M Y • H:i') }}
                        </span>
                        <h2 class="font-serif text-xl font-bold text-[#FCF6EC] mt-1 truncate">
                            {{ $strip->frame->name ?? 'Snaptic Edition' }}
                        </h2>

                        <div class="mt-5 flex items-center gap-2.5">
                            <a href="{{ route('photobooth.result', $strip) }}"
                               class="flex-1 inline-flex items-center justify-center py-3 rounded-full bg-[#190208] border border-[#E5C185]/40 text-xs font-bold text-[#FCF6EC] hover:bg-gradient-to-r hover:from-[#FCF6EC] hover:to-[#EAD5B5] hover:text-[#190208] hover:border-transparent shadow-md transition">
                                Buka & Unduh
                            </a>

                            <form method="POST" action="{{ route('gallery.destroy', $strip) }}"
                                  onsubmit="return confirm('Hapus foto ini dari galeri?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        title="Hapus Foto"
                                        class="px-4 py-3 rounded-full bg-[#160207] border border-red-400/30 text-xs font-semibold text-red-300 hover:bg-red-500/20 hover:border-red-400/60 transition cursor-pointer">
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
        <div class="mt-10 text-center py-20 px-6 luxury-card rounded-3xl">
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#E5C185]">Koleksi Kosong</span>
            <h2 class="font-serif text-2xl font-bold text-[#FCF6EC] mt-2">Belum ada foto strip tersimpan</h2>
            <p class="text-sm text-[#CBB8AE] max-w-md mx-auto mt-2">
                Mulai sesi pemotretan pertamamu di Bilik Foto dan simpan hasilnya untuk diunduh lewat QR Code.
            </p>
            <a href="{{ route('frames.index') }}"
               class="mt-6 inline-flex items-center justify-center px-8 py-3 rounded-full bg-gradient-to-r from-[#FCF6EC] to-[#EAD5B5] text-xs font-bold text-[#190208] shadow-md hover:opacity-90 transition">
                Mulai Foto Sekarang
            </a>
        </div>
    @endif
</div>
@endsection