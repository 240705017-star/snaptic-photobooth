<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Snaptic — Self-Photo & Strip Booth Studio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Bricolage Grotesque', 'sans-serif'],
                        display: ['Bricolage Grotesque', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #FAFAFC;
            background-image:
                radial-gradient(ellipse 75% 40% at 50% -5%, rgba(99, 102, 241, 0.08) 0%, transparent 65%),
                radial-gradient(#E2E8F0 0.85px, transparent 0.85px);
            background-size: 100% 100%, 22px 22px;
            color: #111827;
            overflow-x: hidden;
        }
        /* Gen-Z Fresh Indigo-Slate Gradient */
        .text-studio-gradient {
            background: linear-gradient(135deg, #111827 0%, #4F46E5 55%, #0EA5E9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        /* Clean White Tactile Card */
        .luxury-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            box-shadow:
                0 14px 32px -12px rgba(15, 23, 42, 0.08),
                0 2px 6px -1px rgba(15, 23, 42, 0.04);
            transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.22s ease, box-shadow 0.22s ease;
        }
        .luxury-card:hover {
            transform: translateY(-3px);
            border-color: #C7D2FE;
            box-shadow:
                0 22px 40px -12px rgba(79, 70, 229, 0.12),
                0 4px 12px -2px rgba(15, 23, 42, 0.05);
        }
        /* Crisp Charcoal Primary Button */
        .btn-luxury-primary {
            background: #111827;
            color: #FFFFFF;
            box-shadow: 0 10px 22px -6px rgba(17, 24, 39, 0.35);
            transition: transform 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
        }
        .btn-luxury-primary:hover {
            background: #1F2937;
            box-shadow: 0 14px 26px -6px rgba(79, 70, 229, 0.28);
        }
        .btn-luxury-primary:active { transform: scale(0.97); }

        /* Nav Tab: Kotak saat di-hover, Kotak Putih + Les Pembeda saat Active */
        .nav-tab {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 0.9rem;
            border-radius: 0.75rem;
            border: 1px solid transparent;
            color: #64748B;
            font-size: 0.8125rem;
            font-weight: 600;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, box-shadow 0.16s ease;
        }
        .nav-tab:hover {
            color: #111827;
            background-color: #FFFFFF;
            border-color: #E2E8F0;
        }
        .nav-tab.is-active {
            color: #111827;
            font-weight: 700;
            background-color: #FFFFFF;
            border-color: #CBD5E1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }
        .nav-tab.is-active::after {
            content: '';
            position: absolute;
            left: 0.85rem;
            right: 0.85rem;
            bottom: -1px;
            height: 2.5px;
            border-radius: 9999px;
            background: #4F46E5;
        }

        @keyframes floatY {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(-1.5deg); }
            50% { transform: translate3d(0, -7px, 0) rotate(1.5deg); }
        }
        @keyframes marquee {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .animate-float { animation: floatY 5.5s ease-in-out infinite; }
        .animate-marquee { display: flex; width: max-content; animation: marquee 32s linear infinite; }
        .animate-marquee:hover { animation-play-state: paused; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-indigo-100 selection:text-indigo-900">

    <!-- Clean White Floating Pill Header (Balanced 3-Column Symmetry) -->
    <header class="sticky top-0 z-50 pt-3.5 px-4 sm:px-6 pointer-events-none">
        <div class="max-w-7xl mx-auto pointer-events-auto rounded-2xl bg-white/95 backdrop-blur-md border border-slate-200/90 shadow-[0_10px_28px_-8px_rgba(15,23,42,0.08)] px-4 sm:px-5 h-16 grid grid-cols-2 md:grid-cols-3 items-center gap-4">

            <!-- Left: Crisp Brand Identity -->
            <div class="flex items-center justify-start">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group shrink-0">
                    <span class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center shadow-xs group-hover:bg-indigo-600 transition-colors">
                        <x-snaptic-icon name="aperture" class="w-4.5 h-4.5 group-hover:rotate-45 transition-transform duration-500" />
                    </span>
                    <div class="flex items-center gap-2">
                        <span class="font-display text-[20px] font-extrabold tracking-tight text-slate-900">Snaptic</span>
                        <span class="hidden xl:inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200/80 font-mono text-[9px] font-semibold tracking-widest text-slate-500 uppercase">Studio</span>
                    </div>
                </a>
            </div>

            <!-- Center: True-Centered Navigation Pill -->
            <nav class="hidden md:flex items-center justify-center">
                <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100/90 border border-slate-200/75">
                    @guest
                        <a href="{{ route('landing') }}#beranda" data-spy="beranda" class="nav-tab is-active">
                            <x-snaptic-icon name="home" class="w-3.5 h-3.5" />
                            <span>Beranda</span>
                        </a>
                        <a href="{{ route('landing') }}#fitur" data-spy="fitur" class="nav-tab">
                            <x-snaptic-icon name="sparkle" class="w-3.5 h-3.5" />
                            <span>Fitur</span>
                        </a>
                        <a href="{{ route('landing') }}#showcase" data-spy="showcase" class="nav-tab">
                            <x-snaptic-icon name="camera" class="w-3.5 h-3.5" />
                            <span>Hasil Cetak</span>
                        </a>
                        <a href="{{ route('landing') }}#frame-populer" data-spy="frame-populer" class="nav-tab">
                            <x-snaptic-icon name="frames" class="w-3.5 h-3.5" />
                            <span>Katalog</span>
                        </a>
                    @else
                        <a href="{{ route('landing') }}" class="nav-tab {{ request()->routeIs('landing') ? 'is-active' : '' }}">
                            <x-snaptic-icon name="home" class="w-3.5 h-3.5" />
                            <span>Beranda</span>
                        </a>
                        <a href="{{ route('frames.index') }}" class="nav-tab {{ request()->routeIs('frames.*') ? 'is-active' : '' }}">
                            <x-snaptic-icon name="frames" class="w-3.5 h-3.5" />
                            <span>Koleksi Frame</span>
                        </a>
                        <a href="{{ route('photobooth.booth') }}" class="nav-tab {{ request()->routeIs('photobooth.*') ? 'is-active' : '' }}">
                            <x-snaptic-icon name="camera" class="w-3.5 h-3.5" />
                            <span>Bilik Foto</span>
                        </a>
                        <a href="{{ route('gallery.index') }}" class="nav-tab {{ request()->routeIs('gallery.*') ? 'is-active' : '' }}">
                            <x-snaptic-icon name="gallery" class="w-3.5 h-3.5" />
                            <span>Galeri Saya</span>
                        </a>
                    @endguest
                </div>
            </nav>

            <!-- Right: Unified Action & Profile Capsule -->
            <div class="flex items-center justify-end gap-2">
                @guest
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn-luxury-primary inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold">
                        <x-snaptic-icon name="plus" class="w-3.5 h-3.5" />
                        <span>Mulai Foto</span>
                    </a>
                @else
                    <!-- Unified Action + Account Capsule -->
                    <div class="relative flex items-center gap-1.5 p-1 rounded-xl bg-slate-100/90 border border-slate-200/80" id="profile-dropdown-wrapper">
                        <a href="{{ route('photobooth.booth') }}"
                           class="btn-luxury-primary hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-bold">
                            <x-snaptic-icon name="plus" class="w-3.5 h-3.5" />
                            <span>Mulai Foto</span>
                        </a>

                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="flex items-center gap-2 pl-1.5 pr-2.5 py-1 rounded-lg bg-white border border-slate-200/90 hover:border-slate-300 shadow-2xs transition cursor-pointer">
                            <span class="relative w-6 h-6 rounded-md bg-slate-900 text-white font-mono font-semibold text-[10px] flex items-center justify-center">
                                {{ $initials }}
                                @if(auth()->user()->role === 'admin')
                                    <span class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-white" title="Admin Studio"></span>
                                @endif
                            </span>
                            <span class="hidden lg:inline text-xs font-semibold text-slate-800 max-w-[80px] truncate">{{ $words[0] }}</span>
                            <svg class="w-3 h-3 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                            </svg>
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full pt-2.5 w-60 z-50">
                            <div class="bg-white border border-slate-200 rounded-2xl shadow-[0_20px_40px_-12px_rgba(15,23,42,0.16)] py-1.5 overflow-hidden">
                                <div class="px-4 py-2.5 border-b border-slate-100">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                        @if(auth()->user()->role === 'admin')
                                            <span class="font-mono text-[9px] px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-600 font-semibold">ADMIN</span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-[10px] text-slate-500 truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>

                                <div class="md:hidden p-1.5 border-b border-slate-100 space-y-0.5">
                                    <a href="{{ route('landing') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 hover:bg-slate-50">Beranda</a>
                                    <a href="{{ route('frames.index') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 hover:bg-slate-50">Koleksi Frame</a>
                                    <a href="{{ route('photobooth.booth') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 hover:bg-slate-50">Bilik Foto</a>
                                    <a href="{{ route('gallery.index') }}" class="block px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 hover:bg-slate-50">Galeri Saya</a>
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <div class="p-1.5 border-b border-slate-100">
                                        <a href="{{ route('admin.dashboard') }}"
                                           class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-indigo-600 hover:bg-indigo-50 transition">
                                            <span>Panel Admin Studio</span>
                                            <span class="font-mono">&rarr;</span>
                                        </a>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('logout') }}" class="p-1.5">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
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
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Clean White Studio Footer -->
    <footer class="border-t border-slate-200/80 bg-white mt-24">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-600 flex items-center justify-center">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                </span>
                <div>
                    <span class="font-display text-base font-extrabold text-slate-900">Snaptic</span>
                    <span class="font-mono text-[10px] text-slate-500 tracking-[0.2em] uppercase ml-2">Photobooth Studio</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-slate-500">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-slate-300">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-slate-300">&bull;</span>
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