@extends('layouts.snapbox')

@section('title', 'Bilik Foto — Snaptic Maison Atelier')

@section('content')
<div class="max-w-6xl mx-auto px-6 pt-10 pb-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#E5C185]">Live Studio Session</span>
            <h1 class="font-serif text-4xl font-bold text-[#FCF6EC] tracking-tight mt-1">Bilik Pemotretan</h1>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-6 items-start">
        <!-- KOLOM KIRI: Area Kamera / Upload & Kontrol -->
        <div class="lg:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-mode-webcam" onclick="setMode('webcam')"
                            class="px-5 py-2 rounded-full text-xs font-bold bg-gradient-to-r from-[#FCF6EC] to-[#EAD5B5] text-[#190208] shadow-md transition cursor-pointer">
                        Webcam
                    </button>
                    <button type="button" id="btn-mode-upload" onclick="setMode('upload')"
                            class="px-5 py-2 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/25 text-[#CBB8AE] hover:border-[#E5C185]/60 hover:text-[#FCF6EC] transition cursor-pointer">
                        Upload
                    </button>
                </div>

                <!-- Dropdown Ganti Frame -->
                <form method="GET" action="{{ route('photobooth.booth') }}" class="flex items-center">
                    <select name="frame_id" onchange="this.form.submit()"
                            class="px-4 py-2 rounded-full bg-[#160207] border border-[#E5C185]/35 text-xs font-medium text-[#FCF6EC] focus:outline-none focus:border-[#E5C185] shadow-md cursor-pointer">
                        @foreach($frames as $f)
                            <option value="{{ $f->id }}" class="bg-[#160207] text-[#FCF6EC]" {{ $f->id === $selectedFrame->id ? 'selected' : '' }}>
                                Frame: {{ $f->name }} ({{ $f->slot_count }} foto)
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <!-- Box Kamera / Area Upload -->
            <div class="relative w-full aspect-[4/3] bg-[#080002] border border-[#E5C185]/25 rounded-3xl overflow-hidden flex items-center justify-center shadow-[0_28px_60px_rgba(0,0,0,0.95)]">
                <!-- Mode Webcam (Default Mirror Aktif) -->
                <div id="webcam-container" class="w-full h-full relative">
                    <video id="video" autoplay playsinline class="w-full h-full object-cover -scale-x-100 transition-transform duration-200"></video>

                    <!-- Badge Status & Target Foto -->
                    <div class="absolute top-4 left-4 flex items-center gap-2 z-20">
                        <span id="camera-status" class="font-mono text-[11px] text-[#F2E2C9] bg-[#160207]/85 border border-[#E5C185]/30 px-3.5 py-1 rounded-full">
                            Menghubungkan kamera...
                        </span>
                        <span id="target-slot-badge" class="font-mono text-[11px] font-bold text-[#190208] bg-[#E5C185] px-3.5 py-1 rounded-full shadow">
                            Foto #1 / {{ $selectedFrame->slot_count }}
                        </span>
                    </div>

                    <!-- Countdown Overlay -->
                    <div id="countdown-overlay" class="hidden absolute inset-0 flex flex-col items-center justify-center bg-[#0B0103]/35 z-20 pointer-events-none">
                        <span id="countdown-number" class="font-serif italic text-8xl font-bold text-[#FCF6EC] drop-shadow-[0_6px_24px_rgba(0,0,0,0.9)]">5</span>
                        <span id="countdown-label" class="font-mono text-xs uppercase tracking-[0.25em] text-[#E5C185] mt-2 drop-shadow">Bersiap Foto #1...</span>
                    </div>

                    <!-- Flash Overlay -->
                    <div id="flash-overlay" class="hidden absolute inset-0 bg-[#FFF8EB] transition-opacity duration-200 z-30 pointer-events-none"></div>

                    <!-- Panel Keputusan di Bawah Wajah Setelah Setiap 1 Snap -->
                    <div id="snap-decision-bar" class="hidden absolute inset-x-0 bottom-5 px-6 flex flex-col items-center z-30">
                        <div class="bg-[#160207]/90 backdrop-blur-md border border-[#E5C185]/50 rounded-2xl px-5 py-3.5 shadow-[0_18px_40px_rgba(0,0,0,0.95)] flex flex-col sm:flex-row items-center gap-3">
                            <span id="snap-decision-text" class="font-mono text-xs text-[#FCF6EC] mr-1">
                                Foto #1 tersimpan!
                            </span>
                            <div class="flex items-center gap-3">
                                <button type="button" onclick="retakeLastSnap()"
                                        class="px-5 py-2.5 rounded-full bg-[#24030B] border border-[#E5C185]/60 text-xs font-bold text-[#FCF6EC] hover:bg-[#3A0613] transition cursor-pointer">
                                    Ulangi
                                </button>
                                <button type="button" id="btn-continue-snap" onclick="continueNextSnap()"
                                        class="px-6 py-2.5 rounded-full bg-gradient-to-r from-[#FCF6EC] via-[#EAD5B5] to-[#D6B682] text-[#190208] text-xs font-bold shadow-lg hover:-translate-y-0.5 active:scale-95 transition cursor-pointer">
                                    Lanjutkan (5s)
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mode Upload Galeri -->
                <div id="upload-container" class="hidden w-full h-full flex flex-col items-center justify-center p-8 text-center bg-gradient-to-br from-[#24030B] to-[#0D0104]">
                    <p class="font-serif text-lg text-[#FCF6EC] font-semibold">Pilih foto dari perangkatmu untuk mengisi slot</p>
                    <p class="text-xs text-[#CBB8AE] mt-1.5">Bisa pilih 1 foto atau langsung beberapa foto sekaligus</p>
                    <label class="mt-6 px-7 py-3 rounded-full bg-gradient-to-r from-[#FCF6EC] via-[#EAD5B5] to-[#D6B682] text-[#190208] text-xs font-bold cursor-pointer shadow-lg hover:-translate-y-0.5 active:scale-95 transition">
                        Pilih File Foto
                        <input type="file" id="file-input" accept="image/*" multiple class="hidden">
                    </label>
                </div>
            </div>

            <!-- Kontrol Bawah Kamera -->
            <div id="webcam-controls" class="flex flex-wrap items-center justify-center gap-4 mt-6">
                <span class="px-5 py-3 rounded-full bg-[#160207] border border-[#E5C185]/30 text-xs font-semibold text-[#EADBD0]">
                    Timer Otomatis: 5 Detik
                </span>

                <button type="button" id="btn-start-session" onclick="triggerNextCapture()" title="Mulai Sesi Foto"
                        class="px-7 py-3.5 rounded-full bg-gradient-to-r from-[#FFF6E8] via-[#E5C185] to-[#D6B682] text-[#190208] text-xs font-bold shadow-[0_12px_30px_rgba(0,0,0,0.9)] hover:scale-105 active:scale-95 transition cursor-pointer">
                    Mulai Sesi Foto (5s)
                </button>

                <button type="button" id="btn-mirror" onclick="toggleMirror()"
                        class="px-5 py-3 rounded-full bg-[#160207] border border-[#E5C185]/60 text-xs font-semibold text-[#E5C185] hover:border-[#E5C185] transition cursor-pointer">
                    Mirror: Aktif
                </button>
            </div>
        </div>

        <!-- KOLOM KANAN: Live Preview Hasil Strip -->
        <div class="lg:col-span-4 luxury-card rounded-3xl p-6 flex flex-col items-center">
            <span class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#E5C185]">Live Preview</span>
            <h2 class="font-serif text-xl font-bold text-[#FCF6EC] mt-0.5 mb-4">Hasil Cetakan</h2>

            @if($selectedFrame->overlay_image)
                <div id="strip-preview-box"
                     class="relative w-64 rounded-xl overflow-hidden border border-[#E5C185]/45 shadow-[0_28px_55px_rgba(0,0,0,0.95)]"
                     style="aspect-ratio: {{ $selectedFrame->canvas_width }} / {{ $selectedFrame->canvas_height }}; background-color: {{ $selectedFrame->bg_color }};">

                    @foreach($selectedFrame->slots as $index => $slot)
                        @php
                            $leftPct   = ($slot->x / $selectedFrame->canvas_width) * 100;
                            $topPct    = ($slot->y / $selectedFrame->canvas_height) * 100;
                            $widthPct  = ($slot->width / $selectedFrame->canvas_width) * 100;
                            $heightPct = ($slot->height / $selectedFrame->canvas_height) * 100;
                        @endphp
                        <div id="slot-box-{{ $index }}"
                             class="absolute overflow-hidden flex items-center justify-center bg-black/20 border border-dashed border-[#E5C185]/70 z-10 transition-all"
                             style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;">
                            <img id="slot-img-{{ $index }}" src="" alt="" class="hidden w-full h-full object-cover">
                            <span id="slot-label-{{ $index }}" class="font-mono text-[10px] font-bold text-white drop-shadow-[0_1px_4px_rgba(0,0,0,0.9)] z-30">
                                {{ $slot->slot_number }}
                            </span>
                        </div>
                    @endforeach

                    <img src="{{ asset('storage/' . $selectedFrame->overlay_image) }}?v={{ time() }}"
                         alt="{{ $selectedFrame->name }}"
                         class="absolute inset-0 w-full h-full object-cover pointer-events-none z-20">
                </div>
            @else
                <div id="strip-preview-box" class="p-3 rounded-xl shadow-[0_28px_55px_rgba(0,0,0,0.95)] transition-all"
                     style="background-color: {{ $selectedFrame->bg_color }};">
                    <div class="{{ $selectedFrame->layout_type === 'Grid 2x2' ? 'grid grid-cols-2 gap-2 w-64' : 'space-y-2 w-44' }}">
                        @foreach($selectedFrame->slots as $index => $slot)
                            <div id="slot-box-{{ $index }}"
                                 class="relative aspect-[4/3] rounded overflow-hidden flex items-center justify-center border border-dashed border-[#E5C185]/70 bg-black/25">
                                <img id="slot-img-{{ $index }}" src="" alt="" class="hidden w-full h-full object-cover">
                                <span id="slot-label-{{ $index }}" class="font-mono text-[11px] font-semibold text-[#E5C185]">
                                    Slot {{ $slot->slot_number }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <div class="text-center text-[9px] font-serif italic font-bold tracking-[0.25em] mt-2.5"
                         style="color: {{ $selectedFrame->text_color }};">
                        SNAPTIC
                    </div>
                </div>
            @endif

            <p id="slot-counter" class="font-mono text-xs text-[#CBB8AE] mt-4">
                0 dari {{ $selectedFrame->slot_count }} foto
            </p>

            <!-- Tombol Simpan Hasil -->
            <div class="w-full mt-4">
                <button type="button" id="btn-save" onclick="savePhotostrip()" disabled
                        class="btn-luxury-primary w-full py-3.5 rounded-full font-bold text-xs disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                    Simpan Hasil
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Canvas untuk Penggabungan Gambar Resolusi Penuh -->
<canvas id="capture-canvas" class="hidden"></canvas>
<canvas id="final-canvas" width="{{ $selectedFrame->canvas_width }}" height="{{ $selectedFrame->canvas_height }}" class="hidden"></canvas>
@endsection

@push('scripts')
<script>
    const frameConfig = @json($selectedFrame);
    const totalSlots = frameConfig.slot_count;
    const TIMER_SECONDS = 5;

    let capturedPhotos = [];
    let isCapturing = false;
    let isMirrored = true;
    let currentMode = 'webcam';

    const video = document.getElementById('video');
    const statusBadge = document.getElementById('camera-status');
    const targetSlotBadge = document.getElementById('target-slot-badge');
    const countdownOverlay = document.getElementById('countdown-overlay');
    const countdownNumber = document.getElementById('countdown-number');
    const countdownLabel = document.getElementById('countdown-label');
    const flashOverlay = document.getElementById('flash-overlay');
    const decisionBar = document.getElementById('snap-decision-bar');
    const decisionText = document.getElementById('snap-decision-text');
    const btnContinueSnap = document.getElementById('btn-continue-snap');
    const btnStartSession = document.getElementById('btn-start-session');

    async function initCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 960 } },
                audio: false
            });
            video.srcObject = stream;
            statusBadge.textContent = 'Kamera aktif';
        } catch (err) {
            statusBadge.textContent = 'Kamera tidak tersedia — gunakan mode Upload';
            console.error(err);
        }
    }
    initCamera();
    updateUIState();

    function toggleMirror() {
        isMirrored = !isMirrored;
        const btnMirror = document.getElementById('btn-mirror');

        if (isMirrored) {
            video.classList.add('-scale-x-100');
            btnMirror.textContent = 'Mirror: Aktif';
            btnMirror.className = 'px-5 py-3 rounded-full bg-[#160207] border border-[#E5C185]/60 text-xs font-semibold text-[#E5C185] hover:border-[#E5C185] transition cursor-pointer';
        } else {
            video.classList.remove('-scale-x-100');
            btnMirror.textContent = 'Mirror: Mati';
            btnMirror.className = 'px-5 py-3 rounded-full bg-[#160207] border border-[#E5C185]/30 text-xs font-semibold text-[#EADBD0] hover:border-[#E5C185] transition cursor-pointer';
        }
    }

    function setMode(mode) {
        currentMode = mode;
        const isCam = mode === 'webcam';
        document.getElementById('webcam-container').classList.toggle('hidden', !isCam);
        document.getElementById('webcam-controls').classList.toggle('hidden', !isCam);
        document.getElementById('upload-container').classList.toggle('hidden', isCam);

        document.getElementById('btn-mode-webcam').className = isCam
            ? 'px-5 py-2 rounded-full text-xs font-bold bg-gradient-to-r from-[#FCF6EC] to-[#EAD5B5] text-[#190208] shadow-md transition cursor-pointer'
            : 'px-5 py-2 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/25 text-[#CBB8AE] hover:border-[#E5C185]/60 hover:text-[#FCF6EC] transition cursor-pointer';

        document.getElementById('btn-mode-upload').className = !isCam
            ? 'px-5 py-2 rounded-full text-xs font-bold bg-gradient-to-r from-[#FCF6EC] to-[#EAD5B5] text-[#190208] shadow-md transition cursor-pointer'
            : 'px-5 py-2 rounded-full text-xs font-semibold bg-[#160207] border border-[#E5C185]/25 text-[#CBB8AE] hover:border-[#E5C185]/60 hover:text-[#FCF6EC] transition cursor-pointer';
    }

    function runCountdown(seconds, nextNumber) {
        return new Promise(resolve => {
            decisionBar.classList.add('hidden');
            countdownOverlay.classList.remove('hidden');
            let left = seconds;
            countdownNumber.textContent = left;
            countdownLabel.textContent = `Bersiap Foto #${nextNumber}...`;

            const interval = setInterval(() => {
                left--;
                if (left > 0) {
                    countdownNumber.textContent = left;
                } else {
                    clearInterval(interval);
                    countdownOverlay.classList.add('hidden');
                    resolve();
                }
            }, 1000);
        });
    }

    function snapFromVideo() {
        const capCanvas = document.getElementById('capture-canvas');
        const rawW = video.videoWidth || 800;
        const rawH = video.videoHeight || 600;
        const scale = Math.min(1, 720 / Math.max(rawW, rawH));
        capCanvas.width = Math.round(rawW * scale);
        capCanvas.height = Math.round(rawH * scale);
        const ctx = capCanvas.getContext('2d');

        ctx.save();
        if (isMirrored) {
            ctx.translate(capCanvas.width, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(video, 0, 0, capCanvas.width, capCanvas.height);
        ctx.restore();

        flashOverlay.classList.remove('hidden');
        setTimeout(() => flashOverlay.classList.add('hidden'), 180);

        addPhotoToSlot(capCanvas.toDataURL('image/jpeg', 0.78));
    }

    async function triggerNextCapture() {
        if (isCapturing || capturedPhotos.length >= totalSlots) return;
        isCapturing = true;
        btnStartSession.classList.add('hidden');

        const nextSlotNum = frameConfig.slots[capturedPhotos.length]?.slot_number ?? (capturedPhotos.length + 1);
        await runCountdown(TIMER_SECONDS, nextSlotNum);
        snapFromVideo();

        isCapturing = false;
        showSnapDecisionBar();
    }

    function showSnapDecisionBar() {
        const latestIndex = capturedPhotos.length - 1;
        if (latestIndex < 0) return;

        const latestSlotNum = frameConfig.slots[latestIndex]?.slot_number ?? (latestIndex + 1);
        const isAllDone = capturedPhotos.length >= totalSlots;

        decisionText.textContent = isAllDone
            ? `Foto #${latestSlotNum} selesai (Lengkap!)`
            : `Foto #${latestSlotNum} dari ${totalSlots} selesai`;

        if (isAllDone) {
            btnContinueSnap.textContent = 'Selesai';
            btnContinueSnap.onclick = () => {
                decisionBar.classList.add('hidden');
            };
        } else {
            btnContinueSnap.textContent = 'Lanjutkan (5s)';
            btnContinueSnap.onclick = () => continueNextSnap();
        }

        decisionBar.classList.remove('hidden');
    }

    async function retakeLastSnap() {
        if (isCapturing || capturedPhotos.length === 0) return;

        const removeIdx = capturedPhotos.length - 1;
        capturedPhotos.pop();
        renderSlot(removeIdx);
        updateUIState();

        await triggerNextCapture();
    }

    async function continueNextSnap() {
        if (isCapturing || capturedPhotos.length >= totalSlots) return;
        await triggerNextCapture();
    }

    document.getElementById('file-input').addEventListener('change', function (e) {
        const files = Array.from(e.target.files);
        files.forEach(file => {
            if (capturedPhotos.length >= totalSlots) return;
            const reader = new FileReader();
            reader.onload = ev => addPhotoToSlot(ev.target.result);
            reader.readAsDataURL(file);
        });
        e.target.value = '';
    });

    function addPhotoToSlot(dataUrl) {
        if (capturedPhotos.length >= totalSlots) return;
        const idx = capturedPhotos.length;
        capturedPhotos.push(dataUrl);
        renderSlot(idx);
        updateUIState();
    }

    function renderSlot(idx) {
        const imgEl = document.getElementById(`slot-img-${idx}`);
        const labelEl = document.getElementById(`slot-label-${idx}`);
        const boxEl = document.getElementById(`slot-box-${idx}`);
        const photo = capturedPhotos[idx];

        if (!imgEl || !labelEl || !boxEl) return;

        if (photo) {
            imgEl.src = photo;
            imgEl.classList.remove('hidden');
            labelEl.classList.add('hidden');
            boxEl.classList.remove('border-dashed', 'ring-2', 'ring-[#E5C185]');
            boxEl.classList.add('border-transparent');
        } else {
            imgEl.src = '';
            imgEl.classList.add('hidden');
            labelEl.classList.remove('hidden');
            boxEl.classList.add('border-dashed');
            boxEl.classList.remove('border-transparent');
        }
    }

    function updateUIState() {
        const filledCount = capturedPhotos.length;
        document.getElementById('slot-counter').textContent = `${filledCount} dari ${totalSlots} foto`;
        document.getElementById('btn-save').disabled = filledCount < totalSlots;

        for (let i = 0; i < totalSlots; i++) {
            const boxEl = document.getElementById(`slot-box-${i}`);
            if (!boxEl) continue;
            if (i === filledCount) {
                boxEl.classList.add('ring-2', 'ring-[#E5C185]');
            } else {
                boxEl.classList.remove('ring-2', 'ring-[#E5C185]');
            }
        }

        if (targetSlotBadge) {
            if (filledCount < totalSlots) {
                const slotNumber = frameConfig.slots[filledCount]?.slot_number ?? (filledCount + 1);
                targetSlotBadge.textContent = `Foto #${slotNumber} / ${totalSlots}`;
                targetSlotBadge.classList.remove('bg-emerald-400');
                targetSlotBadge.classList.add('bg-[#E5C185]');
            } else {
                targetSlotBadge.textContent = 'Semua foto lengkap';
                targetSlotBadge.classList.remove('bg-[#E5C185]');
                targetSlotBadge.classList.add('bg-emerald-400');
            }
        }
    }

    function drawImageCover(ctx, img, x, y, w, h) {
        const imgRatio = img.width / img.height;
        const slotRatio = w / h;
        let sx = 0, sy = 0, sw = img.width, sh = img.height;

        if (imgRatio > slotRatio) {
            sw = img.height * slotRatio;
            sx = (img.width - sw) / 2;
        } else {
            sh = img.width / slotRatio;
            sy = (img.height - sh) / 2;
        }
        ctx.drawImage(img, sx, sy, sw, sh, x, y, w, h);
    }

    function loadImage(src) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = src;
        });
    }

    async function savePhotostrip() {
        if (capturedPhotos.length < totalSlots) return;
        const saveBtn = document.getElementById('btn-save');
        saveBtn.disabled = true;
        saveBtn.textContent = 'Menyimpan...';

        try {
            const canvas = document.getElementById('final-canvas');
            const ctx = canvas.getContext('2d');

            ctx.fillStyle = frameConfig.bg_color;
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            for (let i = 0; i < frameConfig.slots.length; i++) {
                const slot = frameConfig.slots[i];
                const photoImg = await loadImage(capturedPhotos[i]);
                drawImageCover(ctx, photoImg, slot.x, slot.y, slot.width, slot.height);
            }

            if (frameConfig.overlay_image) {
                const overlayImg = await loadImage(`/storage/${frameConfig.overlay_image}?v={{ time() }}`);
                ctx.drawImage(overlayImg, 0, 0, canvas.width, canvas.height);
            } else {
                ctx.fillStyle = frameConfig.text_color;
                ctx.font = 'bold 22px "Plus Jakarta Sans", sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText('S N A P T I C', canvas.width / 2, canvas.height - 28);
            }

            const finalDataUrl = canvas.toDataURL('image/jpeg', 0.88);

            const response = await fetch('{{ route("photobooth.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    frame_id: frameConfig.id,
                    image_data: finalDataUrl,
                    raw_photos: capturedPhotos
                })
            });

            const result = await response.json();
            if (response.ok && result.redirect_url) {
                window.location.href = result.redirect_url;
            } else {
                alert(result.message || 'Gagal menyimpan foto.');
                saveBtn.disabled = false;
                saveBtn.textContent = 'Simpan Hasil';
            }
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan saat memproses foto.');
            saveBtn.disabled = false;
            saveBtn.textContent = 'Simpan Hasil';
        }
    }
</script>
@endpush
