<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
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
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
