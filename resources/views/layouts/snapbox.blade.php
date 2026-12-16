<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Snaptic — Editorial Photobooth Studio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,500&family=JetBrains+Mono:wght@400;500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --bg-ivory: #F7F3EC;
            --surface-sand: #FFF8F0;
            --ink-primary: #141B34;
            --accent-burgundy: #4E131D;
            --accent-burgundy-hover: #3A0D15;
            --text-muted: #36454F;
            --border-sand: #E7E2DA;
        }
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 18% 12%, rgba(255, 255, 255, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 82% 38%, rgba(235, 227, 215, 0.55) 0%, transparent 50%),
                radial-gradient(circle at 50% 85%, rgba(235, 227, 215, 0.5) 0%, transparent 55%);
            color: var(--ink-primary);
            overflow-x: hidden;
        }
        .luxury-card {
            background: #FFFFFF;
            border: 1px solid var(--border-sand);
            box-shadow: 0 10px 28px -14px rgba(20, 27, 52, 0.08);
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .luxury-card:hover {
            border-color: rgba(78, 19, 29, 0.35);
            box-shadow: 0 18px 36px -14px rgba(78, 19, 29, 0.12);
        }
        .btn-burgundy {
            background-color: var(--accent-burgundy);
            color: #FFFFFF;
            box-shadow: 0 8px 20px -6px rgba(78, 19, 29, 0.35);
            transition: background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-burgundy:hover {
            background-color: var(--accent-burgundy-hover);
            box-shadow: 0 12px 24px -6px rgba(78, 19, 29, 0.45);
        }
        .snaptic-navbar-shadow { box-shadow: 0 6px 20px -6px rgba(20, 27, 52, 0.08); }
        .snaptic-card-shadow { box-shadow: 0 6px 18px -6px rgba(20, 27, 52, 0.07); }
        .snaptic-cta-shadow { box-shadow: 0 8px 20px rgba(78, 19, 29, 0.25); }
        
            .snaptic-logo-spin, header a.group svg, footer .group svg {
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            transform-origin: center;
        }
        .group:hover .snaptic-logo-spin, header a.group:hover svg, footer .group:hover svg {
            transform: rotate(180deg);
        }
        .group:active .snaptic-logo-spin, header a.group:active svg, footer .group:active svg {
            transform: rotate(360deg) scale(0.92);
            transition-duration: 0.25s;
        }
    </style>
    @stack('styles')
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin><link rel="preconnect" href="https://unpkg.com" crossorigin>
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
<body class="snaptic-canvas min-h-screen flex flex-col antialiased selection:bg-[#4E131D] selection:text-[#F8F8F6] overflow-x-hidden">

    <!-- Floating Editorial Pill Navbar -->
    <header class="sticky top-0 z-50 pt-3.5 px-4 sm:px-6 pointer-events-none">
        <div class="max-w-7xl mx-auto h-16 px-4 sm:px-6 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] snaptic-navbar-shadow flex items-center justify-between gap-4 pointer-events-auto">
            <!-- Brand -->
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group shrink-0">
                <span class="w-9 h-9 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#FFFFFF]/25 group-hover:bg-[#3A0D15] transition-colors duration-150">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF]" />
                </span>
                <span class="flex items-baseline gap-2">
                    <span class="font-serif italic text-2xl font-medium tracking-tight text-[#141B34]">Snaptic</span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.28em] text-[#4E131D] font-semibold hidden sm:inline">Studio</span>
                </span>
            </a>

            <!-- Menu Utama dengan Gliding Hover Pill (Motion Layout) -->
            <nav id="snaptic-nav-list" class="relative hidden md:flex items-center gap-1 text-[14px] font-medium">
                <a href="{{ url('/') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-150 {{ request()->is('/') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:bg-[#F5EFEA]/70 hover:text-[#141B34]' }}">
                    <x-snaptic-icon name="home" class="w-4 h-4 {{ request()->is('/') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Beranda</span>
                </a>

                <a href="{{ auth()->check() ? route('frames.index') : url('/#katalog') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-150 {{ request()->routeIs('frames.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:bg-[#F5EFEA]/70 hover:text-[#141B34]' }}">
                    <x-snaptic-icon name="frames" class="w-4 h-4 {{ request()->routeIs('frames.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Katalog Frame</span>
                </a>

                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-150 {{ request()->routeIs('photobooth.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:bg-[#F5EFEA]/70 hover:text-[#141B34]' }}">
                    <x-snaptic-icon name="camera" class="w-4 h-4 {{ request()->routeIs('photobooth.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Bilik Foto</span>
                </a>

                @auth
                    <a href="{{ route('gallery.index') }}" data-nav-item
                       class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-150 {{ request()->routeIs('gallery.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:bg-[#F5EFEA]/70 hover:text-[#141B34]' }}">
                        <x-snaptic-icon name="gallery" class="w-4 h-4 {{ request()->routeIs('gallery.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                        <span>Galeri Saya</span>
                    </a>
                @endauth
            </nav>

            <!-- CTA & Profil -->
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 rounded-full bg-[#4E131D] text-[#FFFFFF] text-[13px] font-medium hover:bg-[#3A0D15] snaptic-cta-shadow">
                    <x-snaptic-icon name="plus" class="w-3.5 h-3.5 text-[#FFFFFF]" />
                    <span>Mulai Foto</span>
                </a>

                @auth
                    @php
                        $initials = collect(explode(' ', trim(auth()->user()->name ?? 'U')))
                            ->filter()
                            ->map(fn($w) => strtoupper(mb_substr($w, 0, 1)))
                            ->take(2)
                            ->implode('');
                    @endphp
                    <div class="relative group">
                        <button type="button" class="inline-flex items-center gap-2 p-1 pr-3 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] group-hover:border-[#4E131D]/40 transition-colors cursor-pointer">
                            <span class="w-7 h-7 rounded-full bg-[#141B34] text-[#FFFFFF] font-mono text-[10px] font-semibold flex items-center justify-center ring-1 ring-[#FFFFFF]/25">{{ $initials ?: 'U' }}</span>
                            <span class="text-xs font-medium text-[#36454F] group-hover:bg-[#F5EFEA]/70 hover:text-[#141B34] max-w-[90px] truncate hidden sm:inline transition-colors">{{ auth()->user()->name }}</span>
                            <svg class="w-3.5 h-3.5 text-[#36454F] group-hover:text-[#4E131D] group-hover:rotate-180 transition-transform duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                        <div class="absolute right-0 top-full pt-2 w-52 opacity-0 invisible translate-y-1 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 transition-all duration-150 z-50">
                            <div class="p-2 rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_14px_34px_rgba(20,27,52,0.12)]">
                                <div class="px-3 py-2 border-b border-[#E7E2DA]/70 mb-1.5">
                                    <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#4E131D]">Akun Studio</p>
                                    <p class="text-xs font-semibold text-[#141B34] truncate mt-0.5">{{ auth()->user()->name }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-[#4E131D] hover:bg-[#4E131D] hover:text-[#FFFFFF] transition-colors cursor-pointer">
                                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                                        <span>Keluar Akun</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-full bg-[#F5EFEA] text-[#36454F] text-[13px] font-medium hover:bg-[#F5EFEA]/70 hover:text-[#141B34] hover:bg-[#F7E7CE] transition-colors">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-6 mt-6">
                <div class="bg-[#FFF8F0] border border-[#9E7B36] text-[#141B34] px-4 py-3 rounded-2xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#E7E2DA] bg-[#FFF8F0]/55 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3 group cursor-pointer">
                <span class="w-8 h-8 rounded-full bg-[#4E131D] text-[#FFFFFF] ring-1 ring-[#FFFFFF]/25 flex items-center justify-center">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                </span>
                <div>
                    <span class="font-serif italic text-xl text-[#141B34]">Snaptic</span>
                    <span class="font-mono text-[10px] text-[#36454F] tracking-[0.22em] uppercase ml-2">Photobooth Studio</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-[#36454F]">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-[#4E131D]">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-[#4E131D]">&bull;</span>
                <span>&copy; {{ date('Y') }} Snaptic Studio</span>
            </div>
        </div>
    </footer>

    
    @stack('scripts')    <style id="snaptic-light-motion">
        .snaptic-word-mask { display: inline-block; overflow: hidden; vertical-align: bottom; padding-bottom: 0.08em; margin-bottom: -0.08em; }
        .snaptic-word { display: inline-block; will-change: transform, opacity; }
        .luxury-card, .frame-card {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.24s ease, box-shadow 0.24s ease;
            will-change: transform;
        }
        .luxury-card:hover, .frame-card:hover {
            transform: translate3d(0, -4px, 0);
        }
        main a:active, main button:active, main summary:active, .luxury-card:active, .frame-card:active {
            transform: scale(0.975);
            transition-duration: 0.12s;
        }
        .snaptic-glass-glide {
            position: absolute;
            top: 0;
            left: 0;
            border-radius: 1.5rem;
            background: rgba(78, 19, 29, 0.045);
            box-shadow: inset 0 0 0 1px rgba(78, 19, 29, 0.22), 0 12px 28px -10px rgba(78, 19, 29, 0.10);
            pointer-events: none;
            opacity: 0;
            z-index: 0;
            will-change: transform, width, height, opacity;
            transition:
                transform 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                width 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                height 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.22s ease;
        }
        .snaptic-click-ripple {
            position: fixed;
            width: 26px;
            height: 26px;
            margin-left: -13px;
            margin-top: -13px;
            border-radius: 9999px;
            border: 1.5px solid rgba(78, 19, 29, 0.55);
            background: radial-gradient(circle, rgba(200, 164, 93, 0.28) 0%, transparent 70%);
            pointer-events: none;
            z-index: 9998;
            will-change: transform, opacity;
        }
            .snaptic-logo-spin, header a.group svg, footer .group svg {
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            transform-origin: center;
        }
        .group:hover .snaptic-logo-spin, header a.group:hover svg, footer .group:hover svg {
            transform: rotate(180deg);
        }
        .group:active .snaptic-logo-spin, header a.group:active svg, footer .group:active svg {
            transform: rotate(360deg) scale(0.92);
            transition-duration: 0.25s;
        }
    </style>
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            // 1. Judul h1 & h2 muncul per kata (super ringan, 0 KB library)
            function splitHeadingWords(el) {
                if (el.dataset.wordsSplit) return;
                el.dataset.wordsSplit = '1';
                const wrapTextNode = (node) => {
                    const text = node.nodeValue;
                    if (!text || !text.trim()) return;
                    const frag = document.createDocumentFragment();
                    text.split(/(\s+)/).forEach(part => {
                        if (!part) return;
                        if (/^\s+$/.test(part)) {
                            frag.appendChild(document.createTextNode(part));
                        } else {
                            const mask = document.createElement('span');
                            mask.className = 'snaptic-word-mask';
                            const word = document.createElement('span');
                            word.className = 'snaptic-word';
                            word.style.opacity = '0';
                            word.textContent = part;
                            mask.appendChild(word);
                            frag.appendChild(mask);
                        }
                    });
                    node.parentNode.replaceChild(frag, node);
                };
                const walk = (node) => {
                    if (node.nodeType === Node.TEXT_NODE) wrapTextNode(node);
                    else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') Array.from(node.childNodes).forEach(walk);
                };
                walk(el);
            }

            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    const target = entry.target;
                    io.unobserve(target);

                    if (target.matches('h1, h2')) {
                        target.querySelectorAll('.snaptic-word').forEach((w, idx) => {
                            w.animate([
                                { transform: 'translate3d(0, 115%, 0)', opacity: 0 },
                                { transform: 'translate3d(0, 0, 0)', opacity: 1 }
                            ], {
                                duration: 640,
                                delay: idx * 48,
                                easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                                fill: 'forwards'
                            });
                        });
                    } else {
                        const delay = Number(target.dataset.staggerDelay || 0);
                        target.animate([
                            { transform: 'translate3d(0, 20px, 0) scale(0.98)', opacity: 0 },
                            { transform: 'translate3d(0, 0, 0) scale(1)', opacity: 1 }
                        ], {
                            duration: 520,
                            delay: delay,
                            easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                            fill: 'forwards'
                        });
                    }
                });
            }, { threshold: 0.12 });

            document.querySelectorAll('main h1, main h2').forEach(h => {
                splitHeadingWords(h);
                io.observe(h);
            });

            // 2. Bayangan kaca meluncur HANYA di grid kartu (bukan Hero section)
            document.querySelectorAll('#katalog .grid, #pengalaman .grid, main .grid').forEach(grid => {
                // Lewati grid milik Hero section (yang punya h1) atau grid statistik kecil
                if (grid.querySelector('h1') || grid.closest('.lg\\:col-span-7')) return;

                const cells = Array.from(grid.children).filter(el =>
                    !el.classList.contains('snaptic-glass-glide') &&
                    (el.classList.contains('luxury-card') || el.classList.contains('frame-card') || el.querySelector('.luxury-card, .frame-card') || grid.closest('#katalog, #pengalaman'))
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
                    glass.style.width = `${cell.offsetWidth + 12}px`;
                    glass.style.height = `${cell.offsetHeight + 12}px`;
                    glass.style.transform = `translate3d(${cell.offsetLeft - 6}px, ${cell.offsetTop - 6}px, 0)`;
                    glass.style.opacity = '1';
                };

                cells.forEach((cell, i) => {
                    cell.style.position = 'relative';
                    cell.style.zIndex = '1';
                    cell.style.opacity = '0';
                    cell.dataset.staggerDelay = String((i % 4) * 80);
                    io.observe(cell);

                    cell.addEventListener('pointerenter', () => moveGlassTo(cell), { passive: true });
                    cell.addEventListener('pointerdown', () => moveGlassTo(cell), { passive: true });
                });

                grid.addEventListener('pointerleave', () => {
                    glass.style.opacity = '0';
                }, { passive: true });
            });

            // 3. Klik ripple ringan di area konten (bukan navbar atas)
            document.addEventListener('pointerdown', function (e) {
                if (e.target.closest('header')) return;
                const ripple = document.createElement('span');
                ripple.className = 'snaptic-click-ripple';
                ripple.style.left = e.clientX + 'px';
                ripple.style.top = e.clientY + 'px';
                document.body.appendChild(ripple);
                const anim = ripple.animate([
                    { transform: 'scale(0.35)', opacity: 0.85 },
                    { transform: 'scale(2.4)', opacity: 0 }
                ], { duration: 420, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' });
                anim.onfinish = () => ripple.remove();
            }, { passive: true });
        });
    </script>
</body>
</html>