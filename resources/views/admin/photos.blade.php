@extends('layouts.admin')

@section('title', 'Hasil Foto — SnapBox Admin')

@section('content')
<div class="max-w-5xl">
    <h1 class="text-4xl font-extrabold text-white tracking-tight">Hasil foto pengguna</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-8">
        @forelse($photos as $photo)
            <div class="bg-[#13161C] border border-[#222631] rounded-2xl p-5 flex flex-col items-center justify-between">
                <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->frame->name }}"
                     class="h-44 w-auto object-contain rounded-lg">

                <div class="text-center mt-3 w-full">
                    <div class="text-xs font-bold text-white">{{ $photo->user->name }}</div>
                    <div class="text-[11px] text-gray-400">{{ $photo->frame->name }} &middot; {{ $photo->created_at->translatedFormat('d M Y') }}</div>

                    <form method="POST" action="{{ route('admin.photos.destroy', $photo->id) }}"
                          onsubmit="return confirm('Yakin ingin menghapus foto milik {{ $photo->user->name }}?')"
                          class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-2 rounded-xl bg-[#0B0D11] border border-[#222631] text-gray-300 text-xs font-semibold hover:border-red-500/50 hover:text-red-400 transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-[#13161C] border border-[#222631] rounded-2xl p-10 text-center text-xs text-gray-500">
                Belum ada foto yang dibuat pengguna.
            </div>
        @endforelse
    </div>
</div>
@endsection