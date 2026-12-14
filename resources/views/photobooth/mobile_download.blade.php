<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unduh Hasil Foto — Snaptic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #190208;
            color: #FCF6EC;
            font-family: 'Inter', sans-serif;
        }
        .font-serif-editorial {
            font-family: 'Playfair Display', serif;
        }
        .luxury-card {
            background: linear-gradient(145deg, rgba(42, 6, 16, 0.92), rgba(20, 2, 7, 0.96));
            border: 1px solid rgba(229, 193, 133, 0.22);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
        }
    </style>
</head>
<body class="min-h-screen px-4 py-8">
    <div class="max-w-md mx-auto space-y-6">
        <!-- Header -->
        <div class="text-center space-y-1.5">
            <p class="font-mono text-[10px] uppercase tracking-[0.28em] text-[#E5C185]">Snaptic Maison Atelier</p>
            <h1 class="font-serif-editorial text-3xl font-bold text-[#FCF6EC]">Hasil Cetakan Kamu</h1>
            <p class="text-xs text-[#EADBD0]/80">
                {{ $photostrip->frame->name ?? 'Snaptic Strip' }} &bull; {{ $photostrip->created_at?->format('d M Y, H:i') }}
            </p>
        </div>

        <!-- Card Strip Utama -->
        <div class="luxury-card rounded-3xl p-5 space-y-5">
            <div class="flex items-center justify-between">
                <span class="px-3 py-1 rounded-full bg-[#E5C185]/15 border border-[#E5C185]/30 font-mono text-[10px] uppercase tracking-widest text-[#E5C185]">
                    Photostrip
                </span>
                <span class="font-mono text-[10px] text-[#9E877C]">Siap Simpan ke Galeri</span>
            </div>

            <div class="rounded-2xl overflow-hidden bg-[#0D0104] border border-[#E5C185]/20 p-3 flex justify-center">
                <img id="strip-preview" src="{{ $stripUrl }}" alt="Photostrip Snaptic" crossorigin="anonymous"
                     class="max-h-[420px] w-auto rounded-xl shadow-lg object-contain">
            </div>

            <!-- Tombol Download Strip JPG & PNG -->
            <div class="grid grid-cols-2 gap-3">
                <button type="button" onclick="downloadStrip('image/jpeg', 'jpg')"
                        class="w-full py-3 px-4 rounded-2xl bg-[#E5C185] text-[#190208] font-semibold text-xs tracking-wide hover:bg-[#f0d19c] active:scale-95 transition shadow-lg">
                    Unduh Strip JPG
                </button>
                <a href="{{ $stripUrl }}" download="snaptic-strip-{{ $photostrip->id }}.png"
                   class="w-full py-3 px-4 rounded-2xl bg-[#120105] border border-[#E5C185]/40 text-[#FCF6EC] font-medium text-xs text-center tracking-wide hover:border-[#E5C185] active:scale-95 transition">
                    Unduh Strip PNG
                </a>
            </div>
        </div>

        <!-- Card Animasi GIF -->
        @if(count($individualPhotos) > 0)
        <div class="luxury-card rounded-3xl p-5 space-y-4">
            <div class="flex items-center justify-between">
                <span class="px-3 py-1 rounded-full bg-[#E5C185]/15 border border-[#E5C185]/30 font-mono text-[10px] uppercase tracking-widest text-[#E5C185]">
                    Animasi Bergerak
                </span>
                <span class="font-mono text-[10px] text-[#9E877C]">{{ count($individualPhotos) }} Frame</span>
            </div>

            <div class="rounded-2xl overflow-hidden bg-[#0D0104] border border-[#E5C185]/20 p-3 flex justify-center">
                <canvas id="mobile-gif-canvas" width="640" height="480" class="w-full h-auto rounded-xl"></canvas>
            </div>

            <button type="button" id="btn-download-gif" onclick="downloadAnimatedGif()"
                    class="w-full py-3 px-4 rounded-2xl bg-[#120105] border border-[#E5C185]/40 text-[#E5C185] font-semibold text-xs tracking-wide hover:bg-[#E5C185] hover:text-[#190208] active:scale-95 transition">
                Unduh Animasi GIF
            </button>
        </div>

        <!-- Card Foto Satuan (1 per 1) -->
        <div class="luxury-card rounded-3xl p-5 space-y-4">
            <div class="flex items-center justify-between">
                <span class="px-3 py-1 rounded-full bg-[#E5C185]/15 border border-[#E5C185]/30 font-mono text-[10px] uppercase tracking-widest text-[#E5C185]">
                    Foto Satuan
                </span>
                <span class="font-mono text-[10px] text-[#9E877C]">Tap untuk simpan</span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                @foreach($individualPhotos as $index => $photoUrl)
                <div class="rounded-2xl overflow-hidden bg-[#0D0104] border border-[#E5C185]/15 p-2 space-y-2">
                    <img src="{{ $photoUrl }}" alt="Foto {{ $index + 1 }}" class="w-full aspect-[4/3] object-cover rounded-xl">
                    <a href="{{ $photoUrl }}" download="snaptic-foto-{{ $photostrip->id }}-{{ $index + 1 }}.jpg"
                       class="block w-full py-2 rounded-xl bg-[#190208] border border-[#E5C185]/30 text-center font-mono text-[10px] text-[#EADBD0] hover:border-[#E5C185] hover:text-white transition">
                        Unduh Foto #{{ $index + 1 }}
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <p class="text-center font-mono text-[10px] text-[#9E877C] pb-6">
            SNAPTIC &bull; INSTANT MOBILE TRANSFER
        </p>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gif.js/0.2.0/gif.js"></script>
    <script>
        const stripUrl = @json($stripUrl);
        const individualPhotos = @json($individualPhotos);
        const stripId = @json($photostrip->id);

        function downloadStrip(mimeType, ext) {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function () {
                const canvas = document.createElement('canvas');
                canvas.width = img.naturalWidth || img.width;
                canvas.height = img.naturalHeight || img.height;
                const ctx = canvas.getContext('2d');
                if (mimeType === 'image/jpeg') {
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                }
                ctx.drawImage(img, 0, 0);
                canvas.toBlob(function (blob) {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `snaptic-strip-${stripId}.${ext}`;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    URL.revokeObjectURL(url);
                }, mimeType, 0.95);
            };
            img.src = stripUrl;
        }

        const gifCanvas = document.getElementById('mobile-gif-canvas');
        let loadedFrames = [];
        let frameIdx = 0;

        async function initMobileGif() {
            if (!gifCanvas || !individualPhotos.length) return;
            loadedFrames = await Promise.all(individualPhotos.map(src => new Promise(resolve => {
                const im = new Image();
                im.crossOrigin = 'anonymous';
                im.onload = () => resolve(im);
                im.onerror = () => resolve(null);
                im.src = src;
            })));
            loadedFrames = loadedFrames.filter(Boolean);
            if (!loadedFrames.length) return;

            gifCanvas.width = loadedFrames[0].naturalWidth || 640;
            gifCanvas.height = loadedFrames[0].naturalHeight || 480;

            setInterval(() => {
                drawGifFrame(gifCanvas, loadedFrames[frameIdx % loadedFrames.length]);
                frameIdx++;
            }, 550);
        }

        function drawGifFrame(canvas, img) {
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            ctx.fillStyle = 'rgba(25, 2, 8, 0.78)';
            ctx.fillRect(canvas.width - 145, canvas.height - 38, 130, 26);
            ctx.fillStyle = '#E5C185';
            ctx.font = 'bold 11px monospace';
            ctx.textAlign = 'center';
            ctx.fillText('S N A P T I C', canvas.width - 80, canvas.height - 21);
        }

        async function downloadAnimatedGif() {
            if (!loadedFrames.length || typeof GIF === 'undefined') return;
            const btn = document.getElementById('btn-download-gif');
            const origText = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Menyiapkan GIF...';

            try {
                const workerBlob = await fetch('https://cdnjs.cloudflare.com/ajax/libs/gif.js/0.2.0/gif.worker.js').then(r => r.blob());
                const workerUrl = URL.createObjectURL(workerBlob);
                const gif = new GIF({
                    workers: 2,
                    quality: 10,
                    width: gifCanvas.width,
                    height: gifCanvas.height,
                    workerScript: workerUrl
                });

                const tempCanvas = document.createElement('canvas');
                tempCanvas.width = gifCanvas.width;
                tempCanvas.height = gifCanvas.height;

                loadedFrames.forEach(img => {
                    drawGifFrame(tempCanvas, img);
                    gif.addFrame(tempCanvas, { copy: true, delay: 550 });
                });

                gif.on('finished', function (blob) {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `snaptic-animasi-${stripId}.gif`;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    URL.revokeObjectURL(url);
                    URL.revokeObjectURL(workerUrl);
                    btn.disabled = false;
                    btn.textContent = origText;
                });

                gif.render();
            } catch (e) {
                btn.disabled = false;
                btn.textContent = origText;
                alert('Gagal membuat GIF, coba unduh strip atau foto satuan.');
            }
        }

        initMobileGif();
    </script>
</body>
</html>