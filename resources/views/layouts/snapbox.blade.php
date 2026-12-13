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
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --teal-deep: #0E222B;
            --teal-mid: #163340;
            --glacier-bg: #F3F6F7;
            --champagne: #E8D5BE;
            --champagne-hover: #DFC6A7;
        }
        body {
            background-color: var(--glacier-bg);
            color: var(--teal-deep);
            overflow-x: hidden;
        }
        /* Champagne Pill Button with Circle Arrow */
        .btn-champagne {
            background-color: var(--champagne);
            color: var(--teal-deep);
            transition: transform 0.18s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-champagne:hover {
            background-color: var(--champagne-hover);
            box-shadow: 0 12px 26px -6px rgba(14, 34, 43, 0.35);
        }
        .btn-champagne:active { transform: scale(0.98); }

        /* Clean Glacier Card (Light Section) */
        .luxury-card {
            background: #FFFFFF;
            border: 1px solid #E2E9EC;
            box-shadow: 0 12px 30px -14px rgba(14, 34, 43, 0.08);
            transition: transform 0.24s ease, border-color 0.24s ease, box-shadow 0.24s ease;
        }
        .luxury-card:hover {
            transform: translateY(-3px);
            border-color: #B9CBD2;
            box-shadow: 0 20px 38px -14px rgba(14, 34, 43, 0.14);
        }

        /* Glass Lens Orb Accent (Lightweight Pure CSS) */
        .lens-orb {
            background: radial-gradient(130% 130% at 25% 20%, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0.04) 48%, rgba(14, 34, 43, 0.28) 100%);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(12px);
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.35), 0 20px 40px rgba(8, 20, 26, 0.35);
        }

        /* Header Navigation (No Underline, Soft Glass Pill on Active) */
        .nav-tab {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.9rem;
            border-radius: 9999px;
            color: rgba(243, 246, 247, 0.72);
            font-size: 0.8125rem;
            font-weight: 500;
            white-space: nowrap;
            transition: background-color 0.18s ease, color 0.18s ease;
        }
        .nav-tab:hover {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .nav-tab.is-active {
            color: #FFFFFF;
            font-weight: 600;
            background-color: rgba(255, 255, 255, 0.14);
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
<body class="min-h-screen flex flex-col antialiased selection:bg-[#E8D5BE] selection:text-[#0E222B]">

    <!-- Deep Midnight Teal Sticky Header (Blends Seamlessly with Hero) -->
    <header class="sticky top-0 z-50 bg-[#0E222B]/92 backdrop-blur-md border-b border-white/[0.08]">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-6">

            <!-- Left: Editorial Brand Mark -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                <span class="w-8 h-8 rounded-full bg-white/10 border border-white/20 text-[#E8D5BE] flex items-center justify-center group-hover:bg-[#E8D5BE] group-hover:text-[#0E222B] transition-colors">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 group-hover:rotate-45 transition-transform duration-500" />
                </span>
                <div class="flex flex-col leading-none">
                    <span class="font-serif italic text-[23px] tracking-tight text-white">Snaptic</span>
                    <span class="font-mono text-[8px] tracking-[0.28em] text-[#E8D5BE]/80 uppercase mt-0.5">Studio</span>
                </div>
            </a>

            <!-- Center: Clean Glass Pill Nav (No Bottom Border) -->
            <nav class="hidden md:flex items-center gap-1.5">
                @guest
                    <a href="{{ route('landing') }}#beranda" data-spy="beranda" class="nav-tab is-active">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#E8D5BE] opacity-0 scale-50 transition-all"></span>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('landing') }}#katalog" data-spy="katalog" class="nav-tab">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#E8D5BE] opacity-0 scale-50 transition-all"></span>
                        <span>Katalog Frame</span>
                    </a>
                    <a href="{{ route('landing') }}#pengalaman" data-spy="pengalaman" class="nav-tab">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#E8D5BE] opacity-0 scale-50 transition-all"></span>
                        <span>Pengalaman Studio</span>
                    </a>
                    <a href="{{ route('landing') }}#faq" data-spy="faq" class="nav-tab">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#E8D5BE] opacity-0 scale-50 transition-all"></span>
                        <span>Panduan</span>
                    </a>
                @else
                    <a href="{{ route('landing') }}" class="nav-tab {{ request()->routeIs('landing') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#E8D5BE] opacity-0 scale-50 transition-all"></span>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('frames.index') }}" class="nav-tab {{ request()->routeIs('frames.*') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#E8D5BE] opacity-0 scale-50 transition-all"></span>
                        <span>Katalog Frame</span>
                    </a>
                    <a href="{{ route('photobooth.booth') }}" class="nav-tab {{ request()->routeIs('photobooth.*') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#E8D5BE] opacity-0 scale-50 transition-all"></span>
                        <span>Bilik Foto</span>
                    </a>
                    <a href="{{ route('gallery.index') }}" class="nav-tab {{ request()->routeIs('gallery.*') ? 'is-active' : '' }}">
                        <span class="nav-dot w-1.5 h-1.5 rounded-full bg-[#E8D5BE] opacity-0 scale-50 transition-all"></span>
                        <span>Galeri Saya</span>
                    </a>
                @endguest
            </nav>

            <!-- Right: Champagne Pill Button with Circle Arrow + Account -->
            <div class="flex items-center gap-3 shrink-0">
                @guest
                    <a href="{{ route('login') }}" class="px-3 py-1.5 text-xs font-medium text-white/80 hover:text-white whitespace-nowrap transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn-champagne inline-flex items-center gap-2.5 pl-4 pr-1.5 py-1.5 rounded-full text-xs font-semibold tracking-wide whitespace-nowrap">
                        <span>Mulai Foto</span>
                        <span class="w-6 h-6 rounded-full bg-[#0E222B] text-[#E8D5BE] flex items-center justify-center">
                            <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
                        </span>
                    </a>
                @else
                    <a href="{{ route('photobooth.booth') }}"
                       class="btn-champagne hidden sm:inline-flex items-center gap-2.5 pl-4 pr-1.5 py-1.5 rounded-full text-xs font-semibold tracking-wide whitespace-nowrap">
                        <span>Mulai Foto</span>
                        <span class="w-6 h-6 rounded-full bg-[#0E222B] text-[#E8D5BE] flex items-center justify-center">
                            <x-snaptic-icon name="arrow-right" class="w-3.5 h-3.5" />
                        </span>
                    </a>

                    <div class="relative" id="profile-dropdown-wrapper">
                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full bg-white/[0.08] border border-white/15 hover:border-[#E8D5BE]/60 transition cursor-pointer">
                            <span class="relative w-6 h-6 rounded-full bg-[#E8D5BE] text-[#0E222B] font-mono font-semibold text-[10px] flex items-center justify-center">
                                {{ $initials }}
                                @if(auth()->user()->role === 'admin')
                                    <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-emerald-400 ring-2 ring-[#0E222B]" title="Admin Studio"></span>
                                @endif
                            </span>
                            <span class="hidden lg:inline text-xs font-medium text-white max-w-[85px] truncate">{{ $words[0] }}</span>
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full pt-2.5 w-60 z-50">
                            <div class="bg-[#122934] border border-white/15 text-white rounded-2xl shadow-[0_24px_48px_rgba(6,16,20,0.45)] py-1.5 overflow-hidden">
                                <div class="px-4 py-2.5 border-b border-white/10">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                                        @if(auth()->user()->role === 'admin')
                                            <span class="font-mono text-[9px] px-1.5 py-0.5 rounded bg-[#E8D5BE]/20 text-[#E8D5BE]">ADMIN</span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-[10px] text-white/60 truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>

                                <div class="md:hidden p-1.5 border-b border-white/10 space-y-0.5">
                                    <a href="{{ route('landing') }}" class="block px-3 py-1.5 rounded-lg text-xs text-white/85 hover:bg-white/10">Beranda</a>
                                    <a href="{{ route('frames.index') }}" class="block px-3 py-1.5 rounded-lg text-xs text-white/85 hover:bg-white/10">Katalog Frame</a>
                                    <a href="{{ route('photobooth.booth') }}" class="block px-3 py-1.5 rounded-lg text-xs text-white/85 hover:bg-white/10">Bilik Foto</a>
                                    <a href="{{ route('gallery.index') }}" class="block px-3 py-1.5 rounded-lg text-xs text-white/85 hover:bg-white/10">Galeri Saya</a>
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <div class="p-1.5 border-b border-white/10">
                                        <a href="{{ route('admin.dashboard') }}"
                                           class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-[#E8D5BE] hover:bg-white/10 transition">
                                            <span>Panel Admin Studio</span>
                                            <span class="font-mono">&rarr;</span>
                                        </a>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('logout') }}" class="p-1.5">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-rose-300 hover:bg-rose-950/50 transition cursor-pointer">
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
                <div class="bg-[#0E222B] border border-[#E8D5BE]/40 text-white px-4 py-3 rounded-2xl text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Deep Midnight Teal Editorial Footer -->
    <footer class="bg-[#0E222B] text-white border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-white/10 border border-white/20 text-[#E8D5BE] flex items-center justify-center">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                </span>
                <div>
                    <span class="font-serif italic text-xl text-white">Snaptic</span>
                    <span class="font-mono text-[10px] text-[#E8D5BE]/80 tracking-[0.22em] uppercase ml-2">Photobooth Studio</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-white/65">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-[#E8D5BE]/50">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-[#E8D5BE]/50">&bull;</span>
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