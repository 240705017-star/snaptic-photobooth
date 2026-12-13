<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Snaptic — Maison de Photographie')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,soft,wght@0,9..144,100,500;0,9..144,100,700;1,9..144,100,400;1,9..144,100,600&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                radial-gradient(ellipse 80% 42% at 50% -4%, rgba(92, 12, 34, 0.42) 0%, transparent 65%),
                radial-gradient(circle at 85% 48%, rgba(62, 7, 22, 0.25) 0%, transparent 50%),
                linear-gradient(180deg, #160308 0%, #0C0104 52%, #070002 100%);
            background-color: #070002;
            color: #F5EFE8;
            overflow-x: hidden;
        }
        .text-gold-gradient {
            background: linear-gradient(135deg, #FAF4EB 0%, #E4C99B 55%, #B89358 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        /* Clean Editorial Card with Pure Deep Shadow (No Yellow Glow) */
        .luxury-card {
            background: linear-gradient(165deg, rgba(32, 5, 13, 0.92) 0%, rgba(16, 2, 6, 0.96) 72%, rgba(10, 1, 4, 0.99) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow:
                0 22px 44px -14px rgba(0, 0, 0, 0.95),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.07);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .luxury-card:hover {
            transform: translateY(-3px);
            border-color: rgba(228, 201, 155, 0.32);
            box-shadow:
                0 28px 52px -12px rgba(0, 0, 0, 0.98),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.12);
        }
        /* Refined Champagne Silk Button with Neutral Deep Shadow */
        .btn-luxury-primary {
            background: linear-gradient(135deg, #FAF4EB 0%, #E7D2B0 55%, #CFAF7C 100%);
            color: #160207;
            box-shadow:
                0 12px 26px -6px rgba(0, 0, 0, 0.9),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.85);
            transition: transform 0.18s ease, filter 0.18s ease;
        }
        .btn-luxury-primary:hover { filter: brightness(1.03); }
        .btn-luxury-primary:active { transform: scale(0.97); }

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
<body class="min-h-screen flex flex-col antialiased selection:bg-[#E4C99B] selection:text-[#140106]">

    @php
        $currentScreen = match(true) {
            request()->routeIs('landing') => 'Beranda',
            request()->routeIs('frames.*') => 'Koleksi Frame',
            request()->routeIs('photobooth.booth') => 'Bilik Foto',
            request()->routeIs('photobooth.result') => 'Hasil Cetakan',
            request()->routeIs('gallery.*') => 'Galeri Saya',
            request()->routeIs('profile.*') => 'Profil Akun',
            default => 'Studio',
        };
    @endphp

    <!-- Single-Row Editorial Sticky Navbar -->
    <header class="sticky top-0 z-50 border-b border-white/[0.07] bg-[#0B0104]/92 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-6">
            <!-- Left: Precision Aperture Brand + Active Screen Indicator -->
            <div class="flex items-center gap-4 min-w-0">
                <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                    <span class="w-8 h-8 rounded-full border border-[#E4C99B]/35 bg-[#1D030A] flex items-center justify-center text-[#E4C99B] group-hover:border-[#FAF4EB] transition-colors">
                        <x-snaptic-icon name="aperture" class="w-4 h-4 group-hover:rotate-45 transition-transform duration-500" />
                    </span>
                    <div class="flex items-baseline gap-2">
                        <span class="font-serif italic text-xl font-bold tracking-tight text-[#FAF4EB]">Snaptic</span>
                        <span class="hidden sm:inline font-mono text-[9px] tracking-[0.26em] text-[#E4C99B]/65 uppercase">Atelier</span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-2 pl-4 border-l border-white/10 font-mono text-[11px]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E4C99B]"></span>
                    <span id="active-screen-label" class="text-[#C7B5AC]">{{ $currentScreen }}</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex items-center gap-7 text-[13px] font-medium">
                @guest
                    <a href="{{ route('landing') }}#beranda" data-spy="beranda"
                       class="nav-item relative py-5 text-[#FAF4EB] transition">
                        Beranda
                        <span class="spy-bar absolute bottom-0 left-0 right-0 h-[1.5px] bg-[#E4C99B] rounded-full transition-opacity"></span>
                    </a>
                    <a href="{{ route('landing') }}#fitur" data-spy="fitur"
                       class="nav-item relative py-5 text-[#B4A096] hover:text-[#FAF4EB] hidden md:inline transition">
                        Fitur Studio
                        <span class="spy-bar opacity-0 absolute bottom-0 left-0 right-0 h-[1.5px] bg-[#E4C99B] rounded-full transition-opacity"></span>
                    </a>
                    <a href="{{ route('landing') }}#showcase" data-spy="showcase"
                       class="nav-item relative py-5 text-[#B4A096] hover:text-[#FAF4EB] hidden md:inline transition">
                        Hasil Cetak
                        <span class="spy-bar opacity-0 absolute bottom-0 left-0 right-0 h-[1.5px] bg-[#E4C99B] rounded-full transition-opacity"></span>
                    </a>
                    <a href="{{ route('landing') }}#frame-populer" data-spy="frame-populer"
                       class="nav-item relative py-5 text-[#B4A096] hover:text-[#FAF4EB] hidden sm:inline transition">
                        Katalog
                        <span class="spy-bar opacity-0 absolute bottom-0 left-0 right-0 h-[1.5px] bg-[#E4C99B] rounded-full transition-opacity"></span>
                    </a>

                    <div class="flex items-center gap-2 pl-2">
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-full text-[#E5D7CE] hover:text-white transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-luxury-primary px-4 py-1.5 rounded-full text-xs font-bold">
                            Daftar
                        </a>
                    </div>
                @else
                    <a href="{{ route('landing') }}"
                       class="relative py-5 transition {{ request()->routeIs('landing') ? 'text-[#FAF4EB] font-semibold' : 'text-[#B4A096] hover:text-[#FAF4EB]' }}">
                        Beranda
                        @if(request()->routeIs('landing'))
                            <span class="absolute bottom-0 left-0 right-0 h-[1.5px] bg-[#E4C99B] rounded-full"></span>
                        @endif
                    </a>
                    <a href="{{ route('frames.index') }}"
                       class="relative py-5 transition {{ request()->routeIs('frames.*') ? 'text-[#FAF4EB] font-semibold' : 'text-[#B4A096] hover:text-[#FAF4EB]' }}">
                        Koleksi Frame
                        @if(request()->routeIs('frames.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-[1.5px] bg-[#E4C99B] rounded-full"></span>
                        @endif
                    </a>
                    <a href="{{ route('photobooth.booth') }}"
                       class="relative py-5 transition {{ request()->routeIs('photobooth.*') ? 'text-[#FAF4EB] font-semibold' : 'text-[#B4A096] hover:text-[#FAF4EB]' }}">
                        Bilik Foto
                        @if(request()->routeIs('photobooth.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-[1.5px] bg-[#E4C99B] rounded-full"></span>
                        @endif
                    </a>
                    <a href="{{ route('gallery.index') }}"
                       class="relative py-5 transition {{ request()->routeIs('gallery.*') ? 'text-[#FAF4EB] font-semibold' : 'text-[#B4A096] hover:text-[#FAF4EB]' }}">
                        Galeri Saya
                        @if(request()->routeIs('gallery.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-[1.5px] bg-[#E4C99B] rounded-full"></span>
                        @endif
                    </a>

                    <!-- Clean Profile Avatar -->
                    <div class="relative pl-1" id="profile-dropdown-wrapper">
                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="flex items-center gap-2 pl-2.5 pr-1.5 py-1 rounded-full bg-[#160208] border border-white/10 hover:border-[#E4C99B]/40 transition cursor-pointer">
                            <span class="hidden sm:inline text-xs text-[#E5D7CE] max-w-[90px] truncate">{{ $words[0] }}</span>
                            <span class="w-7 h-7 rounded-full bg-[#2B0510] text-[#E4C99B] font-mono font-semibold text-[11px] flex items-center justify-center">
                                {{ $initials }}
                            </span>
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full pt-2 w-56 z-50">
                            <div class="bg-[#140207] border border-white/12 rounded-2xl shadow-[0_24px_48px_rgba(0,0,0,0.96)] py-1.5 overflow-hidden">
                                <div class="px-4 py-2.5 border-b border-white/[0.08]">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-semibold text-[#FAF4EB] truncate">{{ auth()->user()->name }}</p>
                                        @if(auth()->user()->role === 'admin')
                                            <span class="font-mono text-[9px] px-1.5 py-0.5 rounded bg-white/[0.06] text-[#E4C99B]">ADMIN</span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-[10px] text-[#9E877C] truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <div class="p-1.5 border-b border-white/[0.08]">
                                        <a href="{{ route('admin.dashboard') }}"
                                           class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-[#E4C99B] hover:bg-white/[0.05] transition">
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
            </nav>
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
    <footer class="border-t border-white/[0.07] bg-[#070002] mt-24">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <span class="w-7 h-7 rounded-full border border-[#E4C99B]/35 bg-[#1D030A] flex items-center justify-center text-[#E4C99B]">
                    <x-snaptic-icon name="aperture" class="w-3.5 h-3.5" />
                </span>
                <div>
                    <span class="font-serif italic text-base font-bold text-[#FAF4EB]">Snaptic</span>
                    <span class="font-mono text-[10px] text-[#9E877C] tracking-[0.2em] uppercase ml-2">Maison Atelier</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-[#9E877C]">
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

            const sections = document.querySelectorAll('section[id]');
            const spyLinks = document.querySelectorAll('[data-spy]');
            const screenLabel = document.getElementById('active-screen-label');
            const sectionTitles = {
                'beranda': 'Beranda',
                'fitur': 'Beranda / Fitur Studio',
                'showcase': 'Beranda / Hasil Cetak',
                'frame-populer': 'Beranda / Katalog Frame',
                'faq': 'Beranda / Panduan'
            };

            if (sections.length && spyLinks.length) {
                window.addEventListener('scroll', () => {
                    let current = 'beranda';
                    const y = window.scrollY + 180;
                    sections.forEach(sec => {
                        if (y >= sec.offsetTop) current = sec.id;
                    });
                    spyLinks.forEach(link => {
                        const active = link.dataset.spy === current;
                        link.classList.toggle('text-[#FAF4EB]', active);
                        link.classList.toggle('text-[#B4A096]', !active);
                        const bar = link.querySelector('.spy-bar');
                        if (bar) bar.classList.toggle('opacity-0', !active);
                    });
                    if (screenLabel && sectionTitles[current]) {
                        screenLabel.textContent = sectionTitles[current];
                    }
                }, { passive: true });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>