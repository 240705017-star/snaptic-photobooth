@extends('layouts.admin')

@section('title', 'Hasil Foto — Snaptic Studio')

@section('content')
<div>
    <!-- Header Editorial -->
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F5EFEA] border border-[#E8DFD5] mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">
                    Arsip Studio &bull; Hasil Sesi
                </span>
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-[#141B34] tracking-tight leading-none">
                Hasil <span class="italic font-normal text-[#4E131D]">Foto.</span>
            </h1>
            <p class="text-sm text-[#36454F] mt-2.5 max-w-xl leading-relaxed">
                Seluruh hasil photostrip yang telah dicetak dan disimpan oleh pengguna di bilik foto.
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

    <!-- Toolbar Pencarian -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-8">
        <div class="relative w-full sm:w-72">
            <input type="text"
                   id="photoSearchInput"
                   oninput="filterAdminPhotos()"
                   placeholder="Cari nama pengguna atau frame..."
                   class="w-full pl-4 pr-9 py-2 rounded-full bg-white border border-[#E8DFD5] text-xs text-[#141B34] placeholder-[#36454F]/60 focus:outline-none focus:border-[#4E131D] transition">
            <svg class="w-3.5 h-3.5 text-[#36454F] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
            </svg>
        </div>

        <div class="font-mono text-xs text-[#36454F]">
            Total <span id="visiblePhotoCount" class="font-bold text-[#141B34]">{{ method_exists($photos, 'total') ? $photos->total() : $photos->count() }}</span> hasil foto tersimpan
        </div>
    </div>

    <!-- Grid Kartu Hasil Foto -->
    <div id="adminPhotosGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-5">
        @forelse($photos as $photo)
            @php
                $ownerName = $photo->user->name ?? 'Pengguna Tamu';
                $frameName = $photo->frame->name ?? 'Snaptic Edition';
                $frameSlug = \Illuminate\Support\Str::slug($frameName);
                $permanentFrameAsset = asset('images/frames/' . $frameSlug . '.png');
                $fallbackAsset = ($photo->frame && $photo->frame->frame_image_path)
                    ? asset('storage/' . $photo->frame->frame_image_path)
                    : $permanentFrameAsset;
            @endphp
            <div class="admin-photo-card bg-white border border-[#E8DFD5] rounded-[24px] p-5 shadow-xs flex flex-col items-center justify-between"
                 data-search="{{ strtolower($ownerName . ' ' . $frameName) }}">

                <!-- Kotak Pratinjau Gambar dengan Anti-Broken Fallback -->
                <div class="relative w-full py-5 px-3 rounded-2xl bg-[#F7F3EC] border border-[#E8DFD5] flex flex-col items-center justify-center min-h-[225px]">
                    <img src="{{ asset('storage/' . $photo->image_path) }}"
                         alt="{{ $frameName }}"
                         class="h-44 w-auto object-contain rounded-lg shadow-[0_10px_24px_rgba(20,27,52,0.12)] border border-[#E8DFD5]"
                         onerror="if (!this.dataset.triedPermanent) { this.dataset.triedPermanent = '1'; this.src = '{{ $permanentFrameAsset }}'; this.nextElementSibling.classList.remove('hidden'); } else if (!this.dataset.triedStorageFrame) { this.dataset.triedStorageFrame = '1'; this.src = '{{ $fallbackAsset }}'; } else { this.style.display = 'none'; this.nextElementSibling.classList.add('hidden'); this.nextElementSibling.nextElementSibling.classList.remove('hidden'); }">

                    <!-- Badge penanda jika yang tampil adalah pratinjau bingkai permanen -->
                    <span class="hidden mt-2.5 px-2.5 py-0.5 rounded-full bg-white border border-[#E8DFD5] font-mono text-[9px] uppercase tracking-[0.16em] text-[#4E131D] font-semibold">
                        Pratinjau Bingkai
                    </span>

                    <!-- Cadangan terakhir jika seluruh file gambar tidak tersedia -->
                    <div class="hidden flex flex-col items-center justify-center text-center px-3 py-6">
                        <span class="w-10 h-10 rounded-full bg-white border border-[#E8DFD5] flex items-center justify-center text-[#4E131D] mb-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                <rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 15l-5-5L5 20"/>
                            </svg>
                        </span>
                        <span class="font-serif text-sm font-bold text-[#141B34]">{{ $frameName }}</span>
                        <span class="font-mono text-[9px] uppercase tracking-[0.18em] text-[#36454F] mt-1">Arsip Sesi</span>
                    </div>
                </div>

                <!-- Identitas Pemilik & Tombol Hapus -->
                <div class="text-center mt-4 w-full">
                    <div class="font-serif text-base font-bold text-[#141B34] truncate">{{ $ownerName }}</div>
                    <div class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#36454F] mt-1 truncate">
                        {{ $frameName }} &bull; {{ $photo->created_at->translatedFormat('d M Y') }}
                    </div>

                    <form method="POST" action="{{ route('admin.photos.destroy', $photo->id) }}"
                          onsubmit="return openDeletePhotoModal(event, this, {{ \Illuminate\Support\Js::from($ownerName) }}, {{ \Illuminate\Support\Js::from($frameName) }})"
                          class="mt-4 pt-3 border-t border-[#F0E9DF]">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-2.5 rounded-full bg-[#F7F3EC] border border-[#E8DFD5] text-xs font-semibold text-[#36454F] hover:bg-[#4E131D] hover:border-[#4E131D] hover:text-white transition cursor-pointer">
                            Hapus Foto
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-[#E8DFD5] rounded-[28px] p-14 text-center shadow-xs">
                <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#4E131D] font-bold">Arsip Kosong</span>
                <h2 class="font-serif text-2xl font-bold text-[#141B34] mt-1.5">Belum ada hasil foto pengguna</h2>
                <p class="text-sm text-[#36454F] mt-1">Foto yang diambil pengguna di bilik foto akan otomatis muncul di sini.</p>
            </div>
        @endforelse
    </div>

    @if(method_exists($photos, 'links'))
        <div class="mt-8">
            {{ $photos->links() }}
        </div>
    @endif

    <!-- Modal Konfirmasi Hapus Hasil Foto -->
    <div id="deletePhotoModal"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#141B34]/45 backdrop-blur-xs"
         onclick="if (event.target === this) closeDeletePhotoModal();">
        <div class="w-full max-w-md bg-white border border-[#E8DFD5] rounded-[28px] p-7 shadow-[0_24px_60px_rgba(20,27,52,0.18)]">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F5EFEA] border border-[#E8DFD5] mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D] font-bold">
                    Konfirmasi Penghapusan
                </span>
            </div>

            <h3 class="font-serif text-2xl font-bold text-[#141B34] leading-snug">
                Hapus Foto Milik <span id="deletePhotoOwner" class="italic font-normal text-[#4E131D]">Pengguna</span>?
            </h3>

            <p class="text-sm text-[#36454F] mt-2 leading-relaxed">
                Apakah Anda yakin ingin menghapus hasil foto (<span id="deletePhotoFrame" class="font-semibold text-[#141B34]">Frame</span>) ini secara permanen? Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="flex items-center justify-end gap-2.5 mt-6 pt-4 border-t border-[#E8DFD5]">
                <button type="button"
                        onclick="closeDeletePhotoModal()"
                        class="px-5 py-2.5 rounded-full bg-white border border-[#E8DFD5] text-xs font-semibold text-[#141B34] hover:border-[#4E131D] hover:text-[#4E131D] transition cursor-pointer">
                    Batal
                </button>
                <button type="button"
                        id="confirmDeletePhotoBtn"
                        class="px-6 py-2.5 rounded-full bg-[#4E131D] text-white text-xs font-semibold hover:bg-[#3A0D15] shadow-xs transition cursor-pointer">
                    Ya, Hapus Permanen
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let pendingDeletePhotoForm = null;

    function filterAdminPhotos() {
        const query = (document.getElementById('photoSearchInput')?.value || '').toLowerCase().trim();
        let visible = 0;

        document.querySelectorAll('#adminPhotosGrid .admin-photo-card').forEach(card => {
            const show = !query || (card.dataset.search || '').includes(query);
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const counterEl = document.getElementById('visiblePhotoCount');
        if (counterEl) counterEl.textContent = visible;
    }

    function openDeletePhotoModal(event, formEl, ownerName, frameName) {
        event.preventDefault();
        pendingDeletePhotoForm = formEl;
        document.getElementById('deletePhotoOwner').textContent = ownerName;
        document.getElementById('deletePhotoFrame').textContent = frameName;
        const modal = document.getElementById('deletePhotoModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        return false;
    }

    function closeDeletePhotoModal() {
        pendingDeletePhotoForm = null;
        const modal = document.getElementById('deletePhotoModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('confirmDeletePhotoBtn')?.addEventListener('click', function () {
        if (pendingDeletePhotoForm) {
            const formToSubmit = pendingDeletePhotoForm;
            closeDeletePhotoModal();
            formToSubmit.submit();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDeletePhotoModal();
    });
</script>
@endsection