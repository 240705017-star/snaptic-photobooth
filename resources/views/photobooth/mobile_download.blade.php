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
            animation-duration: 380ms;
            animation-timing-function: cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* 1. Directional Screen Transition (v15 Depth & Slide) */
        ::view-transition-old(snaptic-main-stage) {
            animation: 240ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutForward;
        }
        ::view-transition-new(snaptic-main-stage) {
            animation: 380ms cubic-bezier(0.16, 1, 0.3, 1) both snapticSlideInForward;
        }
        html[data-nav-dir="back"]::view-transition-old(snaptic-main-stage) {
            animation: 240ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutBack;
        }
        html[data-nav-dir="back"]::view-transition-new(snaptic-main-stage) {
            animation: 380ms cubic-bezier(0.16, 1, 0.3, 1) both snapticSlideInBack;
        }

        @keyframes snapticSlideOutForward {
            from { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0px); }
            to   { opacity: 0; transform: translate3d(-16px, 0, 0) scale(0.986); filter: blur(1.5px); }
        }
        @keyframes snapticSlideInForward {
            from { opacity: 0; transform: translate3d(20px, 0, 0) scale(0.99); filter: blur(1.5px); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0px); }
        }
        @keyframes snapticSlideOutBack {
            from { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0px); }
            to   { opacity: 0; transform: translate3d(16px, 0, 0) scale(0.986); filter: blur(1.5px); }
        }
        @keyframes snapticSlideInBack {
            from { opacity: 0; transform: translate3d(-20px, 0, 0) scale(0.99); filter: blur(1.5px); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0px); }
        }

        /* 2. Editorial Word-by-Word & Scroll Reveal (GPU-Accelerated) */
        .snaptic-word-clip {
            display: inline-block;
            overflow: hidden;
            vertical-align: bottom;
            padding-bottom: 0.1em;
            margin-bottom: -0.1em;
        }
        .snaptic-word-inner {
            display: inline-block;
            opacity: 0;
            transform: translate3d(0, 105%, 0);
            transition: transform 680ms cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 580ms cubic-bezier(0.16, 1, 0.3, 1);
            transition-delay: calc(var(--w-idx, 0) * 42ms);
            will-change: transform, opacity;
        }
        .snaptic-revealed .snaptic-word-inner {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        .snaptic-scroll-fade {
            opacity: 0;
            transform: translate3d(0, 14px, 0);
            transition: transform 640ms cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 560ms cubic-bezier(0.16, 1, 0.3, 1);
            transition-delay: var(--fade-delay, 60ms);
            will-change: transform, opacity;
        }
        .snaptic-scroll-fade.snaptic-revealed {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        /* 3. Kartu Muncul Berurutan dari Kiri ke Kanan Saat Masuk Viewport */
        .snaptic-seq-card {
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translate3d(-16px, 14px, 0) scale(0.982);
            transition: transform 580ms cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 500ms cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.28s ease,
                        box-shadow 0.28s ease;
            transition-delay: calc(var(--seq-idx, 0) * 75ms);
        }
        .snaptic-seq-card.snaptic-revealed {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* 4. Kilau Kaca Editorial & Garis Emas Atas saat Hover */
        main .snaptic-seq-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 14%;
            right: 14%;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, transparent, rgba(200, 164, 93, 0.8), rgba(78, 19, 29, 0.8), transparent);
            opacity: 0;
            transform: scaleX(0.4);
            transition: opacity 0.32s ease, transform 0.38s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
            z-index: 2;
        }
        main .snaptic-seq-card:hover::before {
            opacity: 1;
            transform: scaleX(1);
        }
        main .snaptic-seq-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 30%, rgba(255, 248, 240, 0.55) 50%, transparent 70%);
            transform: translateX(-120%);
            transition: transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
            z-index: 1;
        }
        main .snaptic-seq-card:hover::after {
            transform: translateX(120%);
        }

        /* 5. Batang Grafik Velvet Burgundy Mewah + Tumbuh Naik Sesuai Data */
        @keyframes snapticBarRise {
            0%   { transform: scaleY(0.04); opacity: 0.25; }
            100% { transform: scaleY(1); opacity: 1; }
        }
        main .snaptic-chart-bar {
            transform-origin: bottom center;
            animation: snapticBarRise 780ms cubic-bezier(0.16, 1, 0.3, 1) both;
            animation-delay: calc(240ms + (var(--bar-idx, 0) * 75ms));
            transition: filter 0.25s ease, box-shadow 0.25s ease;
        }
        main .snaptic-chart-bar-active {
            background: linear-gradient(180deg, #6E1C2B 0%, #4E131D 58%, #340A12 100%) !important;
            box-shadow: inset 0 1px 0 rgba(255, 248, 240, 0.32), 0 10px 22px -6px rgba(78, 19, 29, 0.38);
        }
        main .snaptic-chart-bar-active:hover {
            filter: brightness(1.08);
            box-shadow: inset 0 1px 0 rgba(255, 248, 240, 0.45), 0 14px 28px -4px rgba(78, 19, 29, 0.48);
        }
        .snaptic-chart-stage {
            background-image: repeating-linear-gradient(
                to bottom,
                transparent 0px,
                transparent 35px,
                rgba(200, 164, 93, 0.14) 35px,
                rgba(200, 164, 93, 0.14) 36px
            );
            border-radius: 1rem;
        }

        /* 6. Progress Bar Velvet-Gold */
        @keyframes snapticProgressFill {
            from { transform: scaleX(0); }
            to   { transform: scaleX(1); }
        }
        main .snaptic-progress-bar {
            transform-origin: left center;
            background: linear-gradient(90deg, #4E131D 0%, #7A2030 78%, #B88E46 100%) !important;
            box-shadow: 0 2px 8px rgba(78, 19, 29, 0.24);
            animation: snapticProgressFill 820ms cubic-bezier(0.16, 1, 0.3, 1) both;
            animation-delay: calc(300ms + (var(--prog-idx, 0) * 90ms));
        }

        /* 7. Baris Tabel Muncul Berurutan Halus */
        @keyframes snapticRowGlide {
            from { opacity: 0; transform: translate3d(-10px, 0, 0); }
            to   { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        main tbody tr {
            animation: snapticRowGlide 360ms cubic-bezier(0.16, 1, 0.3, 1) both;
            animation-delay: calc(80ms + (var(--row-idx, 0) * 40ms));
        }

        /* Kanvas Ivory & Pencahayaan Editorial Mewah */
        body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 12% 8%, rgba(255, 255, 255, 0.96) 0%, transparent 42%),
                radial-gradient(circle at 88% 18%, rgba(200, 164, 93, 0.12) 0%, transparent 46%),
                radial-gradient(circle at 50% 92%, rgba(235, 227, 215, 0.6) 0%, transparent 56%);
        }
        .luxury-card,
        .frame-card,
        .admin-photo-card {
            background: linear-gradient(180deg, #FFFFFF 0%, #FDFBF8 100%);
            border: 1px solid #E6DFD5;
            box-shadow: 0 12px 32px -16px rgba(20, 27, 52, 0.09), 0 2px 6px rgba(200, 164, 93, 0.05);
        }
        .luxury-card:hover,
        .frame-card:hover,
        .admin-photo-card:hover {
            border-color: rgba(200, 164, 93, 0.55);
            box-shadow: 0 22px 46px -16px rgba(78, 19, 29, 0.15),
                        0 6px 18px -4px rgba(200, 164, 93, 0.12);
        }

        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*),
            .snaptic-word-inner,
            .snaptic-scroll-fade,
            .snaptic-seq-card,
            main .snaptic-chart-bar,
            main .snaptic-progress-bar,
            main tbody tr {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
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

                // 1. Pecah judul (h1, h2) menjadi kata per kata untuk efek muncul pelan saat di-scroll
                function prepareWords(heading) {
                    if (heading.dataset.wordsReady) return;
                    heading.dataset.wordsReady = '1';
                    let wordCounter = 0;

                    const walk = (node) => {
                        if (node.nodeType === Node.TEXT_NODE) {
                            const text = node.nodeValue;
                            if (!text || !text.trim()) return;
                            const frag = document.createDocumentFragment();
                            text.split(/(\s+)/).forEach(part => {
                                if (!part) return;
                                if (/^\s+$/.test(part)) {
                                    frag.appendChild(document.createTextNode(part));
                                } else {
                                    const clip = document.createElement('span');
                                    clip.className = 'snaptic-word-clip';
                                    const inner = document.createElement('span');
                                    inner.className = 'snaptic-word-inner';
                                    inner.style.setProperty('--w-idx', String(Math.min(wordCounter++, 18)));
                                    inner.textContent = part;
                                    clip.appendChild(inner);
                                    frag.appendChild(clip);
                                }
                            });
                            node.parentNode.replaceChild(frag, node);
                        } else if (node.nodeType === Node.ELEMENT_NODE && !['BR', 'SVG', 'PATH'].includes(node.tagName)) {
                            Array.from(node.childNodes).forEach(walk);
                        }
                    };
                    walk(heading);
                }

                // 2. Observer Scroll Reveal untuk Judul, Paragraf/Teks Editorial, dan Kartu
                const revealObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        entry.target.classList.add('snaptic-revealed');
                        revealObserver.unobserve(entry.target);
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

                // Terapkan ke semua h1, h2 di dalam main & footer
                document.querySelectorAll('main h1, main h2').forEach(h => {
                    prepareWords(h);
                    revealObserver.observe(h);
                });

                // Terapkan ke paragraf deskripsi & subjudul di luar kartu kecil agar muncul pelan saat scroll
                document.querySelectorAll('main p, main h3, section > div > span.font-mono').forEach((el, idx) => {
                    if (el.closest('table') || el.closest('form') || el.closest('.snaptic-seq-card')) return;
                    if (el.textContent.trim().length < 3) return;
                    el.classList.add('snaptic-scroll-fade');
                    el.style.setProperty('--fade-delay', `${Math.min((idx % 4) * 65, 220)}ms`);
                    revealObserver.observe(el);
                });

                // 3. Kartu muncul berurutan 1 per 1 dari kiri ke kanan saat di-scroll
                const cards = Array.from(document.querySelectorAll('main .luxury-card, main .frame-card, main .admin-photo-card'));
                cards.forEach((card, idx) => {
                    card.style.setProperty('--seq-idx', String(idx % 4));
                    card.classList.add('snaptic-seq-card');
                    revealObserver.observe(card);
                });

                // 4. Baris tabel berurutan
                document.querySelectorAll('main tbody tr').forEach((tr, idx) => {
                    tr.style.setProperty('--row-idx', String(Math.min(idx, 15)));
                });

                // 5. Batang grafik naik dari bawah + garis grid halus
                const chartBars = Array.from(document.querySelectorAll('main [style*="height:"]')).filter(el => {
                    const st = el.getAttribute('style') || '';
                    return /height:\s*[\d.]+(%|px)/i.test(st) && (el.className.includes('bg-[#4E131D]') || el.className.includes('bg-[#E7E2DA]') || el.className.includes('rounded-'));
                });
                chartBars.forEach((bar, idx) => {
                    bar.style.setProperty('--bar-idx', String(idx));
                    bar.classList.add('snaptic-chart-bar');
                    if (bar.className.includes('bg-[#4E131D]')) {
                        bar.classList.add('snaptic-chart-bar-active');
                    }
                    const stage = bar.closest('.grid');
                    if (stage && !stage.classList.contains('snaptic-chart-stage')) {
                        stage.classList.add('snaptic-chart-stage');
                    }
                });

                // 6. Progress bar horizontal (Bingkai Terpopuler)
                const progBars = Array.from(document.querySelectorAll('main [style*="width:"]')).filter(el => {
                    const st = el.getAttribute('style') || '';
                    return /width:\s*[\d.]+%/i.test(st) && el.className.includes('bg-[#4E131D]');
                });
                progBars.forEach((prog, idx) => {
                    prog.style.setProperty('--prog-idx', String(idx));
                    prog.classList.add('snaptic-progress-bar');
                });

                // 7. Smooth Count-Up angka statistik utama
                document.querySelectorAll('main .luxury-card p, main .luxury-card div, main .luxury-card span').forEach(el => {
                    if (el.children.length > 0) return;
                    const raw = el.textContent.trim();
                    if (!/^\d{1,5}$/.test(raw)) return;
                    const target = parseInt(raw, 10);
                    if (target <= 0) return;
                    const padLen = raw.length > 1 && raw.startsWith('0') ? raw.length : 0;
                    const duration = 850;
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
<style id="snaptic-responsive-engine">
        /* Penyesuaian otomatis layar HP (<= 640px), iPad/Tablet (641px - 1024px), dan Desktop */
        html {
            font-size: clamp(14.5px, 0.35vw + 13.5px, 16px);
            -webkit-text-size-adjust: 100%;
        }
        body.snaptic-canvas {
            overflow-x: hidden;
            width: 100%;
        }
        /* Pastikan semua tabel & grid lebar di HP/iPad otomatis responsif tanpa merusak layout desktop */
        @media (max-width: 1023px) {
            main {
                padding-left: clamp(1rem, 3.5vw, 1.75rem) !important;
                padding-right: clamp(1rem, 3.5vw, 1.75rem) !important;
            }
            main table {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
        @media (max-width: 639px) {
            main h1 {
                font-size: clamp(1.85rem, 7.5vw, 2.5rem) !important;
                line-height: 1.15 !important;
            }
            main h2 {
                font-size: clamp(1.4rem, 5.5vw, 1.85rem) !important;
            }
            .luxury-card,
            .frame-card,
            .admin-photo-card {
                border-radius: 1.25rem !important;
            }
        }

        /* Editorial Burger Drawer (Smooth GPU Transform + Backdrop Blur) */
        .snaptic-burger-btn {
            display: none;
        }
        @media (max-width: 767px) {
            .snaptic-burger-btn {
                display: inline-flex;
            }
        }
        .snaptic-drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(20, 27, 52, 0.32);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 280ms cubic-bezier(0.16, 1, 0.3, 1), visibility 280ms ease;
            z-index: 90;
        }
        .snaptic-drawer-backdrop.is-open {
            opacity: 1;
            visibility: visible;
        }
        .snaptic-mobile-drawer {
            position: fixed;
            top: 5.25rem;
            left: 1rem;
            right: 1rem;
            max-width: 28rem;
            margin: 0 auto;
            background: linear-gradient(180deg, #FFFFFF 0%, #FDFBF8 100%);
            border: 1px solid #E6DFD5;
            border-radius: 1.75rem;
            padding: 1.25rem;
            box-shadow: 0 24px 48px -12px rgba(20, 27, 52, 0.18), 0 8px 20px -6px rgba(78, 19, 29, 0.12);
            opacity: 0;
            visibility: hidden;
            transform: translate3d(0, -14px, 0) scale(0.97);
            transition: transform 340ms cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 260ms cubic-bezier(0.16, 1, 0.3, 1),
                        visibility 260ms ease;
            z-index: 95;
        }
        .snaptic-mobile-drawer.is-open {
            opacity: 1;
            visibility: visible;
            transform: translate3d(0, 0, 0) scale(1);
        }
        .snaptic-mobile-drawer a,
        .snaptic-mobile-drawer button {
            opacity: 0;
            transform: translate3d(-10px, 0, 0);
            transition: transform 320ms cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 260ms ease,
                        background-color 180ms ease,
                        color 180ms ease;
        }
        .snaptic-mobile-drawer.is-open a,
        .snaptic-mobile-drawer.is-open button {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        .snaptic-mobile-drawer.is-open > *:nth-child(1) { transition-delay: 40ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(2) { transition-delay: 75ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(3) { transition-delay: 110ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(4) { transition-delay: 145ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(5) { transition-delay: 180ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(6) { transition-delay: 215ms; }

        /* Animasi garis burger ke tanda silang (X) */
        .snaptic-burger-line {
            transition: transform 280ms cubic-bezier(0.16, 1, 0.3, 1), opacity 200ms ease;
            transform-origin: center;
        }
        .snaptic-burger-btn[aria-expanded="true"] .line-top {
            transform: translateY(5px) rotate(45deg);
        }
        .snaptic-burger-btn[aria-expanded="true"] .line-mid {
            opacity: 0;
            transform: scaleX(0);
        }
        .snaptic-burger-btn[aria-expanded="true"] .line-bot {
            transform: translateY(-5px) rotate(-45deg);
        }
    </style>
    <script id="snaptic-burger-script">
        document.addEventListener('DOMContentLoaded', () => {
            const headerBar = document.querySelector('header > div, nav > div');
            const navLinksContainer = document.querySelector('header nav, nav .hidden.md\\:flex');
            if (!headerBar || !navLinksContainer || document.getElementById('snaptic-burger-btn')) return;

            // Buat tombol burger mewah di bar atas (muncul otomatis di layar HP < 768px)
            const burgerBtn = document.createElement('button');
            burgerBtn.id = 'snaptic-burger-btn';
            burgerBtn.type = 'button';
            burgerBtn.setAttribute('aria-label', 'Buka Menu Navigasi');
            burgerBtn.setAttribute('aria-expanded', 'false');
            burgerBtn.className = 'snaptic-burger-btn items-center justify-center w-10 h-10 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] text-[#141B34] hover:border-[#4E131D]/40 transition-colors cursor-pointer shrink-0';
            burgerBtn.innerHTML = `
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <line class="snaptic-burger-line line-top" x1="3" y1="5" x2="17" y2="5" />
                    <line class="snaptic-burger-line line-mid" x1="3" y1="10" x2="17" y2="10" />
                    <line class="snaptic-burger-line line-bot" x1="3" y1="15" x2="17" y2="15" />
                </svg>
            `;

            // Sisipkan tombol burger di sisi kanan navbar HP
            const rightGroup = headerBar.lastElementChild;
            if (rightGroup && rightGroup !== navLinksContainer) {
                rightGroup.appendChild(burgerBtn);
            } else {
                headerBar.appendChild(burgerBtn);
            }

            // Buat Backdrop & Floating Editorial Drawer dari link yang ada di navbar
            const backdrop = document.createElement('div');
            backdrop.className = 'snaptic-drawer-backdrop';

            const drawer = document.createElement('div');
            drawer.className = 'snaptic-mobile-drawer flex flex-col gap-1.5';

            const links = Array.from(navLinksContainer.querySelectorAll('a'));
            links.forEach(origLink => {
                const clone = origLink.cloneNode(true);
                const isActive = origLink.className.includes('bg-[#F5EFEA]') && !origLink.className.includes('hover:bg-[#F5EFEA]');
                clone.className = isActive
                    ? 'flex items-center justify-between px-4 py-3 rounded-2xl bg-[#F5EFEA] text-[#4E131D] text-sm font-semibold'
                    : 'flex items-center justify-between px-4 py-3 rounded-2xl text-[#36454F] hover:bg-[#F5EFEA]/75 hover:text-[#141B34] text-sm font-medium';
                drawer.appendChild(clone);
            });

            document.body.appendChild(backdrop);
            document.body.appendChild(drawer);

            const toggleDrawer = (forceState) => {
                const nextState = typeof forceState === 'boolean' ? forceState : !drawer.classList.contains('is-open');
                drawer.classList.toggle('is-open', nextState);
                backdrop.classList.toggle('is-open', nextState);
                burgerBtn.setAttribute('aria-expanded', String(nextState));
                document.body.style.overflow = nextState ? 'hidden' : '';
            };

            burgerBtn.addEventListener('click', () => toggleDrawer());
            backdrop.addEventListener('click', () => toggleDrawer(false));
            drawer.querySelectorAll('a').forEach(a => a.addEventListener('click', () => toggleDrawer(false)));
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768 && drawer.classList.contains('is-open')) toggleDrawer(false);
            });
        });
    </script>
<style id="snaptic-glide-style">
        .snaptic-glass-glide {
            position: absolute;
            top: 0;
            left: 0;
            border-radius: 1.65rem;
            background: rgba(78, 19, 29, 0.035);
            box-shadow: inset 0 0 0 1.25px rgba(78, 19, 29, 0.28),
                        0 14px 32px -12px rgba(78, 19, 29, 0.14);
            pointer-events: none;
            opacity: 0;
            z-index: 0;
            will-change: transform, width, height, opacity;
            transition:
                transform 340ms cubic-bezier(0.16, 1, 0.3, 1),
                width 340ms cubic-bezier(0.16, 1, 0.3, 1),
                height 340ms cubic-bezier(0.16, 1, 0.3, 1),
                opacity 220ms ease;
        }
        main .luxury-card:active,
        main .frame-card:active,
        main .admin-photo-card:active {
            transform: scale(0.985) !important;
            transition-duration: 130ms !important;
        }
    </style>
    <script id="snaptic-glide-script">
        document.addEventListener('DOMContentLoaded', () => {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            document.querySelectorAll('main .grid').forEach(grid => {
                // Lewati grid di dalam Hero section atau grid di dalam kartu statistik kecil
                if (grid.querySelector('h1') || grid.closest('.luxury-card')) return;

                const cells = Array.from(grid.children).filter(el =>
                    !el.classList.contains('snaptic-glass-glide') &&
                    (el.classList.contains('luxury-card') ||
                     el.classList.contains('frame-card') ||
                     el.classList.contains('admin-photo-card') ||
                     el.querySelector('.luxury-card, .frame-card, .admin-photo-card'))
                );
                if (cells.length < 2) return;

                if (getComputedStyle(grid).position === 'static') {
                    grid.style.position = 'relative';
                }

                const glass = document.createElement('div');
                glass.setAttribute('aria-hidden', 'true');
                glass.className = 'snaptic-glass-glide';
                grid.appendChild(glass);

                const moveGlassTo = (cell) => {
                    const target = cell.matches('.luxury-card, .frame-card, .admin-photo-card')
                        ? cell
                        : (cell.querySelector('.luxury-card, .frame-card, .admin-photo-card') || cell);
                    const gridRect = grid.getBoundingClientRect();
                    const rect = target.getBoundingClientRect();
                    glass.style.width = `${rect.width + 12}px`;
                    glass.style.height = `${rect.height + 12}px`;
                    glass.style.transform = `translate3d(${rect.left - gridRect.left - 6}px, ${rect.top - gridRect.top - 6}px, 0)`;
                    glass.style.opacity = '1';
                };

                cells.forEach(cell => {
                    cell.style.position = 'relative';
                    cell.style.zIndex = '1';
                    cell.addEventListener('pointerenter', () => moveGlassTo(cell), { passive: true });
                    cell.addEventListener('pointerdown', () => moveGlassTo(cell), { passive: true });
                });

                grid.addEventListener('pointerleave', () => {
                    glass.style.opacity = '0';
                }, { passive: true });
            });
        });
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