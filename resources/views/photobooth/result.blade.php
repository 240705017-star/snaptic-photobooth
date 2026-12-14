@extends('layouts.snapbox')

@section('title', 'Hasil Foto — Snaptic Studio')

@section('content')
@php
    $stripUrl = asset('storage/' . $photostrip->image_path);
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- KOLOM KIRI: Showcase Dinamis dengan Panggung Gradasi Burgundy-Peach -->
        <div class="lg:col-span-6 rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_12px_32px_-6px_rgba(20,27,52,0.09),0_2px_8px_rgba(78,19,29,0.04)] p-6 flex flex-col items-center">
            <div class="w-full flex items-center justify-between mb-4">
                <span id="showcase-mode-badge"
                      class="font-mono text-[10px] uppercase tracking-[0.22em] px-3.5 py-1.5 rounded-full bg-[#4E131D] text-[#FFFFFF] font-medium shadow-sm">
                    Mode: Strip Utama
                </span>
                <span id="showcase-sub-info" class="font-mono text-[11px] text-[#36454F]">
                    Otomatis berganti
                </span>
            </div>

            <!-- Viewport Showcase Gradasi -->
            <div class="relative w-full min-h-[460px] rounded-2xl bg-gradient-to-br from-[#59171B] via-[#9A5349] to-[#FED7B8] border border-[#59171B]/20 p-5 flex items-center justify-center overflow-hidden shadow-inner">
                <!-- 1. Tampilan Strip Lengkap -->
                <img id="view-strip"
                     src="{{ $stripUrl }}"
                     alt="Hasil Photostrip Snaptic"
                     class="max-h-[460px] w-auto rounded-xl shadow-[0_22px_48px_rgba(25,2,8,0.45)] ring-1 ring-white/25 transition-all duration-300">

                <!-- 2. Tampilan GIF Animasi -->
                <canvas id="view-gif-canvas"
                        width="640"
                        height="480"
                        class="hidden max-w-full max-h-[430px] rounded-xl ring-1 ring-white/30 shadow-[0_22px_48px_rgba(25,2,8,0.45)]">
                </canvas>

                <!-- 3. Tampilan Foto 1 per 1 -->
                <div id="view-single-box" class="hidden relative w-full flex flex-col items-center">
                    <img id="view-single-img"
                         src="{{ $individualPhotos[0] ?? $stripUrl }}"
                         alt="Foto Individual"
                         class="max-w-full max-h-[410px] rounded-xl ring-1 ring-white/30 shadow-[0_22px_48px_rgba(25,2,8,0.45)]">
                    <span id="view-single-counter"
                          class="mt-3.5 font-mono text-[11px] font-medium px-4 py-1 rounded-full bg-[#FFFFFF]/95 border border-[#E7E2DA] text-[#141B34] shadow-sm">
                        Foto 1 dari {{ count($individualPhotos) ?: $photostrip->frame->slot_count }}
                    </span>
                </div>
            </div>

            <!-- Tombol Kontrol Mode Tampilan -->
            <div class="flex flex-wrap items-center justify-center gap-2 mt-5">
                <button type="button" onclick="switchShowcaseMode('auto', true)" id="tab-auto"
                        class="showcase-tab px-4 py-1.5 rounded-full text-xs font-medium bg-[#4E131D] text-[#FFFFFF] shadow-[0_4px_12px_rgba(78,19,29,0.22)] transition cursor-pointer">
                    Otomatis
                </button>
                <button type="button" onclick="switchShowcaseMode('strip', false)" id="tab-strip"
                        class="showcase-tab px-4 py-1.5 rounded-full text-xs font-medium bg-[#F7F3EC] border border-[#E7E2DA] text-[#36454F] hover:border-[#4E131D]/40 hover:text-[#141B34] transition cursor-pointer">
                    Strip
                </button>
                @if(count($individualPhotos) > 0)
                    <button type="button" onclick="switchShowcaseMode('gif', false)" id="tab-gif"
                            class="showcase-tab px-4 py-1.5 rounded-full text-xs font-medium bg-[#F7F3EC] border border-[#E7E2DA] text-[#36454F] hover:border-[#4E131D]/40 hover:text-[#141B34] transition cursor-pointer">
                        Animasi GIF
                    </button>
                    <button type="button" onclick="switchShowcaseMode('single', false)" id="tab-single"
                            class="showcase-tab px-4 py-1.5 rounded-full text-xs font-medium bg-[#F7F3EC] border border-[#E7E2DA] text-[#36454F] hover:border-[#4E131D]/40 hover:text-[#141B34] transition cursor-pointer">
                        1 per 1 ({{ count($individualPhotos) }})
                    </button>
                @endif
            </div>
        </div>

        <!-- KOLOM KANAN: QR Code Scan & Download di HP -->
        <div class="lg:col-span-6 rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_12px_32px_-6px_rgba(20,27,52,0.09),0_2px_8px_rgba(78,19,29,0.04)] p-7 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#F7F3EC] border border-[#E7E2DA]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                    <span class="font-mono text-[10px] font-medium uppercase tracking-[0.22em] text-[#4E131D]">Sesi Selesai &bull; Siap Unduh</span>
                </div>

                <h1 class="font-serif text-3xl sm:text-4xl font-medium text-[#141B34] tracking-tight mt-3.5">
                    Foto kamu <span class="italic font-normal text-[#4E131D]">sudah jadi.</span>
                </h1>
                <p class="text-sm text-[#36454F] mt-2 leading-relaxed">
                    Scan QR Code di bawah menggunakan kamera HP untuk membuka halaman unduhan (JPG, PNG, GIF & Foto 1 per 1).
                </p>

                <!-- Box QR Code -->
                <div class="mt-6 p-6 rounded-2xl bg-[#F7F3EC] border border-[#E7E2DA] flex flex-col sm:flex-row items-center gap-6">
                    <div class="bg-[#FFFFFF] p-4 rounded-2xl border border-[#E7E2DA] shadow-[0_10px_24px_rgba(20,27,52,0.08)] shrink-0">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=260x260&margin=6&ecc=M&data={{ urlencode($mobileDownloadUrl) }}"
                             alt="QR Code Unduh Foto Snaptic"
                             class="w-44 h-44 object-contain">
                    </div>

                    <div class="space-y-2.5 text-center sm:text-left">
                        <span class="font-mono text-[10px] font-medium uppercase tracking-[0.22em] text-[#4E131D]">Instant Mobile Transfer</span>
                        <h2 class="font-serif text-xl font-medium text-[#141B34]">Scan untuk Simpan ke HP</h2>
                        <p class="text-xs text-[#36454F] leading-relaxed">
                            Pastikan HP terhubung ke internet atau Wi-Fi yang aktif. Setelah di-scan, kamu bisa langsung pilih download <strong class="text-[#141B34] font-medium">Strip JPG/PNG</strong>, <strong class="text-[#141B34] font-medium">Animasi GIF</strong>, atau <strong class="text-[#141B34] font-medium">tiap foto satuan</strong> di HP.
                        </p>
                        <div class="pt-1 flex flex-wrap justify-center sm:justify-start gap-2 text-[11px] font-mono text-[#4E131D] font-medium">
                            <span>{{ $photostrip->frame->name }}</span>
                            <span>&bull;</span>
                            <span>{{ $photostrip->frame->slot_count }} Foto</span>
                        </div>
                        <p class="font-mono text-[10px] text-[#36454F]/75 break-all">
                            {{ $mobileDownloadUrl }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Navigasi Bawah -->
            <div class="mt-7 pt-5 border-t border-[#E7E2DA] flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-4 text-xs font-medium text-[#36454F]">
                    <a href="{{ route('photobooth.booth', ['frame_id' => $photostrip->frame_id]) }}" class="hover:text-[#4E131D] underline underline-offset-4 transition">
                        Foto lagi
                    </a>
                    <span class="text-[#E7E2DA]">&bull;</span>
                    <a href="{{ url('/gallery') }}" class="hover:text-[#4E131D] underline underline-offset-4 transition">
                        Buka galeri
                    </a>
                </div>
                <a href="{{ $mobileDownloadUrl }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#4E131D] hover:bg-[#3A0D15] text-xs font-medium text-[#FFFFFF] shadow-[0_4px_12px_rgba(78,19,29,0.2)] transition">
                    <span>Pratinjau Halaman HP</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const stripUrl = @json($stripUrl);
    const individualPhotos = @json($individualPhotos);

    const viewStrip = document.getElementById('view-strip');
    const viewGifCanvas = document.getElementById('view-gif-canvas');
    const viewSingleBox = document.getElementById('view-single-box');
    const viewSingleImg = document.getElementById('view-single-img');
    const viewSingleCounter = document.getElementById('view-single-counter');
    const modeBadge = document.getElementById('showcase-mode-badge');
    const subInfo = document.getElementById('showcase-sub-info');

    let loadedSnaps = [];
    let autoCycleEnabled = true;
    let gifFrameIndex = 0;
    let singleFrameIndex = 0;
    let masterCycleInterval = null;

    async function preloadPhotos() {
        if (!individualPhotos.length) return;
        loadedSnaps = await Promise.all(individualPhotos.map(src => new Promise(resolve => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => resolve(img);
            img.onerror = () => resolve(null);
            img.src = src;
        })));
        loadedSnaps = loadedSnaps.filter(Boolean);
    }

    function setActiveTab(tabId) {
        document.querySelectorAll('.showcase-tab').forEach(btn => {
            btn.className = 'showcase-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-[#F7F3EC] border border-[#E7E2DA] text-[#36454F] hover:border-[#4E131D]/40 hover:text-[#141B34] transition cursor-pointer';
        });
        const activeBtn = document.getElementById(tabId);
        if (activeBtn) {
            activeBtn.className = 'showcase-tab px-4 py-1.5 rounded-full text-xs font-medium bg-[#4E131D] text-[#FFFFFF] shadow-[0_4px_12px_rgba(78,19,29,0.22)] transition cursor-pointer';
        }
    }

    function renderDisplay(mode) {
        viewStrip.classList.add('hidden');
        viewGifCanvas.classList.add('hidden');
        viewSingleBox.classList.add('hidden');

        if (mode === 'strip') {
            viewStrip.classList.remove('hidden');
            modeBadge.textContent = 'Mode: Strip Utama';
        } else if (mode === 'gif' && loadedSnaps.length > 0) {
            viewGifCanvas.classList.remove('hidden');
            modeBadge.textContent = 'Mode: Animasi GIF';
        } else if (mode === 'single' && loadedSnaps.length > 0) {
            viewSingleBox.classList.remove('hidden');
            modeBadge.textContent = 'Mode: Foto 1 per 1';
        } else {
            viewStrip.classList.remove('hidden');
            modeBadge.textContent = 'Mode: Strip Utama';
        }
    }

    function switchShowcaseMode(mode, isAuto) {
        autoCycleEnabled = isAuto;
        subInfo.textContent = isAuto ? 'Otomatis berganti' : 'Tampilan dikunci';

        if (isAuto) {
            setActiveTab('tab-auto');
            startMasterAutoCycle();
        } else {
            clearInterval(masterCycleInterval);
            setActiveTab(`tab-${mode}`);
            renderDisplay(mode);
        }
    }

    function startSubAnimations() {
        setInterval(() => {
            if (!loadedSnaps.length) return;
            const ctx = viewGifCanvas.getContext('2d');
            const img = loadedSnaps[gifFrameIndex % loadedSnaps.length];
            ctx.clearRect(0, 0, viewGifCanvas.width, viewGifCanvas.height);
            ctx.drawImage(img, 0, 0, viewGifCanvas.width, viewGifCanvas.height);

            ctx.fillStyle = 'rgba(25, 2, 8, 0.72)';
            ctx.fillRect(viewGifCanvas.width - 145, viewGifCanvas.height - 38, 130, 26);
            ctx.fillStyle = '#E5C185';
            ctx.font = 'bold 12px monospace';
            ctx.textAlign = 'center';
            ctx.fillText('S N A P T I C', viewGifCanvas.width - 80, viewGifCanvas.height - 21);

            gifFrameIndex++;
        }, 350);

        setInterval(() => {
            if (!loadedSnaps.length) return;
            const idx = singleFrameIndex % loadedSnaps.length;
            viewSingleImg.src = individualPhotos[idx];
            viewSingleCounter.textContent = `Foto ${idx + 1} dari ${loadedSnaps.length}`;
            singleFrameIndex++;
        }, 1400);
    }

    function startMasterAutoCycle() {
        clearInterval(masterCycleInterval);
        if (!loadedSnaps.length) {
            renderDisplay('strip');
            return;
        }

        const sequence = ['strip', 'gif', 'single'];
        let seqIdx = 0;
        renderDisplay(sequence[seqIdx]);

        masterCycleInterval = setInterval(() => {
            if (!autoCycleEnabled) return;
            seqIdx = (seqIdx + 1) % sequence.length;
            renderDisplay(sequence[seqIdx]);
        }, 4500);
    }

    (async function initResultShowcase() {
        await preloadPhotos();
        startSubAnimations();
        startMasterAutoCycle();
    })();
</script>
@endpush