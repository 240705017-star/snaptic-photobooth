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
                                logoutForm.submit();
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