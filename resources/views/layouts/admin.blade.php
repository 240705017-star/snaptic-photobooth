<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Snaptic — Admin Control Room')</title>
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
        .snaptic-navbar-shadow { box-shadow: 0 6px 20px -6px rgba(20, 27, 52, 0.08); }
        .snaptic-cta-shadow { box-shadow: 0 8px 20px rgba(78, 19, 29, 0.25); }
        . { transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1); }
        .group:hover . { transform: rotate(180deg); }
        .group:active . { transform: rotate(360deg) scale(0.92); transition-duration: 0.25s; }
        /* Penyelarasan otomatis kelas lama di sub-halaman admin */
        main h1, main h2 { font-family: 'Playfair Display', serif !important; color: #141B34 !important; }
        main .bg-\[\#13161C\], main .bg-\[\#0E1015\], main .bg-\[\#0B0D11\], main .bg-\[\#190208\], main .bg-\[\#0D0104\], main .bg-\[\#0B0103\], main .bg-\[\#1F242D\], main .bg-\[\#181B22\] {
            background: #FFFFFF !important;
            border-color: #E7E2DA !important;
            color: #141B34 !important;
            box-shadow: 0 10px 28px -14px rgba(20, 27, 52, 0.08) !important;
        }
        main .border-\[\#222631\], main .border-\[\#2A2F3D\], main .border-\[\#E5C185\]\/18, main .border-\[\#E5C185\]\/22, main .border-\[\#E5C185\]\/25, main .border-\[\#E5C185\]\/30 {
            border-color: #E7E2DA !important;
        }
        main .bg-\[\#D4FF33\], main a[href*="frames/create"], main button[type="submit"]:not([class*="red"]):not([class*="rose"]):not([data-status-toggle]) {
            background-color: #4E131D !important;
            color: #FFFFFF !important;
            border-color: #4E131D !important;
            box-shadow: 0 8px 20px rgba(78, 19, 29, 0.25) !important;
        }
        main .bg-\[\#D4FF33\]:hover, main a[href*="frames/create"]:hover, main button[type="submit"]:not([class*="red"]):not([class*="rose"]):not([data-status-toggle]):hover {
            background-color: #3A0D15 !important;
        }
        main .text-\[\#D4FF33\], main .text-\[\#E5C185\] { color: #4E131D !important; }
        main .text-\[\#FCF6EC\], main .text-white:not(button):not(a) { color: #141B34 !important; }
        main a[href*="frames/create"], main a[href*="frames/create"] *, main button[type="submit"]:not([class*="red"]):not([class*="rose"]):not([data-status-toggle]), main button[type="submit"]:not([class*="red"]):not([class*="rose"]):not([data-status-toggle]) * {
            color: #FFFFFF !important;
        }
        main .text-gray-400, main .text-gray-500, main .text-\[\#CBB8AE\], main .text-\[\#CBB8AE\]\/70, main .text-\[\#CBB8AE\]\/80 { color: #36454F !important; }
        main input[type="text"], main input[type="number"], main input[type="email"], main input[type="password"], main input[type="file"], main select, main textarea {
            color-scheme: light;
            background-color: #F5EFEA !important;
            border: 1px solid #E7E2DA !important;
            color: #141B34 !important;
        }
        main select option, main select optgroup { background-color: #FFFFFF !important; color: #141B34 !important; }
        main input:focus, main select:focus, main textarea:focus { background-color: #FFF8F0 !important; border-color: #4E131D !important; outline: none !important; }
        main thead tr { background-color: #FAF6F0 !important; border-color: #E7E2DA !important; }
        main tbody tr { border-color: #E7E2DA !important; }
        main tbody tr:hover { background-color: #FFF8F0 !important; }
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
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    
    
    
    
    
    <link rel="stylesheet" href="{{ asset('snaptic-layout-lock.css') }}?v=5">
    <style id="disable-motion-override">
        table, tr, tbody, thead, .luxury-card, [class*="rounded-"] {
            animation: none !important;
            transform: none !important;
        }
    </style>
</head>
<body class="snaptic-canvas min-h-screen flex flex-col antialiased selection:bg-[#4E131D] selection:text-[#F8F8F6] overflow-x-hidden">

    <!-- Floating Editorial Pill Navbar (100% identik dengan halaman user) -->
    <header class="sticky top-0 z-50 pt-3.5 px-4 sm:px-6 pointer-events-none">
        <div class="max-w-7xl mx-auto h-16 px-4 sm:px-6 rounded-full bg-[#FFFFFF] border border-[#E7E2DA] snaptic-navbar-shadow flex items-center justify-between gap-4 pointer-events-auto">
            <!-- Brand -->
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-3 group shrink-0">
                <span class="w-9 h-9 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#FFFFFF]/25 group-hover:bg-[#3A0D15] transition-colors duration-150">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF]" />
                </span>
                <span class="flex items-baseline gap-2">
                    <span class="font-serif italic text-2xl font-medium tracking-tight text-[#141B34]">Snaptic</span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.28em] text-[#4E131D] font-semibold hidden sm:inline">Studio</span>
                </span>
            </a>

            <!-- Menu Utama Admin dengan Gliding Hover Pill (Motion Layout) -->
            <nav id="snaptic-nav-list" class="relative hidden md:flex items-center gap-1 text-[14px] font-medium">
                <a href="{{ route('admin.dashboard') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:bg-[#F5EFEA]/70 hover:text-[#141B34]' }}">
                    <x-snaptic-icon name="home" class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.frames.index') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-150 {{ request()->routeIs('admin.frames.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:bg-[#F5EFEA]/70 hover:text-[#141B34]' }}">
                    <x-snaptic-icon name="frames" class="w-4 h-4 {{ request()->routeIs('admin.frames.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Kelola Frame</span>
                </a>

                <a href="{{ route('admin.users') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-150 {{ request()->routeIs('admin.users') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:bg-[#F5EFEA]/70 hover:text-[#141B34]' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.users') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>Pengguna</span>
                </a>

                <a href="{{ route('admin.photos') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-150 {{ request()->routeIs('admin.photos') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:bg-[#F5EFEA]/70 hover:text-[#141B34]' }}">
                    <x-snaptic-icon name="gallery" class="w-4 h-4 {{ request()->routeIs('admin.photos') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Hasil Foto</span>
                </a>
            </nav>

            <!-- CTA & Profil (Identik 100% dengan halaman user) -->
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.frames.create') }}"
                   class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 rounded-full bg-[#4E131D] text-[#FFFFFF] text-[13px] font-medium hover:bg-[#3A0D15] snaptic-cta-shadow">
                    <x-snaptic-icon name="plus" class="w-3.5 h-3.5 text-[#FFFFFF]" />
                    <span>Tambah Frame</span>
                </a>

                @php
                    $initials = collect(explode(' ', trim(auth()->user()->name ?? 'AD')))
                        ->filter()
                        ->map(fn($w) => strtoupper(mb_substr($w, 0, 1)))
                        ->take(2)
                        ->implode('');
                @endphp
                <div class="relative group">
                    <button type="button" class="inline-flex items-center gap-2 p-1 pr-3 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] group-hover:border-[#4E131D]/40 transition-colors cursor-pointer">
                        <span class="w-7 h-7 rounded-full bg-[#141B34] text-[#FFFFFF] font-mono text-[10px] font-semibold flex items-center justify-center ring-1 ring-[#FFFFFF]/25">{{ $initials ?: 'AD' }}</span>
                        <span class="text-xs font-medium text-[#36454F] group-hover:text-[#141B34] max-w-[90px] truncate hidden sm:inline transition-colors">{{ auth()->user()->name ?? 'Admin Snaptic' }}</span>
                        <svg class="w-3.5 h-3.5 text-[#36454F] group-hover:text-[#4E131D] group-hover:rotate-180 transition-transform duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div class="absolute right-0 top-full pt-2 w-52 opacity-0 invisible translate-y-1 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 transition-all duration-150 z-50">
                        <div class="p-2 rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_14px_34px_rgba(20,27,52,0.12)]">
                            <div class="px-3 py-2 border-b border-[#E7E2DA]/70 mb-1.5">
                                <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#4E131D]">Control Room</p>
                                <p class="text-xs font-semibold text-[#141B34] truncate mt-0.5">{{ auth()->user()->name ?? 'Admin Snaptic' }}</p>
                            </div>
                            <a href="{{ url('/') }}" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-[#36454F] hover:bg-[#F5EFEA] hover:bg-[#F5EFEA]/70 hover:text-[#141B34] transition-colors mb-1">
                                <x-snaptic-icon name="camera" class="w-4 h-4 shrink-0" />
                                <span>Buka Web Utama</span>
                            </a>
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
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 pt-10 pb-20">
        @if(session('success'))
            <div class="mb-6 bg-[#FFF8F0] border border-[#9E7B36] text-[#141B34] px-4 py-3 rounded-2xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer (Identik dengan halaman user) -->
    <footer class="border-t border-[#E7E2DA] bg-[#FFF8F0]/55 mt-12">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3 group cursor-pointer">
                <span class="w-8 h-8 rounded-full bg-[#4E131D] text-[#FFFFFF] ring-1 ring-[#FFFFFF]/25 flex items-center justify-center">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                </span>
                <div>
                    <span class="font-serif italic text-xl text-[#141B34]">Snaptic</span>
                    <span class="font-mono text-[10px] text-[#36454F] tracking-[0.22em] uppercase ml-2">Control Room</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-[#36454F]">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-[#4E131D]">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-[#4E131D]">&bull;</span>
                <span>&copy; {{ date('Y') }} Snaptic Studio</span>
            </div>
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
</body>
</html>