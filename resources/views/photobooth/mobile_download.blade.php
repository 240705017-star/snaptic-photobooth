<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unduh Hasil Foto — Snaptic Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 18% 12%, rgba(255, 255, 255, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 82% 85%, rgba(235, 227, 215, 0.55) 0%, transparent 50%);
            color: #36454F;
        }
    </style>
<link rel="stylesheet" href="{{ asset('snaptic-layout-lock.css') }}?v=1">
<style id="snaptic-luxury-stage">
        @view-transition {
            navigation: auto;
        }
        header {
            view-transition-name: snaptic-navbar;
        }
        main {
            view-transition-name: snaptic-main-stage;
        }
        footer {
            view-transition-name: snaptic-footer;
        }
        [data-active-nav="true"] {
            view-transition-name: snaptic-active-pill;
        }

        ::view-transition-old(snaptic-navbar),
        ::view-transition-new(snaptic-navbar),
        ::view-transition-old(snaptic-footer),
        ::view-transition-new(snaptic-footer) {
            animation: none;
        }

        ::view-transition-group(snaptic-active-pill) {
            animation-duration: 360ms;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }

        ::view-transition-old(snaptic-main-stage) {
            animation: 220ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutForward;
        }
        ::view-transition-new(snaptic-main-stage) {
            animation: 340ms cubic-bezier(0.22, 1, 0.36, 1) both snapticSlideInForward;
        }
        html[data-nav-dir="back"]::view-transition-old(snaptic-main-stage) {
            animation: 220ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutBack;
        }
        html[data-nav-dir="back"]::view-transition-new(snaptic-main-stage) {
            animation: 340ms cubic-bezier(0.22, 1, 0.36, 1) both snapticSlideInBack;
        }

        @keyframes snapticSlideOutForward {
            from { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
            to   { opacity: 0; transform: translate3d(-14px, 0, 0) scale(0.99); }
        }
        @keyframes snapticSlideInForward {
            from { opacity: 0; transform: translate3d(18px, 0, 0) scale(0.992); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }
        @keyframes snapticSlideOutBack {
            from { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
            to   { opacity: 0; transform: translate3d(14px, 0, 0) scale(0.99); }
        }
        @keyframes snapticSlideInBack {
            from { opacity: 0; transform: translate3d(-18px, 0, 0) scale(0.992); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }

        /* 1. Kartu muncul 1 per 1 dari kiri ke kanan (GPU transform + opacity) */
        @keyframes snapticCardWaveIn {
            from {
                opacity: 0;
                transform: translate3d(-12px, 10px, 0) scale(0.985);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }
        main .snaptic-seq-card {
            animation: snapticCardWaveIn 420ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(var(--seq-idx, 0) * 65ms);
        }

        /* 2. Batang grafik tumbuh naik dari bawah ke atas sesuai tinggi datanya */
        @keyframes snapticBarRise {
            from {
                transform: scaleY(0.06);
                opacity: 0.45;
            }
            to {
                transform: scaleY(1);
                opacity: 1;
            }
        }
        main .snaptic-chart-bar {
            transform-origin: bottom center;
            animation: snapticBarRise 620ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(180ms + (var(--bar-idx, 0) * 65ms));
        }

        /* 3. Bar progres horizontal terisi halus dari kiri ke kanan sesuai datanya */
        @keyframes snapticProgressFill {
            from {
                transform: scaleX(0);
            }
            to {
                transform: scaleX(1);
            }
        }
        main .snaptic-progress-bar {
            transform-origin: left center;
            animation: snapticProgressFill 680ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(220ms + (var(--prog-idx, 0) * 85ms));
        }

        /* 4. Baris tabel muncul berurutan halus */
        @keyframes snapticRowGlide {
            from { opacity: 0; transform: translate3d(-8px, 0, 0); }
            to   { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        main tbody tr {
            animation: snapticRowGlide 320ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(80ms + (var(--row-idx, 0) * 35ms));
        }

        body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 14% 10%, rgba(255, 255, 255, 0.94) 0%, transparent 44%),
                radial-gradient(circle at 86% 24%, rgba(200, 164, 93, 0.09) 0%, transparent 46%),
                radial-gradient(circle at 50% 90%, rgba(235, 227, 215, 0.55) 0%, transparent 55%);
        }
        .luxury-card,
        .frame-card,
        .admin-photo-card {
            transition: border-color 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .luxury-card:hover,
        .frame-card:hover,
        .admin-photo-card:hover {
            border-color: rgba(78, 19, 29, 0.34);
            box-shadow: 0 20px 42px -16px rgba(78, 19, 29, 0.14),
                        0 4px 14px -4px rgba(20, 27, 52, 0.06);
        }
        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*),
            main .snaptic-seq-card,
            main .snaptic-chart-bar,
            main .snaptic-progress-bar,
            main tbody tr {
                animation: none !important;
            }
        }
    </style>
    <script id="snaptic-nav-direction">
        (function () {
            const routeOrder = [
                '/', '/frames', '/gallery', '/login', '/register',
                '/admin/dashboard', '/admin/analytics', '/admin/frames', '/admin/users', '/admin/photos'
            ];
            const getRank = (pathname) => {
                const idx = routeOrder.findIndex(r => r === '/' ? pathname === '/' : pathname.startsWith(r));
                return idx === -1 ? 99 : idx;
            };
            const prevRank = Number(sessionStorage.getItem('snaptic_prev_rank') ?? -1);
            const currRank = getRank(window.location.pathname);
            document.documentElement.setAttribute('data-nav-dir', (prevRank !== -1 && currRank < prevRank) ? 'back' : 'forward');
            sessionStorage.setItem('snaptic_prev_rank', String(currRank));

            window.addEventListener('pageswap', (e) => {
                if (!e.activation || !e.activation.entry) return;
                const nextUrl = new URL(e.activation.entry.url);
                document.documentElement.setAttribute('data-nav-dir', getRank(nextUrl.pathname) < currRank ? 'back' : 'forward');
            });

            document.addEventListener('DOMContentLoaded', () => {
                // Tandai pill navbar aktif
                document.querySelectorAll('header nav a').forEach(link => {
                    if (link.className.includes('bg-[#F5EFEA]') && !link.className.includes('hover:bg-[#F5EFEA]')) {
                        link.setAttribute('data-active-nav', 'true');
                    }
                });

                // 1. Urutkan kartu 1 per 1 dari kiri ke kanan di semua halaman Admin & User
                const cards = Array.from(document.querySelectorAll('main .luxury-card, main .frame-card, main .admin-photo-card'));
                cards.forEach((card, idx) => {
                    card.style.setProperty('--seq-idx', String(Math.min(idx, 12)));
                    card.classList.add('snaptic-seq-card');
                });

                // 2. Urutkan baris tabel jika ada
                document.querySelectorAll('main tbody tr').forEach((tr, idx) => {
                    tr.style.setProperty('--row-idx', String(Math.min(idx, 15)));
                });

                // 3. Animasi naik dari bawah untuk batang grafik harian/bulanan/tahunan (Sen-Min)
                const chartBars = Array.from(document.querySelectorAll('main [style*="height:"]')).filter(el => {
                    const st = el.getAttribute('style') || '';
                    return /height:\s*[\d.]+(%|px)/i.test(st) && (el.className.includes('bg-[#4E131D]') || el.className.includes('bg-[#E7E2DA]') || el.className.includes('rounded-'));
                });
                chartBars.forEach((bar, idx) => {
                    bar.style.setProperty('--bar-idx', String(idx));
                    bar.classList.add('snaptic-chart-bar');
                });

                // 4. Animasi bar progres horizontal (Bingkai Terpopuler)
                const progBars = Array.from(document.querySelectorAll('main [style*="width:"]')).filter(el => {
                    const st = el.getAttribute('style') || '';
                    return /width:\s*[\d.]+%/i.test(st) && el.className.includes('bg-[#4E131D]');
                });
                progBars.forEach((prog, idx) => {
                    prog.style.setProperty('--prog-idx', String(idx));
                    prog.classList.add('snaptic-progress-bar');
                });

                // 5. Smooth Count-Up untuk angka statistik utama (mis. 03, 07, 128)
                document.querySelectorAll('main .luxury-card p, main .luxury-card div, main .luxury-card span').forEach(el => {
                    if (el.children.length > 0) return;
                    const raw = el.textContent.trim();
                    if (!/^\d{1,5}$/.test(raw)) return;
                    const target = parseInt(raw, 10);
                    if (target <= 0) return;
                    const padLen = raw.length > 1 && raw.startsWith('0') ? raw.length : 0;
                    const duration = 620;
                    const start = performance.now();
                    const tick = (now) => {
                        const t = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - t, 4);
                        const val = Math.round(eased * target);
                        el.textContent = padLen ? String(val).padStart(padLen, '0') : String(val);
                        if (t < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                });
            });
        })();
    </script>
</head>
<body class="snaptic-canvas min-h-screen px-4 py-8 antialiased">
    <div class="max-w-md mx-auto space-y-6">
        <!-- Header Brand Konsisten -->
        <div class="text-center space-y-2">
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_2px_10px_rgba(20,27,52,0.04)]">
                <span class="w-5 h-5 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#FFFFFF]/25">
                    <svg class="w-3 h-3 text-[#FFFFFF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="14.31" y1="8" x2="20.05" y2="17.94"/><line x1="9.69" y1="8" x2="21.17" y2="8"/><line x1="7.38" y1="12" x2="13.12" y2="2.06"/><line x1="9.69" y1="16" x2="3.95" y2="6.06"/><line x1="14.31" y1="16" x2="2.83" y2="16"/><line x1="16.62" y1="12" x2="10.88" y2="21.94"/>
                    </svg>
                </span>
                <span class="flex items-baseline gap-1.5">
                    <span class="font-serif italic text-base font-medium tracking-tight text-[#141B34]">Snaptic</span>
                    <span class="font-mono text-[8px] uppercase tracking-[0.26em] text-[#4E131D] font-semibold">Studio</span>
                </span>
            </div>
            <h1 class="font-serif text-3xl font-medium text-[#141B34] tracking-tight pt-1">
                Hasil Cetakan <span class="italic font-normal text-[#4E131D]">Kamu</span>
            </h1>
            <p class="text-xs text-[#36454F]">
                {{ $photostrip->frame->name ?? 'Snaptic Strip' }} &bull; {{ $photostrip->created_at?->format('d M Y, H:i') }}
            </p>
        </div>

        <!-- Card Strip Utama -->
        <div class="rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_12px_32px_-6px_rgba(20,27,52,0.09),0_2px_8px_rgba(78,19,29,0.04)] p-5 space-y-4">
            <div class="flex items-center justify-between">
                <span class="px-3 py-1 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] font-mono text-[10px] font-medium uppercase tracking-[0.2em] text-[#4E131D]">
                    Photostrip
                </span>
                <span class="font-mono text-[10px] text-[#36454F]/75">Siap Simpan ke Galeri</span>
            </div>

            <div class="rounded-2xl overflow-hidden bg-gradient-to-br from-[#59171B] via-[#9A5349] to-[#FED7B8] border border-[#59171B]/20 p-4 flex justify-center shadow-inner">
                <img id="strip-preview" src="{{ $stripUrl }}" alt="Photostrip Snaptic" crossorigin="anonymous"
                     class="max-h-[420px] w-auto rounded-xl shadow-[0_18px_40px_rgba(25,2,8,0.42)] ring-1 ring-white/25 object-contain">
            </div>

            <div class="grid grid-cols-2 gap-2.5 pt-1">
                <button type="button" onclick="downloadStrip('image/jpeg', 'jpg')"
                        class="w-full py-3 px-4 rounded-full bg-[#4E131D] hover:bg-[#3A0D15] text-[#FFFFFF] font-medium text-xs tracking-wide active:scale-95 transition shadow-[0_6px_16px_rgba(78,19,29,0.22)] cursor-pointer">
                    Unduh Strip JPG
                </button>
                <a href="{{ $stripUrl }}" download="snaptic-strip-{{ $photostrip->id }}.png"
                   class="w-full py-3 px-4 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] text-[#141B34] hover:border-[#4E131D]/50 hover:text-[#4E131D] font-medium text-xs text-center tracking-wide active:scale-95 transition">
                    Unduh Strip PNG
                </a>
            </div>
        </div>

        <!-- Card Animasi GIF -->
        @if(count($individualPhotos) > 0)
        <div class="rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_12px_32px_-6px_rgba(20,27,52,0.09),0_2px_8px_rgba(78,19,29,0.04)] p-5 space-y-4">
            <div class="flex items-center justify-between">
                <span class="px-3 py-1 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] font-mono text-[10px] font-medium uppercase tracking-[0.2em] text-[#4E131D]">
                    Animasi Bergerak
                </span>
                <span class="font-mono text-[10px] text-[#36454F]/75">{{ count($individualPhotos) }} Frame</span>
            </div>

            <div class="rounded-2xl overflow-hidden bg-gradient-to-br from-[#59171B] via-[#9A5349] to-[#FED7B8] border border-[#59171B]/20 p-4 flex justify-center shadow-inner">
                <canvas id="mobile-gif-canvas" width="640" height="480" class="w-full h-auto rounded-xl ring-1 ring-white/25 shadow-[0_18px_40px_rgba(25,2,8,0.42)]"></canvas>
            </div>

            <button type="button" id="btn-download-gif" onclick="downloadAnimatedGif()"
                    class="w-full py-3 px-4 rounded-full bg-[#4E131D] hover:bg-[#3A0D15] text-[#FFFFFF] font-medium text-xs tracking-wide active:scale-95 transition shadow-[0_6px_16px_rgba(78,19,29,0.22)] cursor-pointer">
                Unduh Animasi GIF
            </button>
        </div>

        <!-- Card Foto Satuan (1 per 1) -->
        <div class="rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_12px_32px_-6px_rgba(20,27,52,0.09),0_2px_8px_rgba(78,19,29,0.04)] p-5 space-y-4">
            <div class="flex items-center justify-between">
                <span class="px-3 py-1 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] font-mono text-[10px] font-medium uppercase tracking-[0.2em] text-[#4E131D]">
                    Foto Satuan
                </span>
                <span class="font-mono text-[10px] text-[#36454F]/75">Tap untuk simpan</span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                @foreach($individualPhotos as $index => $photoUrl)
                <div class="rounded-2xl overflow-hidden bg-[#F7F3EC] border border-[#E7E2DA] p-2.5 space-y-2.5">
                    <img src="{{ $photoUrl }}" alt="Foto {{ $index + 1 }}" class="w-full aspect-[4/3] object-cover rounded-xl border border-black/5">
                    <a href="{{ $photoUrl }}" download="snaptic-foto-{{ $photostrip->id }}-{{ $index + 1 }}.jpg"
                       class="block w-full py-2 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] text-center font-mono text-[10px] font-medium text-[#141B34] hover:border-[#4E131D] hover:text-[#4E131D] transition shadow-[0_2px_6px_rgba(20,27,52,0.04)]">
                        Unduh Foto #{{ $index + 1 }}
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <p class="text-center font-mono text-[10px] uppercase tracking-[0.22em] text-[#36454F]/70 pb-6">
            Snaptic Studio &bull; Instant Mobile Transfer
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
            ctx.fillStyle = 'rgba(78, 19, 29, 0.86)';
            ctx.fillRect(canvas.width - 145, canvas.height - 38, 130, 26);
            ctx.fillStyle = '#FFFFFF';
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