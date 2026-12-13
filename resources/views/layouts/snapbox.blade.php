<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Snaptic — Photobooth Studio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,soft,wght@0,9..144,100,600;0,9..144,100,700;1,9..144,100,500;1,9..144,100,600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Fraunces', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background:
                radial-gradient(ellipse 80% 45% at 50% -5%, rgba(148, 163, 184, 0.12) 0%, transparent 65%),
                radial-gradient(circle at 85% 40%, rgba(100, 116, 139, 0.08) 0%, transparent 50%),
                linear-gradient(180deg, #11141D 0%, #0D1017 55%, #0B0D13 100%);
            background-color: #0B0D13;
            color: #F8FAFC;
            overflow-x: hidden;
        }
        .text-studio-gradient {
            background: linear-gradient(135deg, #FFFFFF 0%, #E2E8F0 52%, #94A3B8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .luxury-card {
            background: linear-gradient(165deg, rgba(27, 31, 45, 0.88) 0%, rgba(19, 22, 32, 0.94) 70%, rgba(15, 18, 26, 0.98) 100%);
            border: 1px solid rgba(226, 232, 240, 0.09);
            box-shadow:
                0 20px 40px -15px rgba(5, 7, 11, 0.75),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.07);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .luxury-card:hover {
            transform: translateY(-3px);
            border-color: rgba(203, 213, 225, 0.28);
            box-shadow:
                0 26px 48px -12px rgba(5, 7, 11, 0.85),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.13);
        }
        .btn-luxury-primary {
            background: linear-gradient(135deg, #FFFFFF 0%, #F1F5F9 60%, #E2E8F0 100%);
            color: #0F172A;
            box-shadow:
                0 10px 24px -6px rgba(5, 7, 11, 0.75),
                inset 0 1px 0 0 #FFFFFF;
            transition: transform 0.18s ease, filter 0.18s ease;
        }
        .btn-luxury-primary:hover { filter: brightness(1.03); }
        .btn-luxury-primary:active { transform: scale(0.97); }

        /* Nav Tab: Kotak saat di-hover, Kotak + Les Pembeda saat Active */
        .nav-tab {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.9rem;
            border-radius: 0.75rem;
            border: 1px solid transparent;
            color: #94A3B8;
            font-size: 0.8125rem;
            font-weight: 500;
            transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease;
        }
        .nav-tab:hover {
            color: #F8FAFC;
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(226, 232, 240, 0.16);
        }
        .nav-tab.is-active {
            color: #FFFFFF;
            font-weight: 600;
            background-color: #1F2434;
            border-color: rgba(203, 213, 225, 0.32);
            box-shadow: 0 4px 12px rgba(5, 7, 11, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }
        .nav-tab.is-active::after {
            content: '';
            position: absolute;
            left: 0.85rem;
            right: 0.85rem;
            bottom: -1px;
            height: 2.5px;
            border-radius: 9999px;
            background: linear-gradient(90deg, #CBD5E1 0%, #FFFFFF 50%, #CBD5E1 100%);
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
<body class="min-h-screen flex flex-col antialiased selection:bg-slate-300 selection:text-slate-950">

    <!-- Floating Pill Studio Header (Inspired by Clean SaaS Pill Bar, Matched to Slate-Obsidian Theme) -->
    <header class="sticky top-0 z-50 pt-3.5 px-4 sm:px-6 pointer-events-none">
        <div class="max-w-7xl mx-auto pointer-events-auto rounded-2xl bg-[#131621]/92 backdrop-blur-md border border-white/[0.11] shadow-[0_16px_36px_rgba(5,7,11,0.82),inset_0_1px_0_rgba(255,255,255,0.06)] px-3.5 sm:px-5 h-16 flex items-center justify-between gap-4">

            <!-- Left: Crisp Brand Emblem -->
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group shrink-0 pl-1">
                <span class="w-9 h-9 rounded-xl bg-[#1E2333] border border-slate-300/30 text-white flex items-center justify-center shadow-inner group-hover:border-white/60 transition-colors">
                    <x-snaptic-icon name="aperture" class="w-5 h-5 group-hover:rotate-45 transition-transform duration-500" />
                </span>
                <div class="flex items-baseline gap-1.5">
                    <span class="font-serif italic text-[21px] font-bold tracking-tight text-white">Snaptic</span>
                    <span class="hidden xl:inline font-mono text-[9px] tracking-[0.24em] text-slate-400 uppercase">Studio</span>
                </div>
            </a>

            <!-- Center: Pill Group with Hover Box & Active Bottom Bar (Les Pembeda) -->
            <nav class="hidden md:flex items-center gap-1.5 p-1 rounded-xl bg-[#0D1017]/85 border border-white/[0.06]">
                @guest
                    <a href="{{ route('landing') }}#beranda" data-spy="beranda" class="nav-tab is-active">
                        <x-snaptic-icon name="home" class="w-3.5 h-3.5" />
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('landing') }}#fitur" data-spy="fitur" class="nav-tab">
                        <x-snaptic-icon name="sparkle" class="w-3.5 h-3.5" />
                        <span>Fitur Studio</span>
                    </a>
                    <a href="{{ route('landing') }}#showcase" data-spy="showcase" class="nav-tab">
                        <x-snaptic-icon name="camera" class="w-3.5 h-3.5" />
                        <span>Hasil Cetak</span>
                    </a>
                    <a href="{{ route('landing') }}#frame-populer" data-spy="frame-populer" class="nav-tab">
                        <x-snaptic-icon name="frames" class="w-3.5 h-3.5" />
                        <span>Katalog Frame</span>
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
            </nav>

            <!-- Right: Quick Action CTA + Clean Profile Pill -->
            <div class="flex items-center gap-2.5 shrink-0">
                @guest
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-white/[0.05] transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn-luxury-primary inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold">
                        <x-snaptic-icon name="plus" class="w-3.5 h-3.5" />
                        <span>Mulai Foto</span>
                    </a>
                @else
                    <a href="{{ route('photobooth.booth') }}"
                       class="btn-luxury-primary hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold">
                        <x-snaptic-icon name="plus" class="w-3.5 h-3.5" />
                        <span>Mulai Foto</span>
                    </a>

                    <!-- Profile Avatar Dropdown (Admin tucked neatly inside) -->
                    <div class="relative" id="profile-dropdown-wrapper">
                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="flex items-center gap-2 p-1 pr-2.5 rounded-xl bg-[#1A1E2B] border border-white/10 hover:border-slate-300/35 transition cursor-pointer">
                            <span class="relative w-8 h-8 rounded-lg bg-[#252B3D] text-white font-mono font-semibold text-xs flex items-center justify-center border border-white/10">
                                {{ $initials }}
                                @if(auth()->user()->role === 'admin')
                                    <span class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-emerald-400 ring-2 ring-[#131621]" title="Admin Studio"></span>
                                @endif
                            </span>
                            <span class="hidden lg:inline text-xs font-medium text-slate-200 max-w-[85px] truncate">{{ $words[0] }}</span>
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full pt-2.5 w-60 z-50">
                            <div class="bg-[#151924] border border-white/12 rounded-2xl shadow-[0_24px_48px_rgba(5,7,11,0.92)] py-1.5 overflow-hidden">
                                <div class="px-4 py-2.5 border-b border-white/[0.08]">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                                        @if(auth()->user()->role === 'admin')
                                            <span class="font-mono text-[9px] px-1.5 py-0.5 rounded bg-white/10 text-slate-200">ADMIN</span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-[10px] text-slate-400 truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>

                                <!-- Mobile Nav Links inside Dropdown for small screens -->
                                <div class="md:hidden p-1.5 border-b border-white/[0.08] space-y-0.5">
                                    <a href="{{ route('landing') }}" class="block px-3 py-1.5 rounded-lg text-xs text-slate-300 hover:bg-white/[0.06]">Beranda</a>
                                    <a href="{{ route('frames.index') }}" class="block px-3 py-1.5 rounded-lg text-xs text-slate-300 hover:bg-white/[0.06]">Koleksi Frame</a>
                                    <a href="{{ route('photobooth.booth') }}" class="block px-3 py-1.5 rounded-lg text-xs text-slate-300 hover:bg-white/[0.06]">Bilik Foto</a>
                                    <a href="{{ route('gallery.index') }}" class="block px-3 py-1.5 rounded-lg text-xs text-slate-300 hover:bg-white/[0.06]">Galeri Saya</a>
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <div class="p-1.5 border-b border-white/[0.08]">
                                        <a href="{{ route('admin.dashboard') }}"
                                           class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-slate-200 hover:bg-white/[0.06] transition">
                                            <span>Panel Admin Studio</span>
                                            <span class="font-mono">&rarr;</span>
                                        </a>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('logout') }}" class="p-1.5">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-rose-300 hover:bg-rose-950/50 hover:text-rose-200 transition cursor-pointer">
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
                <div class="bg-emerald-950/85 border border-emerald-400/25 text-emerald-200 px-4 py-3 rounded-2xl text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Studio -->
    <footer class="border-t border-white/[0.08] bg-[#0B0D13] mt-24">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-[#1E2333] border border-slate-300/30 text-white flex items-center justify-center">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                </span>
                <div>
                    <span class="font-serif italic text-base font-bold text-white">Snaptic</span>
                    <span class="font-mono text-[10px] text-slate-400 tracking-[0.2em] uppercase ml-2">Photobooth Studio</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-slate-400">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-white/20">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-white/20">&bull;</span>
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

            // Scroll Spy untuk tamu di landing page agar les pembeda (is-active) ikut berpindah halus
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