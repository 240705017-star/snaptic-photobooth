<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Snaptic Admin — Studio Control Room')</title>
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
    <script defer src="{{ asset('js/snaptic-motion.js') }}?v=2026admin"></script>
    <link rel="stylesheet" href="{{ asset('snaptic-layout-lock.css') }}?v=2">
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
            box-shadow: 0 12px 32px -12px rgba(20, 27, 52, 0.08);
        }
        /* Penyelarasan otomatis seluruh sub-halaman admin ke palet Snaptic Studio */
        main h1 {
            font-family: 'Playfair Display', Georgia, serif !important;
            color: #141B34 !important;
            letter-spacing: -0.02em;
        }
        main h2, main h3 {
            font-family: 'Playfair Display', Georgia, serif !important;
            color: #141B34 !important;
        }
        main .bg-\[\#13161C\], main .bg-\[\#0E1015\], main .bg-\[\#0B0D11\], main .bg-\[\#190208\], main .bg-\[\#0D0104\], main .bg-\[\#0B0103\] {
            background: #FFFFFF !important;
            border-color: #E7E2DA !important;
            color: #141B34 !important;
            box-shadow: 0 12px 32px -12px rgba(20, 27, 52, 0.08) !important;
        }
        main .border-\[\#222631\], main .border-\[\#E5C185\]\/18, main .border-\[\#E5C185\]\/22, main .border-\[\#E5C185\]\/25, main .border-\[\#E5C185\]\/30 {
            border-color: #E7E2DA !important;
        }
        main .bg-\[\#D4FF33\], main a[href*="frames/create"], main button[type="submit"]:not(.text-red-400):not(.text-red-500):not(.text-red-600) {
            background: #4E131D !important;
            color: #FFFFFF !important;
            border-color: #4E131D !important;
            box-shadow: 0 10px 24px -8px rgba(78, 19, 29, 0.42) !important;
        }
        main .bg-\[\#D4FF33\]:hover, main a[href*="frames/create"]:hover, main button[type="submit"]:not(.text-red-400):not(.text-red-500):not(.text-red-600):hover {
            background: #6B1D2B !important;
        }
        main .text-\[\#D4FF33\], main .text-\[\#E5C185\] {
            color: #4E131D !important;
        }
        main .text-\[\#FCF6EC\], main .text-white {
            color: #141B34 !important;
        }
        main .bg-\[\#4E131D\] .text-white, main .bg-\[\#4E131D\] span, main a[href*="frames/create"], main a[href*="frames/create"] span, main button[type="submit"] {
            color: #FFFFFF !important;
        }
        main .text-gray-400, main .text-gray-500, main .text-\[\#CBB8AE\], main .text-\[\#CBB8AE\]\/70, main .text-\[\#CBB8AE\]\/80 {
            color: #36454F !important;
        }
        main input[type="text"],
        main input[type="number"],
        main input[type="email"],
        main input[type="password"],
        main input[type="file"],
        main select,
        main textarea {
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
        main thead tr {
            background-color: #F5EFEA !important;
            border-color: #E7E2DA !important;
        }
        main tbody tr {
            border-color: #E7E2DA !important;
        }
        main tbody tr:hover {
            background-color: #FFF8F0 !important;
        }
        /* Batang grafik mingguan di Dashboard */
        main [style*="height:"][class*="rounded"] {
            background: linear-gradient(180deg, #4E131D 0%, #7C2232 100%) !important;
            border-color: rgba(78, 19, 29, 0.25) !important;
        }
    </style>
</head>
<body class="admin-shell min-h-screen flex antialiased selection:bg-[#4E131D] selection:text-[#FFFFFF]">

    <!-- Sidebar Kiri -->
    <aside class="w-64 bg-[#FFFFFF] border-r border-[#E7E2DA] flex flex-col justify-between p-6 shrink-0 sticky top-0 h-screen">
        <div>
            <!-- Brand Header identik dengan Beranda -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 mb-9 group">
                <span class="w-9 h-9 rounded-full bg-[#4E131D] text-[#FFFFFF] flex items-center justify-center shadow-sm ring-1 ring-[#FFFFFF]/25 transition-transform duration-500 group-hover:rotate-90">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF]" />
                </span>
                <div>
                    <div class="flex items-baseline gap-1.5 leading-none">
                        <span class="font-serif italic text-xl font-bold text-[#141B34] tracking-tight">Snaptic</span>
                        <span class="font-mono text-[9px] uppercase tracking-[0.22em] text-[#4E131D] font-semibold">STUDIO</span>
                    </div>
                    <span class="font-mono text-[9px] uppercase tracking-[0.22em] text-[#36454F]/70 block mt-1">
                        ATELIER ADMIN
                    </span>
                </div>
            </a>

            <!-- Navigasi Utama -->
            <div class="font-mono text-[9px] uppercase tracking-[0.24em] text-[#36454F]/65 px-3 mb-2.5">
                Manajemen Studio
            </div>
            <nav id="admin-nav-list" class="relative space-y-1.5 text-xs">
                <div id="admin-nav-glide" aria-hidden="true" class="pointer-events-none absolute left-0 right-0 top-0 rounded-full bg-[#4E131D]/[0.06] opacity-0"></div>

                <a href="{{ route('admin.dashboard') }}" data-admin-nav
                   class="relative z-10 flex items-center justify-between px-4 py-3 rounded-full transition {{ request()->routeIs('admin.dashboard')
                       ? 'bg-[#F5EFEA] border border-[#4E131D]/20 text-[#4E131D] font-semibold shadow-xs'
                       : 'text-[#36454F] hover:text-[#141B34] border border-transparent' }}">
                    <span class="inline-flex items-center gap-2.5">
                        <x-snaptic-icon name="home" class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                        <span>Dashboard</span>
                    </span>
                    @if(request()->routeIs('admin.dashboard'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                    @endif
                </a>

                <a href="{{ route('admin.frames.index') }}" data-admin-nav
                   class="relative z-10 flex items-center justify-between px-4 py-3 rounded-full transition {{ request()->routeIs('admin.frames.*')
                       ? 'bg-[#F5EFEA] border border-[#4E131D]/20 text-[#4E131D] font-semibold shadow-xs'
                       : 'text-[#36454F] hover:text-[#141B34] border border-transparent' }}">
                    <span class="inline-flex items-center gap-2.5">
                        <x-snaptic-icon name="grid" class="w-4 h-4 {{ request()->routeIs('admin.frames.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                        <span>Kelola Frame</span>
                    </span>
                    @if(request()->routeIs('admin.frames.*'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                    @endif
                </a>

                <a href="{{ route('admin.users') }}" data-admin-nav
                   class="relative z-10 flex items-center justify-between px-4 py-3 rounded-full transition {{ request()->routeIs('admin.users')
                       ? 'bg-[#F5EFEA] border border-[#4E131D]/20 text-[#4E131D] font-semibold shadow-xs'
                       : 'text-[#36454F] hover:text-[#141B34] border border-transparent' }}">
                    <span class="inline-flex items-center gap-2.5">
                        <x-snaptic-icon name="user" class="w-4 h-4 {{ request()->routeIs('admin.users') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                        <span>Pengguna</span>
                    </span>
                    @if(request()->routeIs('admin.users'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                    @endif
                </a>

                <a href="{{ route('admin.photos') }}" data-admin-nav
                   class="relative z-10 flex items-center justify-between px-4 py-3 rounded-full transition {{ request()->routeIs('admin.photos')
                       ? 'bg-[#F5EFEA] border border-[#4E131D]/20 text-[#4E131D] font-semibold shadow-xs'
                       : 'text-[#36454F] hover:text-[#141B34] border border-transparent' }}">
                    <span class="inline-flex items-center gap-2.5">
                        <x-snaptic-icon name="gallery" class="w-4 h-4 {{ request()->routeIs('admin.photos') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                        <span>Hasil Foto</span>
                    </span>
                    @if(request()->routeIs('admin.photos'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
                    @endif
                </a>
            </nav>

            <div class="my-6 border-t border-[#E7E2DA]"></div>

            <div class="space-y-1.5">
                <a href="{{ url('/') }}" class="w-full flex items-center gap-2.5 px-4 py-2.5 rounded-full text-xs text-[#36454F] hover:text-[#4E131D] hover:bg-[#F5EFEA] transition">
                    <x-snaptic-icon name="camera" class="w-4 h-4" />
                    <span>Lihat Web Utama</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 rounded-full text-xs text-red-600 hover:bg-red-50 transition text-left">
                        <x-snaptic-icon name="logout" class="w-4 h-4" />
                        <span>Keluar Sesi</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="pt-4 border-t border-[#E7E2DA]">
            <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#36454F]/60">Snaptic Studio &bull; v2.0</p>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar Breadcrumb -->
        <header class="sticky top-0 z-30 bg-[#FAF6F0]/90 backdrop-blur-md border-b border-[#E7E2DA] px-8 py-4 flex items-center justify-between">
            <div class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#36454F]">
                Snaptic Studio <span class="text-[#4E131D] mx-1.5">/</span> <span class="text-[#141B34] font-semibold">Control Room</span>
            </div>
            <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-[#4E131D]"></span>
                <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#141B34] font-medium">
                    {{ auth()->user()->name ?? 'Admin Snaptic' }}
                </span>
            </div>
        </header>

        <main class="flex-1 p-8 max-w-7xl w-full mx-auto">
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
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const list = document.getElementById('admin-nav-list');
            const glide = document.getElementById('admin-nav-glide');
            if (!list || !glide) return;
            list.querySelectorAll('[data-admin-nav]').forEach(item => {
                item.addEventListener('mouseenter', () => {
                    if (window.Motion && window.Motion.animate) {
                        window.Motion.animate(glide, {
                            opacity: 1,
                            transform: `translate3d(0, ${item.offsetTop}px, 0)`,
                            height: `${item.offsetHeight}px`
                        }, { duration: 0.25, easing: [0.22, 1, 0.36, 1] });
                    }
                });
            });
            list.addEventListener('mouseleave', () => {
                if (window.Motion && window.Motion.animate) {
                    window.Motion.animate(glide, { opacity: 0 }, { duration: 0.2 });
                }
            });
        });
    </script>
</body>
</html>