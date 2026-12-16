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

        /* Default & Forward Transition */
        ::view-transition-old(snaptic-main-stage) {
            animation: 260ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutForward;
        }
        ::view-transition-new(snaptic-main-stage) {
            animation: 380ms cubic-bezier(0.22, 1, 0.36, 1) both snapticSlideInForward;
        }

        /* Backward Transition */
        html[data-nav-dir="back"]::view-transition-old(snaptic-main-stage) {
            animation: 260ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutBack;
        }
        html[data-nav-dir="back"]::view-transition-new(snaptic-main-stage) {
            animation: 380ms cubic-bezier(0.22, 1, 0.36, 1) both snapticSlideInBack;
        }

        @keyframes snapticSlideOutForward {
            from { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0px); }
            to   { opacity: 0; transform: translate3d(-18px, 0, 0) scale(0.985); filter: blur(2px); }
        }
        @keyframes snapticSlideInForward {
            from { opacity: 0; transform: translate3d(22px, 0, 0) scale(0.99); filter: blur(2px); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0px); }
        }
        @keyframes snapticSlideOutBack {
            from { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0px); }
            to   { opacity: 0; transform: translate3d(18px, 0, 0) scale(0.985); filter: blur(2px); }
        }
        @keyframes snapticSlideInBack {
            from { opacity: 0; transform: translate3d(-22px, 0, 0) scale(0.99); filter: blur(2px); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); filter: blur(0px); }
        }

        /* Staggered Card Entrance */
        @keyframes snapticCardGlide {
            from { opacity: 0; transform: translate3d(0, 10px, 0); }
            to   { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        main .luxury-card,
        main .frame-card,
        main .admin-photo-card {
            animation: snapticCardGlide 340ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        main .luxury-card:nth-child(1), main .frame-card:nth-child(1), main .admin-photo-card:nth-child(1) { animation-delay: 20ms; }
        main .luxury-card:nth-child(2), main .frame-card:nth-child(2), main .admin-photo-card:nth-child(2) { animation-delay: 55ms; }
        main .luxury-card:nth-child(3), main .frame-card:nth-child(3), main .admin-photo-card:nth-child(3) { animation-delay: 90ms; }
        main .luxury-card:nth-child(4), main .frame-card:nth-child(4), main .admin-photo-card:nth-child(4) { animation-delay: 125ms; }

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
            main .luxury-card,
            main .frame-card,
            main .admin-photo-card {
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
            if (prevRank !== -1 && currRank < prevRank) {
                document.documentElement.setAttribute('data-nav-dir', 'back');
            } else {
                document.documentElement.setAttribute('data-nav-dir', 'forward');
            }
            sessionStorage.setItem('snaptic_prev_rank', String(currRank));

            window.addEventListener('pageswap', (e) => {
                if (!e.activation || !e.activation.entry) return;
                const nextUrl = new URL(e.activation.entry.url);
                const nextRank = getRank(nextUrl.pathname);
                document.documentElement.setAttribute('data-nav-dir', nextRank < currRank ? 'back' : 'forward');
            });

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('header nav a').forEach(link => {
                    if (link.className.includes('bg-[#F5EFEA]') && !link.className.includes('hover:bg-[#F5EFEA]')) {
                        link.setAttribute('data-active-nav', 'true');
                    }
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
