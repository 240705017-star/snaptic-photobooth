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
        @view-transition { navigation: auto; }
        header, nav.sticky { view-transition-name: snaptic-navbar; }
        main { view-transition-name: snaptic-main-stage; }
        footer { view-transition-name: snaptic-footer; }
        [data-active-nav="true"] { view-transition-name: snaptic-active-pill; }

        ::view-transition-old(snaptic-navbar),
        ::view-transition-new(snaptic-navbar),
        ::view-transition-old(snaptic-footer),
        ::view-transition-new(snaptic-footer) { animation: none; }
        ::view-transition-group(snaptic-active-pill) {
            animation-duration: 340ms;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }
        ::view-transition-old(snaptic-main-stage) {
            animation: 200ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutForward;
        }
        ::view-transition-new(snaptic-main-stage) {
            animation: 340ms cubic-bezier(0.22, 1, 0.36, 1) both snapticSlideInForward;
        }
        html[data-nav-dir="back"]::view-transition-old(snaptic-main-stage) {
            animation: 200ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutBack;
        }
        html[data-nav-dir="back"]::view-transition-new(snaptic-main-stage) {
            animation: 340ms cubic-bezier(0.22, 1, 0.36, 1) both snapticSlideInBack;
        }

        @keyframes snapticSlideOutForward {
            from { opacity: 1; transform: translate3d(0, 0, 0); }
            to   { opacity: 0; transform: translate3d(-12px, 0, 0); }
        }
        @keyframes snapticSlideInForward {
            from { opacity: 0; transform: translate3d(14px, 0, 0); }
            to   { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes snapticSlideOutBack {
            from { opacity: 1; transform: translate3d(0, 0, 0); }
            to   { opacity: 0; transform: translate3d(12px, 0, 0); }
        }
        @keyframes snapticSlideInBack {
            from { opacity: 0; transform: translate3d(-14px, 0, 0); }
            to   { opacity: 1; transform: translate3d(0, 0, 0); }
        }

        /* Silky Screen Entrance & Exit di Android / iOS / iPad */
        main.snaptic-stage-enter {
            animation: snapticMobileStageIn 360ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        main.snaptic-stage-leave {
            opacity: 0;
            transform: translate3d(-10px, 0, 0);
            transition: opacity 180ms ease-out, transform 180ms cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes snapticMobileStageIn {
            from { opacity: 0; transform: translate3d(0, 12px, 0); }
            to   { opacity: 1; transform: translate3d(0, 0, 0); }
        }

        /* Lightweight Word-by-Word & Scroll Reveal (Zero Layer Bloat) */
        .snaptic-word-inner {
            display: inline-block;
            opacity: 0;
            transform: translate3d(0, 14px, 0);
            transition: transform 560ms cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 480ms cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: calc(var(--w-idx, 0) * 38ms);
        }
        .snaptic-revealed .snaptic-word-inner {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        .snaptic-scroll-fade {
            opacity: 0;
            transform: translate3d(0, 14px, 0);
            transition: transform 540ms cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 460ms cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--fade-delay, 40ms);
        }
        .snaptic-scroll-fade.snaptic-revealed {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        /* Kartu Muncul Berurutan + Respons Sentuhan Instan (Zero 300ms Tap Delay) */
        a, button, .luxury-card, .frame-card, .admin-photo-card {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }
        .snaptic-seq-card {
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translate3d(0, 16px, 0);
            transition: transform 520ms cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 440ms cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.24s ease;
            transition-delay: calc(var(--seq-idx, 0) * 65ms);
        }
        .snaptic-seq-card.snaptic-revealed {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        .snaptic-seq-card:active {
            transform: scale(0.985) !important;
            transition-duration: 110ms !important;
        }

        /* Garis Emas Atas & Gliding Glass Highlight */
        main .snaptic-seq-card::before {
            content: '';
            position: absolute;
            top: 0; left: 14%; right: 14%; height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, transparent, rgba(200, 164, 93, 0.85), rgba(78, 19, 29, 0.85), transparent);
            opacity: 0;
            transform: scaleX(0.4);
            transition: opacity 0.28s ease, transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
            z-index: 2;
        }
        main .snaptic-seq-card:hover::before,
        main .snaptic-seq-card.is-touched::before {
            opacity: 1;
            transform: scaleX(1);
        }
        .snaptic-glass-glide {
            position: absolute;
            top: 0; left: 0;
            border-radius: 1.5rem;
            background: rgba(78, 19, 29, 0.04);
            box-shadow: inset 0 0 0 1.25px rgba(78, 19, 29, 0.3);
            pointer-events: none;
            opacity: 0;
            z-index: 0;
            transition: transform 300ms cubic-bezier(0.22, 1, 0.36, 1),
                        width 300ms cubic-bezier(0.22, 1, 0.36, 1),
                        height 300ms cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 200ms ease;
        }

        /* Grafik & Progress Bar */
        @keyframes snapticBarRise {
            0%   { transform: scaleY(0.04); opacity: 0.3; }
            100% { transform: scaleY(1); opacity: 1; }
        }
        main .snaptic-chart-bar {
            transform-origin: bottom center;
            animation: snapticBarRise 720ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(180ms + (var(--bar-idx, 0) * 65ms));
        }
        main .snaptic-chart-bar-active {
            background: linear-gradient(180deg, #6E1C2B 0%, #4E131D 58%, #340A12 100%) !important;
        }
        .snaptic-chart-stage {
            background-image: repeating-linear-gradient(
                to bottom,
                transparent 0px, transparent 35px,
                rgba(200, 164, 93, 0.14) 35px, rgba(200, 164, 93, 0.14) 36px
            );
            border-radius: 1rem;
        }
        @keyframes snapticProgressFill {
            from { transform: scaleX(0); }
            to   { transform: scaleX(1); }
        }
        main .snaptic-progress-bar {
            transform-origin: left center;
            background: linear-gradient(90deg, #4E131D 0%, #7A2030 78%, #B88E46 100%) !important;
            animation: snapticProgressFill 760ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(240ms + (var(--prog-idx, 0) * 80ms));
        }

        /* Kanvas & Adaptive Viewport (Optimasi GPU Mobile Tanpa Backdrop Blur Berat) */
        html {
            font-size: clamp(14.5px, 0.35vw + 13.5px, 16px);
            -webkit-text-size-adjust: 100%;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }
        body.snaptic-canvas {
            background-color: #F7F3EC;
            overflow-x: hidden;
            width: 100%;
            max-width: 100vw;
        }
        @media (min-width: 1024px) {
            body.snaptic-canvas {
                background-image:
                    radial-gradient(circle at 12% 8%, rgba(255, 255, 255, 0.96) 0%, transparent 42%),
                    radial-gradient(circle at 88% 18%, rgba(200, 164, 93, 0.12) 0%, transparent 46%),
                    radial-gradient(circle at 50% 92%, rgba(235, 227, 215, 0.6) 0%, transparent 56%);
            }
        }
        .luxury-card, .frame-card, .admin-photo-card {
            background: #FFFFFF;
            border: 1px solid #E6DFD5;
            box-shadow: 0 8px 24px -12px rgba(20, 27, 52, 0.08);
        }

        /* Kunci Pill Bar HP (< 768px) */
        @media (max-width: 767px) {
            header, nav.sticky, body > nav {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
                width: 100% !important;
                max-width: 100vw !important;
                box-sizing: border-box !important;
            }
            .snaptic-pill-bar {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                padding: 0.45rem 0.55rem 0.45rem 0.75rem !important;
                gap: 0.5rem !important;
                box-sizing: border-box !important;
                overflow: hidden !important;
            }
            .snaptic-pill-bar > *:not(:first-child):not(#snaptic-burger-btn) {
                display: none !important;
            }
            .snaptic-burger-btn {
                display: inline-flex !important;
                margin-left: auto !important;
                flex-shrink: 0 !important;
            }
            main {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            main h1 {
                font-size: clamp(1.85rem, 7.6vw, 2.4rem) !important;
                line-height: 1.14 !important;
            }
            main h2 {
                font-size: clamp(1.35rem, 5.5vw, 1.8rem) !important;
            }
            .luxury-card, .frame-card, .admin-photo-card {
                border-radius: 1.35rem !important;
            }
        }
        @media (min-width: 768px) {
            .snaptic-burger-btn {
                display: none !important;
            }
        }
        @media (max-width: 1023px) {
            main table {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }

        /* Editorial Burger Drawer (GPU Compositor-Only tanpa Lag Blur di HP) */
        .snaptic-drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(20, 27, 52, 0.44);
            opacity: 0;
            visibility: hidden;
            transition: opacity 220ms cubic-bezier(0.22, 1, 0.36, 1), visibility 220ms ease;
            z-index: 90;
        }
        .snaptic-drawer-backdrop.is-open {
            opacity: 1;
            visibility: visible;
        }
        .snaptic-mobile-drawer {
            position: fixed;
            top: 4.85rem;
            left: 0.75rem;
            right: 0.75rem;
            background: #FFFFFF;
            border: 1px solid #E6DFD5;
            border-radius: 1.65rem;
            padding: 1rem;
            box-shadow: 0 20px 40px -12px rgba(20, 27, 52, 0.22);
            opacity: 0;
            visibility: hidden;
            transform: translate3d(0, -10px, 0) scale(0.98);
            transition: transform 260ms cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 200ms cubic-bezier(0.22, 1, 0.36, 1),
                        visibility 200ms ease;
            z-index: 95;
        }
        .snaptic-mobile-drawer.is-open {
            opacity: 1;
            visibility: visible;
            transform: translate3d(0, 0, 0) scale(1);
        }
        .snaptic-mobile-drawer > * {
            opacity: 0;
            transform: translate3d(-8px, 0, 0);
            transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), opacity 200ms ease;
        }
        .snaptic-mobile-drawer.is-open > * {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        .snaptic-mobile-drawer.is-open > *:nth-child(1) { transition-delay: 25ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(2) { transition-delay: 50ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(3) { transition-delay: 75ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(4) { transition-delay: 100ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(5) { transition-delay: 125ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(6) { transition-delay: 150ms; }
        .snaptic-mobile-drawer.is-open > *:nth-child(7) { transition-delay: 175ms; }

        .snaptic-burger-line {
            transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), opacity 160ms ease;
            transform-origin: center;
        }
        .snaptic-burger-btn[aria-expanded="true"] .line-top { transform: translateY(5px) rotate(45deg); }
        .snaptic-burger-btn[aria-expanded="true"] .line-mid { opacity: 0; transform: scaleX(0); }
        .snaptic-burger-btn[aria-expanded="true"] .line-bot { transform: translateY(-5px) rotate(-45deg); }
    </style>
    <script id="snaptic-nav-direction">
        (function () {
            const routeOrder = [
                '/', '/frames', '/gallery', '/login', '/register',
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
                const mainEl = document.querySelector('main');
                if (mainEl) mainEl.classList.add('snaptic-stage-enter');

                // 1. Rapikan Pill Bar Atas & Buat Floating Burger Drawer
                const topNavWrapper = document.querySelector('header, nav.sticky, body > nav');
                if (topNavWrapper && !document.getElementById('snaptic-burger-btn')) {
                    const pillBar = topNavWrapper.querySelector('div.rounded-full') || topNavWrapper.firstElementChild || topNavWrapper;
                    pillBar.classList.add('snaptic-pill-bar');

                    const brandEl = pillBar.firstElementChild;
                    pillBar.querySelectorAll('a').forEach(link => {
                        if (link.className.includes('bg-[#F5EFEA]') && !link.className.includes('hover:bg-[#F5EFEA]')) {
                            link.setAttribute('data-active-nav', 'true');
                        }
                    });

                    const burgerBtn = document.createElement('button');
                    burgerBtn.id = 'snaptic-burger-btn';
                    burgerBtn.type = 'button';
                    burgerBtn.setAttribute('aria-label', 'Menu Navigasi');
                    burgerBtn.setAttribute('aria-expanded', 'false');
                    burgerBtn.className = 'snaptic-burger-btn items-center justify-center w-9 h-9 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] text-[#141B34] hover:border-[#4E131D]/40 transition-colors cursor-pointer shrink-0';
                    burgerBtn.innerHTML = `
                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <line class="snaptic-burger-line line-top" x1="3" y1="5" x2="17" y2="5" />
                            <line class="snaptic-burger-line line-mid" x1="3" y1="10" x2="17" y2="10" />
                            <line class="snaptic-burger-line line-bot" x1="3" y1="15" x2="17" y2="15" />
                        </svg>
                    `;
                    pillBar.appendChild(burgerBtn);

                    const backdrop = document.createElement('div');
                    backdrop.className = 'snaptic-drawer-backdrop';
                    const drawer = document.createElement('div');
                    drawer.className = 'snaptic-mobile-drawer flex flex-col gap-1.5';

                    const searchScope = topNavWrapper || document.body;
                    const allLinks = Array.from(searchScope.querySelectorAll('a')).filter(a => a !== brandEl && (!brandEl || !brandEl.contains(a)));
                    const isLoggedIn = Boolean(searchScope.querySelector('form[action*="logout"]'));

                    // Ambil hanya menu navigasi inti (tanpa duplikat Bilik Foto / Mulai Foto / Auth)
                    const navCandidates = allLinks.filter(a => {
                        const href = a.getAttribute('href') || '';
                        const label = a.textContent.replace(/\s+/g, ' ').trim().toLowerCase();
                        if (!href || href.startsWith('#')) return false;
                        if (/\/(login|register|logout|photobooth)/i.test(href)) return false;
                        if (/^(masuk|daftar|login|register|bilik foto|\+?\s*mulai foto)$/i.test(label)) return false;
                        return true;
                    });

                    const seenHref = new Set();
                    navCandidates.forEach(origLink => {
                        const href = origLink.getAttribute('href');
                        if (seenHref.has(href)) return;
                        seenHref.add(href);

                        const clone = origLink.cloneNode(true);
                        const isActive = origLink.className.includes('bg-[#F5EFEA]') && !origLink.className.includes('hover:bg-[#F5EFEA]');
                        clone.className = isActive
                            ? 'flex items-center gap-3 px-4 py-3 rounded-2xl bg-[#F5EFEA] text-[#4E131D] text-sm font-semibold'
                            : 'flex items-center gap-3 px-4 py-3 rounded-2xl text-[#36454F] hover:bg-[#F5EFEA]/75 hover:text-[#141B34] text-sm font-medium';
                        drawer.appendChild(clone);
                    });

                    const divider = document.createElement('div');
                    divider.className = 'h-px bg-[#E7E2DA] my-2';
                    drawer.appendChild(divider);

                    if (!isLoggedIn) {
                        // GUEST: Hanya "Masuk" (Primary) & "Daftar" (Secondary)
                        const loginLink = allLinks.find(a => /\/login/i.test(a.getAttribute('href') || ''));
                        const loginBtn = document.createElement('a');
                        loginBtn.href = loginLink ? loginLink.getAttribute('href') : '/login';
                        loginBtn.className = 'flex items-center justify-center gap-2 min-h-[46px] px-5 py-3 rounded-full bg-[#4E131D] text-[#FFF8F0] text-sm font-semibold tracking-wide shadow-[0_10px_24px_-6px_rgba(78,19,29,0.45)] active:scale-[0.98] transition-all';
                        loginBtn.textContent = 'Masuk';
                        drawer.appendChild(loginBtn);

                        const regLink = allLinks.find(a => /\/register/i.test(a.getAttribute('href') || ''));
                        const regBtn = document.createElement('a');
                        regBtn.href = regLink ? regLink.getAttribute('href') : '/register';
                        regBtn.className = 'flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 mt-1.5 rounded-full bg-white border border-[#4E131D]/30 text-[#4E131D] text-sm font-semibold hover:bg-[#F5EFEA] active:scale-[0.98] transition-all';
                        regBtn.textContent = 'Daftar';
                        drawer.appendChild(regBtn);
                    } else {
                        // LOGGED IN: Hanya 1 tombol "Buka Bilik Foto" + "Keluar Akun"
                        const boothLink = allLinks.find(a => /\/photobooth/i.test(a.getAttribute('href') || ''));
                        const boothBtn = document.createElement('a');
                        boothBtn.href = boothLink ? boothLink.getAttribute('href') : '/photobooth';
                        boothBtn.className = 'flex items-center justify-center gap-2 min-h-[46px] px-5 py-3 rounded-full bg-[#4E131D] text-[#FFF8F0] text-sm font-semibold tracking-wide shadow-[0_10px_24px_-6px_rgba(78,19,29,0.45)] active:scale-[0.98] transition-all';
                        boothBtn.innerHTML = `
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                            <span>Buka Bilik Foto</span>
                        `;
                        drawer.appendChild(boothBtn);

                        const logoutForm = searchScope.querySelector('form[action*="logout"]');
                        if (logoutForm) {
                            const logoutBtn = document.createElement('button');
                            logoutBtn.type = 'button';
                            logoutBtn.className = 'w-full flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 mt-1.5 rounded-full bg-white border border-[#E7E2DA] text-[#4E131D] hover:bg-[#F5EFEA] text-sm font-semibold cursor-pointer active:scale-[0.98] transition-all';
                            logoutBtn.innerHTML = `
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                <span>Keluar Akun</span>
                            `;
                            logoutBtn.addEventListener('click', () => {
                                toggleDrawer(false);
                                if (window.__snapticConfirmLogout) { window.__snapticConfirmLogout(logoutForm); } else { logoutForm.submit(); }
                            });
                            drawer.appendChild(logoutBtn);
                        }
                    }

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
                    }, { passive: true });
                }

                // 2. Word-by-Word Reveal Ringan (Zero Clip Bloat)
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
                                    const inner = document.createElement('span');
                                    inner.className = 'snaptic-word-inner';
                                    inner.style.setProperty('--w-idx', String(Math.min(wordCounter++, 16)));
                                    inner.textContent = part;
                                    frag.appendChild(inner);
                                }
                            });
                            node.parentNode.replaceChild(frag, node);
                        } else if (node.nodeType === Node.ELEMENT_NODE && !['BR', 'SVG', 'PATH'].includes(node.tagName)) {
                            Array.from(node.childNodes).forEach(walk);
                        }
                    };
                    walk(heading);
                }

                // 3. Single-Frame Scroll Reveal Observer
                const triggerReveal = (el) => {
                    requestAnimationFrame(() => el.classList.add('snaptic-revealed'));
                };

                const revealObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        triggerReveal(entry.target);
                        revealObserver.unobserve(entry.target);
                    });
                }, { threshold: 0.02, rootMargin: '0px 0px 30px 0px' });

                const registerReveal = (el) => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight && rect.bottom > 0) {
                        triggerReveal(el);
                    } else {
                        revealObserver.observe(el);
                    }
                };

                document.querySelectorAll('main h1, main h2').forEach(h => {
                    prepareWords(h);
                    registerReveal(h);
                });

                document.querySelectorAll('main p, main h3, section > div > span.font-mono').forEach((el, idx) => {
                    if (el.closest('table') || el.closest('form') || el.closest('.snaptic-seq-card')) return;
                    if (el.textContent.trim().length < 3) return;
                    el.classList.add('snaptic-scroll-fade');
                    el.style.setProperty('--fade-delay', `${Math.min((idx % 3) * 55, 165)}ms`);
                    registerReveal(el);
                });

                const cards = Array.from(document.querySelectorAll('main .luxury-card, main .frame-card, main .admin-photo-card'));
                cards.forEach((card, idx) => {
                    card.style.setProperty('--seq-idx', String(idx % 4));
                    card.classList.add('snaptic-seq-card');
                    registerReveal(card);
                });

                // 4. Gliding Glass Highlight (Desktop + Touch dengan Offset Cache)
                document.querySelectorAll('main .grid').forEach(grid => {
                    if (grid.querySelector('h1') || grid.closest('.luxury-card')) return;
                    const cells = Array.from(grid.children).filter(el =>
                        !el.classList.contains('snaptic-glass-glide') &&
                        (el.classList.contains('luxury-card') ||
                         el.classList.contains('frame-card') ||
                         el.classList.contains('admin-photo-card') ||
                         el.querySelector('.luxury-card, .frame-card, .admin-photo-card'))
                    );
                    if (cells.length < 2) return;
                    if (getComputedStyle(grid).position === 'static') grid.style.position = 'relative';

                    const glass = document.createElement('div');
                    glass.setAttribute('aria-hidden', 'true');
                    glass.className = 'snaptic-glass-glide';
                    grid.appendChild(glass);

                    const moveGlassTo = (cell) => {
                        const target = cell.matches('.luxury-card, .frame-card, .admin-photo-card')
                            ? cell
                            : (cell.querySelector('.luxury-card, .frame-card, .admin-photo-card') || cell);
                        glass.style.width = `${target.offsetWidth + 10}px`;
                        glass.style.height = `${target.offsetHeight + 10}px`;
                        glass.style.transform = `translate3d(${target.offsetLeft - 5}px, ${target.offsetTop - 5}px, 0)`;
                        glass.style.opacity = '1';
                    };

                    cells.forEach(cell => {
                        cell.style.position = 'relative';
                        cell.style.zIndex = '1';
                        cell.addEventListener('pointerenter', () => moveGlassTo(cell), { passive: true });
                        cell.addEventListener('touchstart', () => moveGlassTo(cell), { passive: true });
                    });

                    grid.addEventListener('pointerleave', () => { glass.style.opacity = '0'; }, { passive: true });
                });

                // 5. Batang Grafik & Progress Bar
                const chartBars = Array.from(document.querySelectorAll('main [style*="height:"]')).filter(el => {
                    const st = el.getAttribute('style') || '';
                    return /height:\s*[\d.]+(%|px)/i.test(st) && (el.className.includes('bg-[#4E131D]') || el.className.includes('bg-[#E7E2DA]') || el.className.includes('rounded-'));
                });
                chartBars.forEach((bar, idx) => {
                    bar.style.setProperty('--bar-idx', String(idx));
                    bar.classList.add('snaptic-chart-bar');
                    if (bar.className.includes('bg-[#4E131D]')) bar.classList.add('snaptic-chart-bar-active');
                    const stage = bar.closest('.grid');
                    if (stage && !stage.classList.contains('snaptic-chart-stage')) stage.classList.add('snaptic-chart-stage');
                });

                const progBars = Array.from(document.querySelectorAll('main [style*="width:"]')).filter(el => {
                    const st = el.getAttribute('style') || '';
                    return /width:\s*[\d.]+%/i.test(st) && el.className.includes('bg-[#4E131D]');
                });
                progBars.forEach((prog, idx) => {
                    prog.style.setProperty('--prog-idx', String(idx));
                    prog.classList.add('snaptic-progress-bar');
                });

                // 6. Smooth Count-Up
                document.querySelectorAll('main .luxury-card p, main .luxury-card div, main .luxury-card span').forEach(el => {
                    if (el.children.length > 0) return;
                    const raw = el.textContent.trim();
                    if (!/^\d{1,5}$/.test(raw)) return;
                    const target = parseInt(raw, 10);
                    if (target <= 0) return;
                    const padLen = raw.length > 1 && raw.startsWith('0') ? raw.length : 0;
                    const duration = 760;
                    const start = performance.now();
                    const tick = (now) => {
                        const t = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - t, 3);
                        const val = Math.round(eased * target);
                        el.textContent = padLen ? String(val).padStart(padLen, '0') : String(val);
                        if (t < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                });

                // 7. Smooth Exit Transition Fallback
                if (!('onpageswap' in window) && mainEl) {
                    document.querySelectorAll('a[href]').forEach(link => {
                        link.addEventListener('click', (e) => {
                            const href = link.getAttribute('href');
                            if (!href || href.startsWith('#') || link.target === '_blank' || e.metaKey || e.ctrlKey) return;
                            if (link.origin === window.location.origin && link.pathname !== window.location.pathname) {
                                mainEl.classList.add('snaptic-stage-leave');
                            }
                        });
                    });
                }
            });
        })();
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
                <a href="{{ route('pricing') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-150 {{ request()->routeIs('pricing') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:bg-[#F5EFEA]/70 hover:text-[#141B34]' }}">
                    <span>@if(auth()->check() && auth()->user()->isPro()) &#9733; Pro Aktif @else Paket Pro @endif</span>
                </a>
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
    <footer class="snaptic-pro-footer relative mt-16 overflow-hidden border-t border-[#E6DFD5] bg-[#FDFBF8]">
        <!-- Aksen Garis Atas Emas - Burgundy -->
        <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-[#4E131D]/60 to-transparent"></div>

        <div class="relative z-10 max-w-6xl mx-auto px-5 sm:px-6 pt-12 pb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 pb-10">
                <!-- Kolom 1: Brand & Spesifikasi (Lebar 5 kolom di desktop) -->
                <div class="space-y-4 lg:col-span-5 lg:pr-8">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group shrink-0">
                        <span class="w-9 h-9 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#FFFFFF]/25 group-hover:bg-[#3A0D15] transition-colors duration-150">
                            <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF]" />
                        </span>
                        <span class="flex items-baseline gap-2">
                            <span class="font-serif italic text-2xl font-medium tracking-tight text-[#141B34]">Snaptic</span>
                            <span class="font-mono text-[9px] uppercase tracking-[0.28em] text-[#4E131D] font-semibold">Studio</span>
                        </span>
                    </a>
                    <p class="text-[13px] leading-relaxed text-[#36454F] max-w-sm">
                        Bilik foto digital berestetika editorial dengan hasil <em>Twin Strip HD</em>, 8 filter sinematik, Live Photo Motion, dan unduhan QR instan.
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full border border-[#E6DFD5] bg-[#FFFFFF] font-mono text-[10px] tracking-wide text-[#36454F]">
                            1200 &times; 1750 HD
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full border border-[#E6DFD5] bg-[#FFFFFF] font-mono text-[10px] tracking-wide text-[#36454F]">
                            Live Motion &amp; QR
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border border-[#E6DFD5] bg-[#FFFFFF] font-mono text-[10px] tracking-wide text-[#36454F]">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Online
                        </span>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi -->
                <div class="lg:col-span-2">
                    <h4 class="text-[11px] font-mono uppercase tracking-[0.22em] text-[#4E131D] font-semibold mb-4">
                        {{ request()->is('admin*') ? 'Admin' : 'Navigasi' }}
                    </h4>
                    <ul class="space-y-2.5 text-[13.5px] text-[#36454F]">
                        @if(request()->is('admin*'))
                            <li><a href="{{ url('/admin/dashboard') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Dashboard</a></li>
                            <li><a href="{{ url('/admin/frames') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Kelola Frame</a></li>
                            <li><a href="{{ url('/admin/users') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Pengguna</a></li>
                        @else
                            <li><a href="{{ url('/') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Beranda</a></li>
                            <li><a href="{{ auth()->check() ? route('frames.index') : url('/#katalog') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Katalog Frame</a></li>
                            <li><a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Bilik Foto</a></li>
                            <li><a href="{{ auth()->check() ? route('gallery.index') : route('login') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Galeri Saya</a></li>
                            <li><a href="{{ route('pricing') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Paket Pro</a></li>
                        @endif
                    </ul>
                </div>

                <!-- Kolom 3: Akun -->
                <div class="lg:col-span-2">
                    <h4 class="text-[11px] font-mono uppercase tracking-[0.22em] text-[#4E131D] font-semibold mb-4">Akun</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-[#36454F]">
                        @auth
                            @if(request()->is('admin*'))
                                <li><a href="{{ url('/') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Lihat Situs User</a></li>
                            @elseif(auth()->user()->is_admin ?? (auth()->user()->role ?? '') === 'admin')
                                <li><a href="{{ url('/admin/dashboard') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Dashboard Admin</a></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150 cursor-pointer">Keluar Akun</button>
                                </form>
                            </li>
                        @else
                            <li><a href="{{ route('login') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Daftar Akun</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Kolom 4: Legal & Privasi -->
                <div class="lg:col-span-3">
                    <h4 class="text-[11px] font-mono uppercase tracking-[0.22em] text-[#4E131D] font-semibold mb-4">Legal &amp; Privasi</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-[#36454F]">
                        <li><a href="/privacy" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Kebijakan Privasi</a></li>
                        <li><a href="/security" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Keamanan &amp; Ketentuan</a></li>
                    </ul>
                </div>
            </div>

            <!-- Baris Bawah -->
            <div class="pt-6 border-t border-[#E6DFD5] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#36454F]/85">
                <span class="font-mono text-[11px] tracking-wide">&copy; {{ date('Y') }} Snaptic Studio &bull; Maison de Photographie</span>
                <div class="flex items-center gap-4 text-[12px]">
                    <a href="/privacy" class="hover:text-[#4E131D] transition-colors">Privasi</a>
                    <span class="text-[#C8A45D]">&bull;</span>
                    <a href="/security" class="hover:text-[#4E131D] transition-colors">Keamanan</a>
                </div>
            </div>
        </div>

        <!-- Editorial Watermark Wordmark Halus di Latar Paling Bawah -->
        <div aria-hidden="true" class="pointer-events-none select-none overflow-hidden flex justify-center -mt-3 -mb-5 sm:-mb-7">
            <span class="font-serif italic text-[4.5rem] sm:text-[7rem] md:text-[8.5rem] leading-none tracking-tight text-[#4E131D]/[0.045] whitespace-nowrap">
                Snaptic Studio
            </span>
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

<!-- Modal Konfirmasi Logout -->
<div id="logoutConfirmModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-[#141B34]/50 backdrop-blur-xs p-4">
    <div class="bg-[#FDFBF8] border border-[#E7E2DA] rounded-3xl max-w-sm w-full p-7 shadow-2xl text-center">
        <div class="w-12 h-12 rounded-full bg-[#4E131D]/10 text-[#4E131D] flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold text-[#141B34]">Keluar dari Akun?</h3>
        <p class="text-xs text-[#36454F] mt-2 leading-relaxed">
            Apakah kamu yakin ingin keluar dari sesi <strong class="text-[#141B34]">Snaptic Studio</strong>?
        </p>
        <div class="flex items-center justify-center gap-3 mt-6">
            <button type="button" id="cancelLogoutBtn"
                    class="px-5 py-2.5 rounded-full bg-white border border-[#E7E2DA] text-xs font-semibold text-[#141B34] hover:border-[#4E131D] transition cursor-pointer">
                Batal
            </button>
            <button type="button" id="confirmLogoutBtn"
                    class="px-5 py-2.5 rounded-full bg-[#4E131D] text-white text-xs font-semibold hover:bg-[#3A0D15] transition cursor-pointer">
                Ya, Keluar
            </button>
        </div>
    </div>
</div>
<script>
    (function () {
        let pendingLogoutForm = null;
        const modal = document.getElementById('logoutConfirmModal');
        const openModal = (form) => {
            pendingLogoutForm = form;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };
        const closeModal = () => {
            pendingLogoutForm = null;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (form && form.matches('form[action*="logout"]') && !form.dataset.logoutConfirmed) {
                e.preventDefault();
                openModal(form);
            }
        }, true);

        // Tangani juga tombol logout di drawer mobile yang memanggil logoutForm.submit()
        window.__snapticConfirmLogout = openModal;

        document.getElementById('cancelLogoutBtn')?.addEventListener('click', closeModal);
        modal?.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        document.getElementById('confirmLogoutBtn')?.addEventListener('click', function () {
            if (pendingLogoutForm) {
                pendingLogoutForm.dataset.logoutConfirmed = '1';
                pendingLogoutForm.submit();
            }
        });
    })();
</script>
</body>
</html>