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
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,500&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --bg-ivory: #F8F5F0;
            --surface-sand: #EDE6DD;
            --ink-primary: #1B1416;
            --accent-burgundy: #6E1F2F;
            --accent-burgundy-hover: #581724;
            --text-muted: #9A8F89;
            --border-sand: #E2D9CE;
        }
        body {
            background-color: var(--bg-ivory);
            color: var(--ink-primary);
            overflow-x: hidden;
        }
        /* Editorial Burgundy Accent Text */
        .text-burgundy-italic {
            color: var(--accent-burgundy);
        }
        /* Clean Editorial Card (Warm Sand & Crisp Ivory) */
        .luxury-card {
            background: #FFFFFF;
            border: 1px solid var(--border-sand);
            box-shadow: 0 10px 28px -14px rgba(27, 20, 22, 0.06);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }
        .luxury-card:hover {
            transform: translateY(-2px);
            border-color: #C9BCAF;
            box-shadow: 0 18px 36px -14px rgba(110, 31, 47, 0.10);
        }
        /* Deep Burgundy Pill Button */
        .btn-burgundy {
            background-color: var(--accent-burgundy);
            color: #F8F5F0;
            box-shadow: 0 8px 20px -6px rgba(110, 31, 47, 0.35);
            transition: transform 0.16s ease, background-color 0.18s ease, box-shadow 0.18s ease;
        }
        .btn-burgundy:hover {
            background-color: var(--accent-burgundy-hover);
            box-shadow: 0 12px 24px -6px rgba(110, 31, 47, 0.45);
        }
        .btn-burgundy:active { transform: scale(0.98); }

        /* Clean Minimalist Navigation (No Underline, Soft Sand Pill on Active) */
        .nav-tab {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.9rem;
            border-radius: 9999px;
            color: #6B615C;
            font-size: 0.8125rem;
            font-weight: 500;
            white-space: nowrap;
            transition: background-color 0.16s ease, color 0.16s ease;
        }
        .nav-tab:hover {
            color: var(--ink-primary);
            background-color: rgba(237, 230, 221, 0.6);
        }
        .nav-tab.is-active {
            color: var(--accent-burgundy);
            font-weight: 600;
            background-color: var(--surface-sand);
        }
        .nav-tab.is-active .nav-dot {
            opacity: 1;
            transform: scale(1);
        }

        @keyframes floatY {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(-1.2deg); }
            50% { transform: translate3d(0, -6px, 0) rotate(1.2deg); }
        }
        .animate-float { animation: floatY 6s ease-in-out infinite; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-[#6E1F2F] selection:text-[#F8F5F0]">

    <!-- Clean Ivory & Burgundy Sticky Header -->
    <header class="sticky top-0 z-50 bg-[#F8F5F0]/92 backdrop-blur-md border-b border-[#E2D9CE]">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-6">

            <!-- Left: Burgundy Aperture Mark + Brand -->
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group shrink-0">
                <span class="w-8 h-8 rounded-xl bg-[#6E1F2F] text-[#F8F5F0] flex items-center justify-center group-hover:bg-[#1B1416] transition-colors">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 group-hover:rotate-45 transition-transform duration-500" />
                </span>
                <div class="flex items-baseline gap-2">
                    <span class="font-serif italic text-[24px] leading-none text-[#1B1416]">Snaptic</span>
                    <span class="hidden sm:inline font-mono text-[9px] tracking-[0.26em] text-[#9A8F89] uppercase">Studio</span>
                </div>
            </a>

            <!-- Center: Clean Open Pill Navigation (No Underline) -->
            <nav class="hidden md:flex items-center gap-1.5">
                @guest
                    <a href="{{ route('landing') }}#beranda" data-spy="beranda" class="nav-tab is-active">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#6E1F2F] opacity-0 scale-50 transition-all"></span>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('landing') }}#katalog" data-spy="katalog" class="nav-tab">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#6E1F2F] opacity-0 scale-50 transition-all"></span>
                        <span>Katalog Frame</span>
                    </a>
                    <a href="{{ route('landing') }}#pengalaman" data-spy="pengalaman" class="nav-tab">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#6E1F2F] opacity-0 scale-50 transition-all"></span>
                        <span>Fitur Studio</span>
                    </a>
                    <a href="{{ route('landing') }}#faq" data-spy="faq" class="nav-tab">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#6E1F2F] opacity-0 scale-50 transition-all"></span>
                        <span>Panduan</span>
                    </a>
                @else
                    <a href="{{ route('landing') }}" class="nav-tab {{ request()->routeIs('landing') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#6E1F2F] opacity-0 scale-50 transition-all"></span>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('frames.index') }}" class="nav-tab {{ request()->routeIs('frames.*') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#6E1F2F] opacity-0 scale-50 transition-all"></span>
                        <span>Katalog Frame</span>
                    </a>
                    <a href="{{ route('photobooth.booth') }}" class="nav-tab {{ request()->routeIs('photobooth.*') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#6E1F2F] opacity-0 scale-50 transition-all"></span>
                        <span>Bilik Foto</span>
                    </a>
                    <a href="{{ route('gallery.index') }}" class="nav-tab {{ request()->routeIs('gallery.*') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#6E1F2F] opacity-0 scale-50 transition-all"></span>
                        <span>Galeri Saya</span>
                    </a>
                @endguest
            </nav>

            <!-- Right: Burgundy CTA & Clean Account Pill -->
            <div class="flex items-center gap-3 shrink-0">
                @guest
                    <a href="{{ route('login') }}" class="px-3 py-1.5 text-xs font-medium text-[#6B615C] hover:text-[#1B1416] whitespace-nowrap transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn-burgundy inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-medium whitespace-nowrap">
                        <span>Mulai Foto</span>
                    </a>
                @else
                    <a href="{{ route('photobooth.booth') }}"
                       class="btn-burgundy hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-medium whitespace-nowrap">
                        <x-snaptic-icon name="plus" class="w-3.5 h-3.5" />
                        <span>Mulai Foto</span>
                    </a>

                    <div class="relative" id="profile-dropdown-wrapper">
                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full bg-[#EDE6DD] border border-[#E2D9CE] hover:border-[#6E1F2F]/40 transition cursor-pointer">
                            <span class="relative w-6 h-6 rounded-full bg-[#6E1F2F] text-[#F8F5F0] font-mono text-[10px] flex items-center justify-center">
                                {{ $initials }}
                                @if(auth()->user()->role === 'admin')
                                    <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-[#1B1416] ring-2 ring-[#EDE6DD]" title="Admin Studio"></span>
                                @endif
                            </span>
                            <span class="hidden lg:inline text-xs font-medium text-[#1B1416] max-w-[85px] truncate">{{ $words[0] }}</span>
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full pt-2.5 w-60 z-50">
                            <div class="bg-white border border-[#E2D9CE] rounded-2xl shadow-[0_20px_40px_-12px_rgba(27,20,22,0.12)] py-1.5 overflow-hidden">
                                <div class="px-4 py-2.5 border-b border-[#EDE6DD]">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-semibold text-[#1B1416] truncate">{{ auth()->user()->name }}</p>
                                        @if(auth()->user()->role === 'admin')
                                            <span class="font-mono text-[9px] px-1.5 py-0.5 rounded bg-[#6E1F2F]/10 text-[#6E1F2F] font-semibold">ADMIN</span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-[10px] text-[#9A8F89] truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>

                                <div class="md:hidden p-1.5 border-b border-[#EDE6DD] space-y-0.5">
                                    <a href="{{ route('landing') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-[#1B1416] hover:bg-[#EDE6DD]">Beranda</a>
                                    <a href="{{ route('frames.index') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-[#1B1416] hover:bg-[#EDE6DD]">Katalog Frame</a>
                                    <a href="{{ route('photobooth.booth') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-[#1B1416] hover:bg-[#EDE6DD]">Bilik Foto</a>
                                    <a href="{{ route('gallery.index') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-[#1B1416] hover:bg-[#EDE6DD]">Galeri Saya</a>
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <div class="p-1.5 border-b border-[#EDE6DD]">
                                        <a href="{{ route('admin.dashboard') }}"
                                           class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-[#6E1F2F] hover:bg-[#EDE6DD]/70 transition">
                                            <span>Panel Admin Studio</span>
                                            <span class="font-mono">&rarr;</span>
                                        </a>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('logout') }}" class="p-1.5">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-[#6E1F2F] hover:bg-[#6E1F2F]/10 transition cursor-pointer">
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
                <div class="bg-[#EDE6DD] border border-[#C9BCAF] text-[#1B1416] px-4 py-3 rounded-2xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Ivory & Warm Sand Footer -->
    <footer class="border-t border-[#E2D9CE] bg-[#EDE6DD]/55 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-[#6E1F2F] text-[#F8F5F0] flex items-center justify-center">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                </span>
                <div>
                    <span class="font-serif italic text-xl text-[#1B1416]">Snaptic</span>
                    <span class="font-mono text-[10px] text-[#9A8F89] tracking-[0.22em] uppercase ml-2">Photobooth Studio</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-[#9A8F89]">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-[#C9BCAF]">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-[#C9BCAF]">&bull;</span>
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