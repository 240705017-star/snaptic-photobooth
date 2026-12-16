<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun — Snaptic Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
            box-shadow: inset 0 0 90px rgba(20, 27, 52, 0.045);
        }
        .snaptic-cta-shadow {
            box-shadow: 0 4px 14px rgba(78, 19, 29, 0.22);
            transition: background-color 0.18s ease, box-shadow 0.18s ease;
        }
        .snaptic-cta-shadow:hover {
            box-shadow: 0 6px 18px rgba(78, 19, 29, 0.28);
        }
        @keyframes snapticCleanEnter {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .snaptic-auth-enter {
            animation: snapticCleanEnter 0.24s ease-out both;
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
<style id="snaptic-auth-loading">
        #snaptic-top-loader {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #4E131D 0%, #8E2436 55%, #C8A45D 100%);
            transform: scaleX(0);
            transform-origin: left center;
            opacity: 0;
            z-index: 9999;
            pointer-events: none;
            transition: opacity 180ms ease;
        }
        #snaptic-top-loader.is-active {
            opacity: 1;
            animation: snapticTopProgress 2.2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes snapticTopProgress {
            0%   { transform: scaleX(0.06); }
            35%  { transform: scaleX(0.58); }
            75%  { transform: scaleX(0.84); }
            100% { transform: scaleX(0.94); }
        }
        .snaptic-btn-spinner {
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255, 248, 240, 0.32);
            border-top-color: #FFF8F0;
            border-radius: 9999px;
            animation: snapticSpin 650ms linear infinite;
            flex-shrink: 0;
        }
        @keyframes snapticSpin {
            to { transform: rotate(360deg); }
        }
    </style>
    <script id="snaptic-auth-loading-script">
        document.addEventListener('DOMContentLoaded', () => {
            if (!document.getElementById('snaptic-top-loader')) {
                const loader = document.createElement('div');
                loader.id = 'snaptic-top-loader';
                loader.setAttribute('aria-hidden', 'true');
                document.body.appendChild(loader);
            }

            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (!submitBtn) return;

                if (!submitBtn.dataset.origHtml) {
                    submitBtn.dataset.origHtml = submitBtn.innerHTML;
                }

                form.addEventListener('submit', (e) => {
                    if (submitBtn.dataset.submitting === '1') {
                        e.preventDefault();
                        return;
                    }
                    if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                        return;
                    }

                    submitBtn.dataset.submitting = '1';
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.92';
                    submitBtn.style.cursor = 'wait';

                    const isRegister = /register|daftar/i.test(form.getAttribute('action') || submitBtn.textContent);
                    const loadingLabel = isRegister ? 'Mendaftarkan Akun...' : 'Memverifikasi...';

                    submitBtn.innerHTML = `
                        <span class="inline-flex items-center justify-center gap-2.5">
                            <span class="snaptic-btn-spinner" aria-hidden="true"></span>
                            <span>${loadingLabel}</span>
                        </span>
                    `;

                    const topLoader = document.getElementById('snaptic-top-loader');
                    if (topLoader) {
                        topLoader.classList.remove('is-active');
                        void topLoader.offsetWidth;
                        topLoader.classList.add('is-active');
                    }
                });
            });

            window.addEventListener('pageshow', () => {
                const topLoader = document.getElementById('snaptic-top-loader');
                if (topLoader) topLoader.classList.remove('is-active');
                document.querySelectorAll('form button[type="submit"]').forEach(btn => {
                    if (btn.dataset.origHtml) {
                        btn.innerHTML = btn.dataset.origHtml;
                        btn.disabled = false;
                        btn.dataset.submitting = '0';
                        btn.style.opacity = '';
                        btn.style.cursor = '';
                    }
                });
            });
        });
    </script>
</head>
<body class="snaptic-canvas min-h-screen text-[#36454F] font-sans antialiased flex flex-col">

    <!-- Top Back Navigation (Sejajar lurus max-w-6xl dengan konten di bawah) -->
    <div class="w-full max-w-6xl mx-auto px-6 pt-7">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-[0.2em] text-[#36454F] hover:text-[#4E131D] transition-colors">
            <span>&larr;</span>
            <span>Beranda</span>
        </a>
    </div>

    <!-- Main Split Editorial Container -->
    <main class="snaptic-auth-enter flex-1 w-full max-w-6xl mx-auto px-6 py-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

        <!-- Left Editorial Showcase -->
        <div class="lg:col-span-6 flex flex-col items-center text-center">
            <!-- Dual Strip Preview Card -->
            <div class="relative w-72 sm:w-80 h-72 mb-8 flex items-center justify-center">
                <!-- Back Oxblood Strip -->
                <div class="w-36 sm:w-40 rounded-2xl bg-[#4E131D] p-3 border border-[#C8A45D]/40 shadow-[0_18px_36px_-10px_rgba(78,19,29,0.35)] -rotate-6 -translate-x-8 translate-y-2">
                    <div class="flex items-center justify-between font-mono text-[7px] tracking-widest text-[#FFF8F0]/75 mb-2">
                        <span>VELVET 01</span>
                        <span>24</span>
                    </div>
                    <div class="space-y-2">
                        <div class="h-14 rounded-lg bg-[#3A0D15] border border-[#C8A45D]/20 flex items-end p-1.5 font-serif italic text-[9px] text-[#FFF8F0]/60">I</div>
                        <div class="h-14 rounded-lg bg-[#3A0D15] border border-[#C8A45D]/20 flex items-end p-1.5 font-serif italic text-[9px] text-[#FFF8F0]/60">II</div>
                        <div class="h-14 rounded-lg bg-[#3A0D15] border border-[#C8A45D]/20 flex items-end p-1.5 font-serif italic text-[9px] text-[#FFF8F0]/60">III</div>
                    </div>
                    <div class="mt-2.5 flex items-center justify-between font-mono text-[7px] tracking-[0.22em] text-[#FFFFFF]">
                        <span>SNAPTIC</span>
                        <span>2026</span>
                    </div>
                </div>

                <!-- Front Pure White Archival Strip -->
                <div class="w-36 sm:w-40 rounded-2xl bg-[#FFFFFF] p-3 border border-[#E7E2DA] shadow-[0_18px_36px_-10px_rgba(20,27,52,0.14)] rotate-6 translate-x-8 -translate-y-1">
                    <div class="flex items-center justify-between font-mono text-[7px] tracking-widest text-[#36454F]/70 mb-2">
                        <span>ARCHIVAL</span>
                        <span>12.26</span>
                    </div>
                    <div class="space-y-2">
                        <div class="h-14 rounded-lg bg-[#F7F3EC] border border-[#E7E2DA] flex items-end p-1.5 font-serif italic text-[9px] text-[#36454F]/60">I</div>
                        <div class="h-14 rounded-lg bg-[#F7F3EC] border border-[#E7E2DA] flex items-end p-1.5 font-serif italic text-[9px] text-[#36454F]/60">II</div>
                        <div class="h-14 rounded-lg bg-[#F7F3EC] border border-[#E7E2DA] flex items-end p-1.5 font-serif italic text-[9px] text-[#36454F]/60">III</div>
                    </div>
                    <div class="mt-2.5 flex items-center justify-between font-mono text-[7px] tracking-[0.22em] text-[#141B34] font-semibold">
                        <span>SNAPTIC</span>
                        <span>STUDIO</span>
                    </div>
                </div>
            </div>

            <h1 class="font-serif text-3xl sm:text-4xl font-medium tracking-tight text-[#141B34] leading-tight">
                Abadikan momen,<br>
                <span class="italic font-normal text-[#4E131D]">dalam bingkai.</span>
            </h1>
            <p class="mt-3 text-sm text-[#36454F] max-w-sm leading-relaxed">
                Buat akun gratis untuk menyimpan semua cetakan foto strip HD dan Live Motion ke galeri pribadimu.
            </p>
        </div>

        <!-- Right Pure White Editorial Register Card -->
        <div class="lg:col-span-6 flex justify-center">
            <div class="w-full max-w-md rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] p-7 sm:p-9 shadow-[0_14px_36px_-8px_rgba(20,27,52,0.1),0_4px_12px_rgba(78,19,29,0.04)]">

                <!-- Brand Header (Consistent with Navbar & Login) -->
                <div class="flex items-center justify-between mb-6">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 group">
                        <span class="w-8 h-8 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#FFFFFF]/25 group-hover:bg-[#3A0D15] transition-colors">
                            <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF] snaptic-logo-spin" />
                        </span>
                        <span class="flex items-baseline gap-1.5">
                            <span class="font-serif italic text-xl font-medium tracking-tight text-[#141B34]">Snaptic</span>
                            <span class="font-mono text-[8px] uppercase tracking-[0.26em] text-[#4E131D] font-semibold">Studio</span>
                        </span>
                    </a>

                    <span class="px-3 py-1 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] font-mono text-[9px] uppercase tracking-[0.2em] text-[#36454F]">
                        Daftar Akun
                    </span>
                </div>

                <h2 class="font-serif text-2xl sm:text-[26px] font-medium text-[#141B34] tracking-tight">
                    Buat akun baru
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-[#36454F]">
                    Gratis, tidak sampai satu menit.
                </p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl bg-[#4E131D]/8 border border-[#4E131D]/25 px-4 py-3 text-xs text-[#4E131D]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="mt-5 space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-medium text-[#141B34] mb-1.5">Nama lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                               placeholder="Rani Aulia"
                               class="w-full h-11 px-4 rounded-xl bg-[#F7F3EC]/65 border border-[#E7E2DA] text-sm text-[#141B34] placeholder-[#36454F]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#4E131D] focus:ring-2 focus:ring-[#4E131D]/15 transition-all">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-medium text-[#141B34] mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               placeholder="kamu@email.com"
                               class="w-full h-11 px-4 rounded-xl bg-[#F7F3EC]/65 border border-[#E7E2DA] text-sm text-[#141B34] placeholder-[#36454F]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#4E131D] focus:ring-2 focus:ring-[#4E131D]/15 transition-all">
                    </div>

                    <!-- Password with Eye Icon Toggle -->
                    <div>
                        <label for="password" class="block text-xs font-medium text-[#141B34] mb-1.5">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required
                                   placeholder="Minimal 8 karakter"
                                   class="w-full h-11 pl-4 pr-11 rounded-xl bg-[#F7F3EC]/65 border border-[#E7E2DA] text-sm text-[#141B34] placeholder-[#36454F]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#4E131D] focus:ring-2 focus:ring-[#4E131D]/15 transition-all" minlength="8" minlength="8">
                            <button type="button" data-toggle-pwd="password" aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center justify-center text-[#36454F]/70 hover:text-[#4E131D] transition-colors cursor-pointer">
                                <svg data-eye-open class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg data-eye-off class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
                                    <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
                                    <path d="m2 2 20 20"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Konfirmasi Password with Eye Icon Toggle -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-medium text-[#141B34] mb-1.5">Konfirmasi password</label>
                        <div class="relative">
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                   placeholder="Ulangi password"
                                   class="w-full h-11 pl-4 pr-11 rounded-xl bg-[#F7F3EC]/65 border border-[#E7E2DA] text-sm text-[#141B34] placeholder-[#36454F]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#4E131D] focus:ring-2 focus:ring-[#4E131D]/15 transition-all" minlength="8" minlength="8">
                            <button type="button" data-toggle-pwd="password_confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center justify-center text-[#36454F]/70 hover:text-[#4E131D] transition-colors cursor-pointer">
                                <svg data-eye-open class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg data-eye-off class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
                                    <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
                                    <path d="m2 2 20 20"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Primary Burgundy CTA -->
                    <button type="submit"
                            class="w-full h-11 mt-2 rounded-full bg-[#4E131D] text-[#FFFFFF] text-sm font-medium hover:bg-[#3A0D15] snaptic-cta-shadow cursor-pointer">
                        Daftar
                    </button>
                </form>
        <p class="mt-4 text-center text-[11px] leading-relaxed text-[#36454F]/80">
            Dengan mendaftar, Anda menyetujui <a href="/security" class="text-[#4E131D] font-medium hover:underline">Ketentuan &amp; Keamanan</a> serta <a href="/privacy" class="text-[#4E131D] font-medium hover:underline">Kebijakan Privasi</a> Snaptic.
        </p>

                <p class="mt-5 text-center text-xs text-[#36454F]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[#4E131D] hover:underline">Masuk</a>
                </p>
            </div>
        </div>
    </main>

    <script>
        document.querySelectorAll('[data-toggle-pwd]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = btn.getAttribute('data-toggle-pwd');
                const input = document.getElementById(targetId);
                const eyeOpen = btn.querySelector('[data-eye-open]');
                const eyeOff = btn.querySelector('[data-eye-off]');
                if (!input) return;

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeOff.classList.toggle('hidden', !isHidden);
            });
        });
    </script>
<script id="snaptic-register-smart-ux">
        document.addEventListener('DOMContentLoaded', () => {
            const passInput = document.querySelector('input[name="password"]');
            const confirmInput = document.querySelector('input[name="password_confirmation"]');
            if (!passInput) return;

            // Tempelkan keterangan di luar wrapper ikon mata agar posisi tombol intip sandi tetap center
            const inputGroup = passInput.parentElement && passInput.parentElement.classList.contains('relative')
                ? passInput.parentElement
                : passInput;

            const hintBox = document.createElement('div');
            hintBox.className = 'mt-1.5 flex items-center justify-between text-[11px] text-[#36454F]/75 transition-colors';
            hintBox.innerHTML = `
                <span id="snaptic-pw-rule">Minimal 8 karakter</span>
                <span id="snaptic-pw-count" class="font-mono">0/8</span>
            `;
            inputGroup.insertAdjacentElement('afterend', hintBox);

            const ruleText = document.getElementById('snaptic-pw-rule');
            const countText = document.getElementById('snaptic-pw-count');

            const updateRule = () => {
                const len = passInput.value.length;
                countText.textContent = `${len}/8`;
                if (len >= 8) {
                    hintBox.className = 'mt-1.5 flex items-center justify-between text-[11px] text-emerald-700 font-medium transition-colors';
                    ruleText.textContent = 'Minimal 8 karakter terpenuhi';
                } else {
                    hintBox.className = 'mt-1.5 flex items-center justify-between text-[11px] text-[#36454F]/75 transition-colors';
                    ruleText.textContent = 'Minimal 8 karakter';
                }
            };

            passInput.addEventListener('input', updateRule, { passive: true });
            updateRule();

            if (confirmInput) {
                const confirmGroup = confirmInput.parentElement && confirmInput.parentElement.classList.contains('relative')
                    ? confirmInput.parentElement
                    : confirmInput;

                const matchHint = document.createElement('p');
                matchHint.className = 'mt-1.5 text-[11px] hidden';
                confirmGroup.insertAdjacentElement('afterend', matchHint);

                const checkMatch = () => {
                    if (!confirmInput.value) {
                        matchHint.classList.add('hidden');
                        return;
                    }
                    matchHint.classList.remove('hidden');
                    if (confirmInput.value === passInput.value) {
                        matchHint.className = 'mt-1.5 text-[11px] text-emerald-700 font-medium';
                        matchHint.textContent = 'Konfirmasi password cocok';
                    } else {
                        matchHint.className = 'mt-1.5 text-[11px] text-[#4E131D] font-medium';
                        matchHint.textContent = 'Konfirmasi password belum cocok';
                    }
                };
                confirmInput.addEventListener('input', checkMatch, { passive: true });
                passInput.addEventListener('input', checkMatch, { passive: true });
            }
        });
    </script>
</body>
</html>