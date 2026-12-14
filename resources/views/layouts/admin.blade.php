<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Snaptic Studio — Admin Control Room')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <script defer src="https://unpkg.com/lenis@1.1.20/dist/lenis.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>
    <script defer src="{{ asset('js/snaptic-motion.js') }}?v=2026v5"></script>
    <link rel="stylesheet" href="{{ asset('snaptic-layout-lock.css') }}?v=4">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        html { color-scheme: light; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF6F0;
            color: #141B34;
        }
        .luxury-card {
            background: #FFFFFF;
            border: 1px solid #E7E2DA;
            box-shadow: 0 10px 30px -12px rgba(20, 27, 52, 0.06);
        }
        main h1 {
            font-family: 'Playfair Display', Georgia, serif !important;
            color: #141B34 !important;
            letter-spacing: -0.02em;
        }
        main h2, main h3 {
            font-family: 'Playfair Display', Georgia, serif !important;
            color: #141B34 !important;
        }
        main .bg-\[\#13161C\], main .bg-\[\#0E1015\], main .bg-\[\#0B0D11\], main .bg-\[\#190208\], main .bg-\[\#0D0104\], main .bg-\[\#0B0103\], main .bg-\[\#1F242D\], main .bg-\[\#181B22\] {
            background: #FFFFFF !important;
            border-color: #E7E2DA !important;
            color: #141B34 !important;
            box-shadow: 0 10px 30px -12px rgba(20, 27, 52, 0.06) !important;
        }
        main .border-\[\#222631\], main .border-\[\#2A2F3D\], main .border-\[\#E5C185\]\/18, main .border-\[\#E5C185\]\/22, main .border-\[\#E5C185\]\/25, main .border-\[\#E5C185\]\/30 {
            border-color: #E7E2DA !important;
        }
        main .bg-\[\#D4FF33\], main a[href*="frames/create"], main button[type="submit"]:not([class*="red"]):not([class*="rose"]) {
            background: #4E131D !important;
            color: #FFFFFF !important;
            border-color: #4E131D !important;
            box-shadow: 0 10px 24px -8px rgba(78, 19, 29, 0.35) !important;
        }
        main .bg-\[\#D4FF33\]:hover, main a[href*="frames/create"]:hover, main button[type="submit"]:not([class*="red"]):not([class*="rose"]):hover {
            background: #661926 !important;
        }
        main .text-\[\#D4FF33\], main .text-\[\#E5C185\] {
            color: #4E131D !important;
        }
        main .text-\[\#FCF6EC\], main .text-white:not(button):not(a) {
            color: #141B34 !important;
        }
        main a[href*="frames/create"], main a[href*="frames/create"] *, main button[type="submit"]:not([class*="red"]):not([class*="rose"]), main button[type="submit"]:not([class*="red"]):not([class*="rose"]) * {
            color: #FFFFFF !important;
        }
        main .text-gray-400, main .text-gray-500, main .text-\[\#CBB8AE\], main .text-\[\#CBB8AE\]\/70, main .text-\[\#CBB8AE\]\/80 {
            color: #36454F !important;
        }
        main span.rounded-full, main .rounded-full.border {
            background-color: #FFF8F0 !important;
            border-color: #E7E2DA !important;
            color: #4E131D !important;
        }
        main [style*="height:"][class*="rounded"] {
            background: linear-gradient(180deg, #4E131D 0%, #6D1D2B 100%) !important;
            border-color: rgba(78, 19, 29, 0.2) !important;
        }
        main input[type="text"], main input[type="number"], main input[type="email"], main input[type="password"], main input[type="file"], main select, main textarea {
            color-scheme: light;
            background-color: #F5EFEA !important;
            border: 1px solid #E7E2DA !important;
            color: #141B34 !important;
        }
        main select option, main select optgroup {
            background-color: #FFFFFF !important;
            color: #141B34 !important;
        }
        main input:focus, main select:focus, main textarea:focus {
            background-color: #FFF8F0 !important;
            border-color: #4E131D !important;
            outline: none !important;
        }
        main thead tr { background-color: #FAF6F0 !important; border-color: #E7E2DA !important; }
        main tbody tr { border-color: #E7E2DA !important; }
        main tbody tr:hover { background-color: #FFF8F0 !important; }
    </style>
</head>
<body class="admin-shell min-h-screen flex flex-col antialiased selection:bg-[#4E131D] selection:text-[#FFFFFF]">

    <!-- Floating Pill Navbar: Geometris, warna, font, dan dropdown kembar identik dengan Beranda -->
    <header class="snaptic-fixed-header fixed top-0 inset-x-0 z-50 pt-5">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 px-4 sm:px-6 rounded-full bg-[#FFFFFF]/95 backdrop-blur-xl border border-[#E7E2DA] shadow-[0_10px_35px_-10px_rgba(20,27,52,0.1)] flex items-center justify-between gap-4">
                <!-- Brand -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group shrink-0">
                    <span class="w-9 h-9 rounded-full bg-[#4E131D] text-[#FFFFFF] flex items-center justify-center shadow-sm ring-1 ring-[#FFFFFF]/25 transition-transform duration-500 group-hover:rotate-90">
                        <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF]" />
                    </span>
                    <span class="flex items-baseline gap-1.5">
                        <span class="font-serif italic text-xl font-bold text-[#141B34] tracking-tight">Snaptic</span>
                        <span class="font-mono text-[9px] uppercase tracking-[0.22em] text-[#4E131D] font-semibold">STUDIO</span>
                    </span>
                </a>

                <!-- Menu Tengah -->
                <nav id="snaptic-nav-list" class="hidden md:flex items-center gap-1 relative text-xs">
                    <div id="snaptic-nav-glide" aria-hidden="true" class="pointer-events-none absolute top-0 bottom-0 left-0 rounded-full bg-[#F5EFEA] opacity-0"></div>

                    <a href="{{ route('admin.dashboard') }}" data-nav-item
                       class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34]' }}">
                        <x-snaptic-icon name="home" class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.frames.index') }}" data-nav-item
                       class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors {{ request()->routeIs('admin.frames.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34]' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.frames.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>
                        </svg>
                        <span>Kelola Frame</span>
                    </a>

                    <a href="{{ route('admin.users') }}" data-nav-item
                       class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors {{ request()->routeIs('admin.users') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34]' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.users') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="3.5"/><path d="M5 19.5c1.6-3.2 4.2-4.8 7-4.8s5.4 1.6 7 4.8"/>
                        </svg>
                        <span>Pengguna</span>
                    </a>

                    <a href="{{ route('admin.photos') }}" data-nav-item
                       class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors {{ request()->routeIs('admin.photos') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34]' }}">
                        <x-snaptic-icon name="gallery" class="w-4 h-4 {{ request()->routeIs('admin.photos') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                        <span>Hasil Foto</span>
                    </a>
                </nav>

                <!-- Aksi Kanan: Identik dengan Beranda -->
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('admin.frames.create') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#4E131D] text-[#FFFFFF] text-xs font-medium shadow-sm hover:bg-[#661926] transition">
                        <span>+ Frame Baru</span>
                    </a>

                    <div class="relative" id="admin-user-menu">
                        <button type="button" onclick="document.getElementById('admin-user-dropdown').classList.toggle('hidden')"
                                class="inline-flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] hover:border-[#4E131D]/30 transition">
                            <span class="w-6 h-6 rounded-full bg-[#141B34] text-[#FFFFFF] font-mono text-[9px] font-bold flex items-center justify-center">
                                AD
                            </span>
                            <span class="text-xs font-medium text-[#141B34] hidden sm:inline">{{ auth()->user()->name ?? 'Admin Snaptic' }}</span>
                            <svg class="w-3.5 h-3.5 text-[#36454F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>

                        <div id="admin-user-dropdown" class="hidden absolute right-0 mt-2 w-48 rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_18px_40px_-12px_rgba(20,27,52,0.16)] py-1.5 z-50 text-xs">
                            <a href="{{ url('/') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-[#36454F] hover:bg-[#F5EFEA] hover:text-[#4E131D] transition">
                                <x-snaptic-icon name="camera" class="w-3.5 h-3.5" />
                                <span>Buka Web Utama</span>
                            </a>
                            <div class="my-1 border-t border-[#E7E2DA]"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-red-600 hover:bg-red-50 transition text-left">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>
                                    </svg>
                                    <span>Keluar Sesi</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Konten Utama: Sejajar persis dengan garis kiri-kanan Beranda -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-20">
        @if(session('success'))
            <div class="mb-6 px-5 py-3.5 rounded-2xl bg-[#FFFFFF] border border-[#4E131D]/25 text-xs text-[#141B34] flex items-center gap-3 shadow-xs">
                <span class="w-6 h-6 rounded-full bg-[#4E131D] text-white flex items-center justify-center shrink-0">
                    <x-snaptic-icon name="check" class="w-3.5 h-3.5" />
                </span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        document.addEventListener('click', e => {
            const menu = document.getElementById('admin-user-menu');
            const drop = document.getElementById('admin-user-dropdown');
            if (menu && drop && !menu.contains(e.target)) drop.classList.add('hidden');
        });
    </script>
</body>
</html>