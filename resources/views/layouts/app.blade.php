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
<style id="snaptic-page-transitions">
        @view-transition {
            navigation: auto;
        }
        header {
            view-transition-name: snaptic-navbar;
        }
        main {
            view-transition-name: snaptic-main-stage;
        }
        ::view-transition-old(snaptic-navbar),
        ::view-transition-new(snaptic-navbar) {
            animation: none;
        }
        ::view-transition-old(snaptic-main-stage) {
            animation: 180ms cubic-bezier(0.4, 0, 1, 1) both snapticStageOut;
        }
        ::view-transition-new(snaptic-main-stage) {
            animation: 240ms cubic-bezier(0.22, 1, 0.36, 1) both snapticStageIn;
        }
        @keyframes snapticStageOut {
            from { opacity: 1; transform: translate3d(0, 0, 0); }
            to   { opacity: 0; transform: translate3d(0, -4px, 0); }
        }
        @keyframes snapticStageIn {
            from { opacity: 0; transform: translate3d(0, 6px, 0); }
            to   { opacity: 1; transform: translate3d(0, 0, 0); }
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
