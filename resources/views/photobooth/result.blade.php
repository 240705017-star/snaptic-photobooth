@extends('layouts.snapbox')

@section('title', 'Hasil Foto — Snaptic Maison Atelier')

@section('content')
@php
    $stripUrl = asset('storage/' . $photostrip->image_path);
@endphp

<div class="max-w-6xl mx-auto px-6 pt-10 pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- KOLOM KIRI: Showcase Dinamis (Strip Utama -> GIF Animasi -> Foto 1 per 1) -->
        <div class="lg:col-span-6 luxury-card rounded-3xl p-6 flex flex-col items-center">
            <div class="w-full flex items-center justify-between mb-4">
                <span id="showcase-mode-badge"
                      class="font-mono text-[10px] uppercase tracking-[0.22em] px-3.5 py-1 rounded-full bg-[#E5C185] text-[#190208] font-bold shadow">
                    Mode: Strip Utama
                </span>
                <span id="showcase-sub-info" class="font-mono text-[11px] text-[#CBB8AE]">
                    Otomatis berganti
                </span>
            </div>

            <!-- Viewport Showcase -->
            <div class="relative w-full min-h-[460px] rounded-2xl bg-[#0B0103]/80 border border-[#E5C185]/25 p-4 flex items-center justify-center overflow-hidden shadow-[0_24px_50px_rgba(0,0,0,0.95)]">
                <!-- 1. Tampilan Strip Lengkap -->
                <img id="view-strip"
                     src="{{ $stripUrl }}"
                     alt="Hasil Photostrip Snaptic"
                     class="max-h-[480px] w-auto rounded-xl shadow-[0_20px_45px_rgba(0,0,0,0.95)] transition-all duration-300">

                <!-- 2. Tampilan GIF Animasi -->
                <canvas id="view-gif-canvas"
                        width="640"
                        height="480"
                        class="hidden max-w-full max-h-[440px] rounded-xl border border-[#E5C185]/40 shadow-[0_20px_45px_rgba(0,0,0,0.95)]">
                </canvas>

                <!-- 3. Tampilan Foto 1 per 1 -->
                <div id="view-single-box" class="hidden relative w-full flex flex-col items-center">
                    <img id="view-single-img"
                         src="{{ $individualPhotos[0] ?? $stripUrl }}"
                         alt="Foto Individual"
                         class="max-w-full max-h-[430px] rounded-xl border border-[#E5C185]/40 shadow-[0_20px_45px_rgba(0,0,0,0.95)]">
                    <span id="view-single-counter"
                          class="mt-3 font-mono text-xs px-3.5 py-1 rounded-full bg-[#160207] border border-[#E5C185]/40 text-[#E5C185]">
                        Foto 1 dari {{ count($individualPhotos) ?: $photostrip->frame->slot_count }}
                    </span>
                </div>
            </div>

            <!-- Tombol Kontrol Mode Tampilan -->
            <div class="flex flex-wrap items-center justify-center gap-2 mt-5">
                <button type="button" onclick="switchShowcaseMode('auto', true)" id="tab-auto"
                        class="showcase-tab px-4 py-1.5 rounded-full text-xs font-bold bg-[#F5F0E1] text-[#190208] shadow transition cursor-pointer">
                    Otomatis
                </button>
                <button type="button" onclick="switchShowcaseMode('strip', false)" id="tab-strip"
                        class="showcase-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/30 text-[#CBB8AE] hover:border-[#E5C185] transition cursor-pointer">
                    Strip
                </button>
                @if(count($individualPhotos) > 0)
                    <button type="button" onclick="switchShowcaseMode('gif', false)" id="tab-gif"
                            class="showcase-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/30 text-[#CBB8AE] hover:border-[#E5C185] transition cursor-pointer">
                        Animasi GIF
                    </button>
                    <button type="button" onclick="switchShowcaseMode('single', false)" id="tab-single"
                            class="showcase-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/30 text-[#CBB8AE] hover:border-[#E5C185] transition cursor-pointer">
                        1 per 1 ({{ count($individualPhotos) }})
                    </button>
                @endif
            </div>
        </div>

        <!-- KOLOM KANAN: QR Code Scan & Download di HP -->
        <div class="lg:col-span-6 luxury-card rounded-3xl p-8 flex flex-col justify-between">
            <div>
                <span class="inline-block font-mono text-[11px] font-bold uppercase tracking-wider px-3.5 py-1 rounded-full bg-[#D9F95F] text-[#190208]">
                    Berhasil
                </span>
                <h1 class="font-serif text-4xl font-bold text-[#F5F0E1] tracking-tight mt-3">
                    Foto kamu sudah jadi!
                </h1>
                <p class="text-[16px] text-[#CBB8AE] mt-1">
                    Scan QR Code di bawah menggunakan kamera HP untuk membuka halaman unduhan (JPG, PNG, GIF & Foto 1 per 1).
                </p>

                <!-- Box QR Code -->
                <div class="mt-6 p-6 rounded-2xl bg-[#0B0103]/85 border border-[#E5C185]/30 flex flex-col sm:flex-row items-center gap-6">
                    <div class="bg-white p-4 rounded-2xl shadow-[0_12px_30px_rgba(0,0,0,0.9)] shrink-0">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=260x260&margin=6&ecc=M&data={{ urlencode($mobileDownloadUrl) }}"
                             alt="QR Code Unduh Foto Snaptic"
                             class="w-48 h-48 object-contain">
                    </div>

                    <div class="space-y-3 text-center sm:text-left">
                        <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#E5C185]">Instant Mobile Transfer</span>
                        <h2 class="font-sans text-[24px] font-bold text-[#F5F0E1]">Scan untuk Simpan ke HP</h2>
                        <p class="text-xs text-[#CBB8AE] leading-relaxed">
                            Pastikan HP terhubung ke Wi-Fi yang sama. Setelah di-scan, kamu bisa langsung pilih download <strong>Strip JPG/PNG</strong>, <strong>Animasi GIF</strong>, atau <strong>tiap foto satuan</strong> di HP.
                        </p>
                        <div class="pt-1 flex flex-wrap justify-center sm:justify-start gap-2 text-[11px] font-mono text-[#E5C185]">
                            <span>{{ $photostrip->frame->name }}</span>
                            <span>•</span>
                            <span>{{ $photostrip->frame->slot_count }} Foto</span>
                        </div>
                        <p class="font-mono text-[10px] text-[#CBB8AE]/75 break-all">
                            {{ $mobileDownloadUrl }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Navigasi Bawah Tanpa Tombol Download -->
            <div class="mt-7 pt-6 border-t border-[#E5C185]/20 flex items-center justify-between">
                <div class="flex items-center gap-4 text-xs font-semibold text-[#CBB8AE]">
                    <a href="{{ route('photobooth.booth', ['frame_id' => $photostrip->frame_id]) }}" class="underline hover:text-[#F5F0E1]">
                        Foto lagi
                    </a>
                    <span>•</span>
                    <a href="{{ url('/gallery') }}" class="underline hover:text-[#F5F0E1]">
                        Buka galeri
                    </a>
                </div>
                <a href="{{ $mobileDownloadUrl }}" target="_blank" class="font-mono text-[11px] text-[#E5C185] underline hover:text-[#F5F0E1]">
                    Pratinjau halaman HP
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
            btn.className = 'showcase-tab px-4 py-1.5 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/30 text-[#CBB8AE] hover:border-[#E5C185] transition cursor-pointer';
        });
        const activeBtn = document.getElementById(tabId);
        if (activeBtn) {
            activeBtn.className = 'showcase-tab px-4 py-1.5 rounded-full text-xs font-bold bg-[#F5F0E1] text-[#190208] shadow transition cursor-pointer';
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