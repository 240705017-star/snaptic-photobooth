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
        ::view-transition-old(snaptic-navbar),
        ::view-transition-new(snaptic-navbar),
        ::view-transition-old(snaptic-footer),
        ::view-transition-new(snaptic-footer) {
            animation: none;
        }
        ::view-transition-old(snaptic-main-stage) {
            animation: 210ms cubic-bezier(0.4, 0, 0.2, 1) both snapticEditorialOut;
        }
        ::view-transition-new(snaptic-main-stage) {
            animation: 300ms cubic-bezier(0.22, 1, 0.36, 1) both snapticEditorialIn;
        }
        @keyframes snapticEditorialOut {
            from {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
            to {
                opacity: 0;
                transform: translate3d(0, -6px, 0) scale(0.994);
            }
        }
        @keyframes snapticEditorialIn {
            from {
                opacity: 0;
                transform: translate3d(0, 8px, 0) scale(0.994);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        /* Sentuhan kemewahan editorial seragam di User & Admin (0 KB JS) */
        body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 14% 10%, rgba(255, 255, 255, 0.92) 0%, transparent 44%),
                radial-gradient(circle at 86% 24%, rgba(200, 164, 93, 0.08) 0%, transparent 46%),
                radial-gradient(circle at 50% 90%, rgba(235, 227, 215, 0.55) 0%, transparent 55%);
        }
        .luxury-card,
        .frame-card {
            transition: border-color 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 0.24s ease;
        }
        .luxury-card:hover,
        .frame-card:hover {
            border-color: rgba(78, 19, 29, 0.32);
            box-shadow: 0 18px 40px -16px rgba(78, 19, 29, 0.14),
                        0 4px 14px -4px rgba(20, 27, 52, 0.06);
        }
        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*) {
                animation: none !important;
            }
        }
    </style>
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
