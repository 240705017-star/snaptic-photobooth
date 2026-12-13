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
        <!-- Floating Editorial Pill Navbar -->
    <header class="sticky top-0 z-50 pt-4 px-4 sm:px-6 pointer-events-none">
        <div class="max-w-6xl mx-auto h-16 px-4 sm:px-6 rounded-full bg-[#F8F5F0]/90 backdrop-blur-md border border-[#E2D9CE]/80 shadow-[0_12px_32px_-12px_rgba(27,20,22,0.08)] flex items-center justify-between gap-4 pointer-events-auto">
            <!-- Brand / Logo -->
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group shrink-0">
                <span class="w-8 h-8 rounded-full bg-[#6E1F2F] text-[#F8F5F0] flex items-center justify-center group-hover:scale-105 transition-transform">
                    <x-snaptic-icon name="aperture" class="w-4 h-4" />
                </span>
                <span class="flex items-baseline gap-2">
                    <span class="font-serif italic text-xl font-medium tracking-tight text-[#1B1416]">Snaptic</span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.26em] text-[#9A8F89] hidden sm:inline">Studio</span>
                </span>
            </a>

            <!-- Center Pill Navigation -->
            <nav class="hidden md:flex items-center gap-1 text-[13px] font-medium">
                <a href="{{ route('home') }}"
                   class="px-4 py-1.5 rounded-full inline-flex items-center gap-2 transition-colors {{ request()->routeIs('home') ? 'bg-[#EDE6DD] text-[#6E1F2F] font-semibold' : 'text-[#5C534E] hover:text-[#1B1416] hover:bg-[#EDE6DD]/50' }}">
                    @if(request()->routeIs('home'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#6E1F2F]"></span>
                    @endif
                    <span>Beranda</span>
                </a>

                <a href="{{ auth()->check() ? route('frames.index') : route('home') . '#katalog' }}"
                   class="px-4 py-1.5 rounded-full inline-flex items-center gap-2 transition-colors {{ request()->routeIs('frames.*') ? 'bg-[#EDE6DD] text-[#6E1F2F] font-semibold' : 'text-[#5C534E] hover:text-[#1B1416] hover:bg-[#EDE6DD]/50' }}">
                    @if(request()->routeIs('frames.*'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#6E1F2F]"></span>
                    @endif
                    <span>Katalog Frame</span>
                </a>

                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="px-4 py-1.5 rounded-full inline-flex items-center gap-2 transition-colors {{ request()->routeIs('photobooth.*') ? 'bg-[#EDE6DD] text-[#6E1F2F] font-semibold' : 'text-[#5C534E] hover:text-[#1B1416] hover:bg-[#EDE6DD]/50' }}">
                    @if(request()->routeIs('photobooth.*'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#6E1F2F]"></span>
                    @endif
                    <span>Bilik Foto</span>
                </a>

                @auth
                    <a href="{{ route('gallery.index') }}"
                       class="px-4 py-1.5 rounded-full inline-flex items-center gap-2 transition-colors {{ request()->routeIs('gallery.*') ? 'bg-[#EDE6DD] text-[#6E1F2F] font-semibold' : 'text-[#5C534E] hover:text-[#1B1416] hover:bg-[#EDE6DD]/50' }}">
                        @if(request()->routeIs('gallery.*'))
                            <span class="w-1.5 h-1.5 rounded-full bg-[#6E1F2F]"></span>
                        @endif
                        <span>Galeri Saya</span>
                    </a>
                @endauth
            </nav>

            <!-- Right Action & Account Capsules -->
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#6E1F2F] text-[#F8F5F0] text-xs font-medium hover:bg-[#571724] transition">
                    <x-snaptic-icon name="plus" class="w-3.5 h-3.5" />
                    <span>Mulai Foto</span>
                </a>

                @auth
                    @php
                        $initials = collect(explode(' ', trim(auth()->user()->name ?? 'U')))
                            ->filter()
                            ->map(fn($w) => strtoupper(mb_substr($w, 0, 1)))
                            ->take(2)
                            ->implode('');
                    @endphp
                    <div class="inline-flex items-center gap-1 p-1 pr-2.5 rounded-full bg-[#EDE6DD]/85 border border-[#E2D9CE]/70">
                        <span class="w-6 h-6 rounded-full bg-[#6E1F2F] text-[#F8F5F0] font-mono text-[10px] font-semibold flex items-center justify-center">
                            {{ $initials ?: 'U' }}
                        </span>
                        <span class="text-xs font-medium text-[#1B1416] max-w-[85px] truncate px-1 hidden sm:inline">
                            {{ auth()->user()->name }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" title="Keluar"
                                    class="ml-0.5 text-[11px] font-mono text-[#9A8F89] hover:text-[#6E1F2F] transition cursor-pointer">
                                &times;
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-full bg-[#EDE6DD]/85 text-[#1B1416] text-xs font-medium hover:bg-[#E2D9CE] transition">
                        Masuk
                    </a>
                @endauth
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