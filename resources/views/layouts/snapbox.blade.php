<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Snaptic — Editorial Photobooth Studio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Instrument Serif', 'serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --bg-alabaster: #FBF9F5;
            --surface-cream: #F4EFE8;
            --ink-espresso: #181512;
            --ink-muted: #6E665F;
            --accent-bronze: #9A7B56;
            --border-sand: #E6DFD5;
        }
        body {
            background-color: var(--bg-alabaster);
            color: var(--ink-espresso);
            overflow-x: hidden;
        }
        /* Luxury Champagne-Bronze Accent Text */
        .text-studio-gradient {
            background: linear-gradient(135deg, #181512 0%, #7C603E 55%, #9A7B56 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        /* Quiet Luxury Editorial Card */
        .luxury-card {
            background: #FFFFFF;
            border: 1px solid var(--border-sand);
            box-shadow: 0 10px 30px -15px rgba(24, 21, 18, 0.06);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .luxury-card:hover {
            transform: translateY(-2px);
            border-color: #CBBBA6;
            box-shadow: 0 18px 36px -16px rgba(24, 21, 18, 0.10);
        }
        /* Refined Espresso Primary Button */
        .btn-luxury-primary {
            background: var(--ink-espresso);
            color: #FBF9F5;
            box-shadow: 0 8px 20px -6px rgba(24, 21, 18, 0.25);
            transition: transform 0.15s ease, background-color 0.2s ease;
        }
        .btn-luxury-primary:hover { background: #2D2823; }
        .btn-luxury-primary:active { transform: scale(0.98); }

        /* Clean Minimalist Nav Item (No Underline, Soft Sand Pill on Active) */
        .nav-tab {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.9rem;
            border-radius: 9999px;
            color: var(--ink-muted);
            font-size: 0.8125rem;
            font-weight: 500;
            white-space: nowrap;
            transition: background-color 0.18s ease, color 0.18s ease;
        }
        .nav-tab:hover {
            color: var(--ink-espresso);
            background-color: rgba(239, 233, 224, 0.55);
        }
        .nav-tab.is-active {
            color: var(--ink-espresso);
            font-weight: 600;
            background-color: #EFE9E0;
        }
        .nav-tab.is-active .nav-dot {
            opacity: 1;
            transform: scale(1);
        }

        @keyframes floatY {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(-1.2deg); }
            50% { transform: translate3d(0, -6px, 0) rotate(1.2deg); }
        }
        @keyframes marquee {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .animate-float { animation: floatY 6s ease-in-out infinite; }
        .animate-marquee { display: flex; width: max-content; animation: marquee 36s linear infinite; }
        .animate-marquee:hover { animation-play-state: paused; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-[#9A7B56] selection:text-white">

    <!-- Clean Flush Editorial Header (No Double Boxes, No Underline) -->
    <header class="sticky top-0 z-50 bg-[#FBF9F5]/90 backdrop-blur-md border-b border-[#E6DFD5]">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-6">

            <!-- Left: Refined Brand Mark -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                <span class="w-8 h-8 rounded-full bg-[#181512] text-[#FBF9F5] flex items-center justify-center group-hover:bg-[#9A7B56] transition-colors">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 group-hover:rotate-45 transition-transform duration-500" />
                </span>
                <div class="flex items-baseline gap-2">
                    <span class="font-serif italic text-[24px] leading-none text-[#181512]">Snaptic</span>
                    <span class="hidden sm:inline font-mono text-[9px] tracking-[0.26em] text-[#9A7B56] uppercase">Studio</span>
                </div>
            </a>

            <!-- Center: Clean Open Navigation (Soft Sand Pill Active, No Bottom Border) -->
            <nav class="hidden md:flex items-center gap-1.5">
                @guest
                    <a href="{{ route('landing') }}#beranda" data-spy="beranda" class="nav-tab is-active">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#9A7B56] opacity-0 scale-50 transition-all"></span>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('landing') }}#fitur" data-spy="fitur" class="nav-tab">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#9A7B56] opacity-0 scale-50 transition-all"></span>
                        <span>Fitur Studio</span>
                    </a>
                    <a href="{{ route('landing') }}#showcase" data-spy="showcase" class="nav-tab">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#9A7B56] opacity-0 scale-50 transition-all"></span>
                        <span>Hasil Cetak</span>
                    </a>
                    <a href="{{ route('landing') }}#frame-populer" data-spy="frame-populer" class="nav-tab">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#9A7B56] opacity-0 scale-50 transition-all"></span>
                        <span>Katalog</span>
                    </a>
                @else
                    <a href="{{ route('landing') }}" class="nav-tab {{ request()->routeIs('landing') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#9A7B56] opacity-0 scale-50 transition-all"></span>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('frames.index') }}" class="nav-tab {{ request()->routeIs('frames.*') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#9A7B56] opacity-0 scale-50 transition-all"></span>
                        <span>Katalog Frame</span>
                    </a>
                    <a href="{{ route('photobooth.booth') }}" class="nav-tab {{ request()->routeIs('photobooth.*') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#9A7B56] opacity-0 scale-50 transition-all"></span>
                        <span>Bilik Foto</span>
                    </a>
                    <a href="{{ route('gallery.index') }}" class="nav-tab {{ request()->routeIs('gallery.*') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#9A7B56] opacity-0 scale-50 transition-all"></span>
                        <span>Galeri Saya</span>
                    </a>
                @endguest
            </nav>

            <!-- Right: Clean Action & Account -->
            <div class="flex items-center gap-3 shrink-0">
                @guest
                    <a href="{{ route('login') }}" class="px-3 py-1.5 text-xs font-medium text-[#6E665F] hover:text-[#181512] whitespace-nowrap transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn-luxury-primary inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-medium whitespace-nowrap">
                        <span>Mulai Foto</span>
                    </a>
                @else
                    <a href="{{ route('photobooth.booth') }}"
                       class="btn-luxury-primary hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-medium whitespace-nowrap">
                        <x-snaptic-icon name="plus" class="w-3.5 h-3.5 text-[#D6C3AA]" />
                        <span>Mulai Foto</span>
                    </a>

                    <div class="relative" id="profile-dropdown-wrapper">
                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full bg-[#F4EFE8] border border-[#E6DFD5] hover:border-[#9A7B56] transition cursor-pointer">
                            <span class="relative w-6 h-6 rounded-full bg-[#181512] text-[#FBF9F5] font-mono text-[10px] flex items-center justify-center">
                                {{ $initials }}
                                @if(auth()->user()->role === 'admin')
                                    <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-[#9A7B56] ring-2 ring-[#F4EFE8]" title="Admin Studio"></span>
                                @endif
                            </span>
                            <span class="hidden lg:inline text-xs font-medium text-[#181512] max-w-[85px] truncate">{{ $words[0] }}</span>
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full pt-2.5 w-60 z-50">
                            <div class="bg-white border border-[#E6DFD5] rounded-2xl shadow-[0_20px_40px_-12px_rgba(24,21,18,0.12)] py-1.5 overflow-hidden">
                                <div class="px-4 py-2.5 border-b border-[#F4EFE8]">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-semibold text-[#181512] truncate">{{ auth()->user()->name }}</p>
                                        @if(auth()->user()->role === 'admin')
                                            <span class="font-mono text-[9px] px-1.5 py-0.5 rounded bg-[#F4EFE8] text-[#9A7B56]">ADMIN</span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-[10px] text-[#6E665F] truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>

                                <div class="md:hidden p-1.5 border-b border-[#F4EFE8] space-y-0.5">
                                    <a href="{{ route('landing') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-[#181512] hover:bg-[#F4EFE8]">Beranda</a>
                                    <a href="{{ route('frames.index') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-[#181512] hover:bg-[#F4EFE8]">Katalog Frame</a>
                                    <a href="{{ route('photobooth.booth') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-[#181512] hover:bg-[#F4EFE8]">Bilik Foto</a>
                                    <a href="{{ route('gallery.index') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-[#181512] hover:bg-[#F4EFE8]">Galeri Saya</a>
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <div class="p-1.5 border-b border-[#F4EFE8]">
                                        <a href="{{ route('admin.dashboard') }}"
                                           class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-[#7C603E] hover:bg-[#F4EFE8] transition">
                                            <span>Panel Admin Studio</span>
                                            <span class="font-mono">&rarr;</span>
                                        </a>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('logout') }}" class="p-1.5">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-rose-700 hover:bg-rose-50 transition cursor-pointer">
                                        <span>Keluar Akun</span>
                                        <span class="font-mono">&rarr;</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-6 mt-6">
                <div class="bg-[#F4EFE8] border border-[#CBBBA6] text-[#181512] px-4 py-3 rounded-2xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Editorial Alabaster Footer -->
    <footer class="border-t border-[#E6DFD5] bg-[#F4EFE8]/60 mt-24">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#181512] text-[#FBF9F5] flex items-center justify-center">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                </span>
                <div>
                    <span class="font-serif italic text-xl text-[#181512]">Snaptic</span>
                    <span class="font-mono text-[10px] text-[#9A7B56] tracking-[0.22em] uppercase ml-2">Photobooth Studio</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-[#6E665F]">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-[#CBBBA6]">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-[#CBBBA6]">&bull;</span>
                <span>&copy; {{ date('Y') }} Snaptic Studio</span>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const pBtn = document.getElementById('profile-dropdown-btn');
            const pMenu = document.getElementById('profile-dropdown-menu');
            const pWrap = document.getElementById('profile-dropdown-wrapper');
            if (pBtn && pMenu && pWrap) {
                pBtn.addEventListener('click', e => { e.stopPropagation(); pMenu.classList.toggle('hidden'); });
                document.addEventListener('click', e => { if (!pWrap.contains(e.target)) pMenu.classList.add('hidden'); });
            }

            const sections = document.querySelectorAll('section[id]');
            const spyLinks = document.querySelectorAll('[data-spy]');
            if (sections.length && spyLinks.length) {
                window.addEventListener('scroll', () => {
                    let current = 'beranda';
                    const y = window.scrollY + 180;
                    sections.forEach(sec => {
                        if (y >= sec.offsetTop) current = sec.id;
                    });
                    spyLinks.forEach(link => {
                        link.classList.toggle('is-active', link.dataset.spy === current);
                    });
                }, { passive: true });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>