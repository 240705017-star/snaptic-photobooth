<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Snaptic Admin — Maison Atelier')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        html {
            color-scheme: dark;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #2D0610 0%, #160207 48%, #0B0103 100%);
            color: #FCF6EC;
        }
        .luxury-card {
            background: linear-gradient(165deg, rgba(34, 4, 12, 0.88) 0%, rgba(16, 2, 6, 0.94) 100%);
            border: 1px solid rgba(229, 193, 133, 0.22);
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(252, 246, 236, 0.06);
            backdrop-filter: blur(12px);
        }
        /* Penyelarasan otomatis elemen sub-halaman admin ke palet Snaptic Atelier */
        main h1 {
            font-family: 'Playfair Display', Georgia, serif !important;
            color: #FCF6EC !important;
            letter-spacing: -0.015em;
        }
        main h2, main h3 {
            font-family: 'Playfair Display', Georgia, serif !important;
            color: #FCF6EC !important;
        }
        main .bg-\[\#13161C\], main .bg-\[\#0E1015\], main .bg-\[\#0B0D11\] {
            background: linear-gradient(165deg, rgba(34, 4, 12, 0.88) 0%, rgba(16, 2, 6, 0.94) 100%) !important;
            border-color: rgba(229, 193, 133, 0.22) !important;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.55);
        }
        main .border-\[\#222631\] {
            border-color: rgba(229, 193, 133, 0.18) !important;
        }
        main .bg-\[\#D4FF33\] {
            background: linear-gradient(90deg, #FCF6EC 0%, #EAD5B5 100%) !important;
            color: #190208 !important;
            box-shadow: 0 6px 18px rgba(229, 193, 133, 0.22);
        }
        main .text-\[\#D4FF33\] {
            color: #E5C185 !important;
        }
        main .text-gray-400, main .text-gray-500 {
            color: #CBB8AE !important;
        }
        main input[type="text"],
        main input[type="number"],
        main input[type="email"],
        main input[type="password"],
        main select,
        main textarea {
            color-scheme: dark;
            background-color: #0B0103 !important;
            border-color: rgba(229, 193, 133, 0.28) !important;
            color: #FCF6EC !important;
        }
        main select option,
        main select optgroup {
            background-color: #190208 !important;
            color: #FCF6EC !important;
        }
        main input:focus, main select:focus, main textarea:focus {
            border-color: #E5C185 !important;
            outline: none !important;
        }
        main thead tr, main tbody tr {
            border-color: rgba(229, 193, 133, 0.14) !important;
        }
        main tbody tr:hover {
            background-color: rgba(229, 193, 133, 0.05) !important;
        }
    </style>
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin><link rel="preconnect" href="https://unpkg.com" crossorigin><script defer src="https://unpkg.com/lenis@1.1.20/dist/lenis.min.js"></script><script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script><script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script><script defer src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script><script defer src="{{ asset('js/snaptic-motion.js') }}?v=2026"></script>
<link rel="stylesheet" href="{{ asset('snaptic-layout-lock.css') }}?v=1">
</head>
<body class="min-h-screen flex antialiased selection:bg-[#E5C185] selection:text-[#190208]">

    <!-- Sidebar Kiri -->
    <aside class="w-64 bg-[#0D0104]/95 border-r border-[#E5C185]/18 flex flex-col justify-between p-6 shrink-0">
        <div>
            <!-- Brand Header -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 mb-9 group">
                <span class="w-8 h-8 rounded-full bg-[#190208] border border-[#E5C185]/45 flex items-center justify-center shadow-inner group-hover:border-[#E5C185] transition">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E5C185]"></span>
                </span>
                <div>
                    <span class="font-serif italic text-xl font-bold text-[#FCF6EC] tracking-tight block leading-none">
                        Snaptic
                    </span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.26em] text-[#4E131D] block mt-1">
                        ATELIER ADMIN
                    </span>
                </div>
            </a>

            <!-- Navigasi Utama -->
            <div class="font-mono text-[9px] uppercase tracking-[0.24em] text-[#CBB8AE]/60 px-3 mb-2.5">
                Manajemen Studio
            </div>
            <nav class="space-y-1.5 text-xs">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-full transition {{ request()->routeIs('admin.dashboard')
                       ? 'bg-[#190208] border border-[#E5C185]/50 text-[#FCF6EC] font-bold shadow-[0_8px_20px_rgba(0,0,0,0.5)]'
                       : 'text-[#CBB8AE] hover:text-[#FCF6EC] hover:bg-[#190208]/50 border border-transparent' }}">
                    <span>Dashboard</span>
                    @if(request()->routeIs('admin.dashboard'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#E5C185]"></span>
                    @endif
                </a>

                <a href="{{ route('admin.frames.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-full transition {{ request()->routeIs('admin.frames.*')
                       ? 'bg-[#190208] border border-[#E5C185]/50 text-[#FCF6EC] font-bold shadow-[0_8px_20px_rgba(0,0,0,0.5)]'
                       : 'text-[#CBB8AE] hover:text-[#FCF6EC] hover:bg-[#190208]/50 border border-transparent' }}">
                    <span>Kelola Frame</span>
                    @if(request()->routeIs('admin.frames.*'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#E5C185]"></span>
                    @endif
                </a>

                <a href="{{ route('admin.users') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-full transition {{ request()->routeIs('admin.users')
                       ? 'bg-[#190208] border border-[#E5C185]/50 text-[#FCF6EC] font-bold shadow-[0_8px_20px_rgba(0,0,0,0.5)]'
                       : 'text-[#CBB8AE] hover:text-[#FCF6EC] hover:bg-[#190208]/50 border border-transparent' }}">
                    <span>Pengguna</span>
                    @if(request()->routeIs('admin.users'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#E5C185]"></span>
                    @endif
                </a>

                <a href="{{ route('admin.photos') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-full transition {{ request()->routeIs('admin.photos')
                       ? 'bg-[#190208] border border-[#E5C185]/50 text-[#FCF6EC] font-bold shadow-[0_8px_20px_rgba(0,0,0,0.5)]'
                       : 'text-[#CBB8AE] hover:text-[#FCF6EC] hover:bg-[#190208]/50 border border-transparent' }}">
                    <span>Hasil Foto</span>
                    @if(request()->routeIs('admin.photos'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#E5C185]"></span>
                    @endif
                </a>

                <div class="pt-4 mt-4 border-t border-[#E5C185]/12">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-4 py-2.5 rounded-full text-[#CBB8AE] hover:text-red-300 hover:bg-red-950/30 transition cursor-pointer">
                            Keluar Sesi
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Link Kembali ke Mode Photobooth -->
        <div class="pt-6 border-t border-[#E5C185]/15">
            <a href="{{ route('frames.index') }}"
               class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-full bg-[#190208] border border-[#E5C185]/35 text-[11px] font-semibold text-[#FCF6EC] hover:bg-gradient-to-r hover:from-[#FCF6EC] hover:to-[#EAD5B5] hover:text-[#190208] hover:border-transparent transition">
                &larr; Mode Photobooth
            </a>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <div class="max-w-6xl mx-auto">
            <!-- Top Micro Breadcrumb -->
            <div class="flex items-center justify-between pb-6 mb-8 border-b border-[#E5C185]/15">
                <div class="font-mono text-[10px] uppercase tracking-[0.24em] text-[#CBB8AE]">
                    Snaptic Atelier <span class="text-[#4E131D] mx-1.5">/</span> <span class="text-[#FCF6EC]">Control Room</span>
                </div>
                <div class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#4E131D]">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </div>
            </div>

            @if(session('success'))
                <div class="mb-7 bg-[#190208] border border-[#E5C185]/45 text-[#FCF6EC] px-5 py-3.5 rounded-2xl text-xs font-medium shadow-lg flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-[#E5C185]"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @stack('scripts')
    </body>
</html>