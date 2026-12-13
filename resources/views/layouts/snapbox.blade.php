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
                radial-gradient(ellipse 75% 38% at 50% -2%, rgba(116, 14, 42, 0.45) 0%, transparent 65%),
                radial-gradient(circle at 85% 45%, rgba(82, 8, 28, 0.28) 0%, transparent 50%),
                linear-gradient(180deg, #1E0209 0%, #100105 50%, #080002 100%);
            background-color: #090002;
            color: #F7F0E8;
            overflow-x: hidden;
        }
        .text-gold-gradient {
            background: linear-gradient(135deg, #FFF9EE 0%, #EED098 50%, #C29246 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .luxury-card {
            background: linear-gradient(160deg, rgba(42, 5, 15, 0.88) 0%, rgba(19, 2, 7, 0.95) 70%, rgba(12, 1, 4, 0.98) 100%);
            border: 1px solid rgba(229, 193, 133, 0.18);
            box-shadow:
                0 20px 40px -15px rgba(0, 0, 0, 0.9),
                0 6px 20px -6px rgba(96, 10, 34, 0.3),
                inset 0 1px 0 0 rgba(255, 248, 235, 0.12);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .luxury-card:hover {
            transform: translateY(-3px);
            border-color: rgba(229, 193, 133, 0.45);
            box-shadow:
                0 26px 48px -12px rgba(0, 0, 0, 0.95),
                0 10px 28px -4px rgba(130, 16, 46, 0.4),
                inset 0 1px 0 0 rgba(255, 248, 235, 0.2);
        }
        .btn-luxury-primary {
            background: linear-gradient(135deg, #FFF9EE 0%, #EDD5B0 55%, #D5B176 100%);
            color: #190208;
            box-shadow:
                0 10px 24px -6px rgba(0, 0, 0, 0.85),
                0 4px 14px -2px rgba(229, 193, 133, 0.3),
                inset 0 1px 0 0 #FFFFFF;
            transition: transform 0.18s ease, filter 0.18s ease;
        }
        .btn-luxury-primary:hover { filter: brightness(1.04); }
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
<body class="min-h-screen flex flex-col antialiased selection:bg-[#E5C185] selection:text-[#140106]">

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
    <header class="sticky top-0 z-50 border-b border-[#E5C185]/12 bg-[#0D0104]/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-6">
            <!-- Left: Minimalist Luxury Brand + Subtle Location Indicator -->
            <div class="flex items-center gap-4 min-w-0">
                <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                    <!-- Clean Fine-Line Monogram Emblem (No heavy thick box) -->
                    <span class="w-8 h-8 rounded-full border border-[#E5C185]/45 bg-[#24030B]/80 flex items-center justify-center text-[#E5C185] group-hover:border-[#FFF9EE] transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="5" width="18" height="14" rx="3"/>
                            <circle cx="12" cy="12" r="3.2"/>
                            <circle cx="17.5" cy="8.5" r="0.7" fill="currentColor" stroke="none"/>
                        </svg>
                    </span>
                    <div class="flex items-baseline gap-2">
                        <span class="font-serif italic text-xl font-bold tracking-tight text-[#FFF9EE]">Snaptic</span>
                        <span class="hidden sm:inline font-mono text-[9px] tracking-[0.26em] text-[#E5C185]/70 uppercase">Atelier</span>
                    </div>
                </a>

                <!-- Subtle Active Screen Breadcrumb Pill (Clean, not a separate heavy row) -->
                <div class="hidden lg:flex items-center gap-2 pl-4 border-l border-[#E5C185]/15 font-mono text-[11px]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E5C185]"></span>
                    <span id="active-screen-label" class="text-[#CBB8AE]">{{ $currentScreen }}</span>
                </div>
            </div>

            <!-- Center/Right: Clean Underline Navigation (No thick pill clutter) -->
            <nav class="flex items-center gap-7 text-[13px] font-medium">
                @guest
                    <a href="{{ route('landing') }}#beranda" data-spy="beranda"
                       class="nav-item relative py-5 text-[#FFF9EE] transition">
                        Beranda
                        <span class="spy-bar absolute bottom-0 left-0 right-0 h-[2px] bg-[#E5C185] rounded-full transition-opacity"></span>
                    </a>
                    <a href="{{ route('landing') }}#fitur" data-spy="fitur"
                       class="nav-item relative py-5 text-[#B8A398] hover:text-[#FFF9EE] hidden md:inline transition">
                        Fitur Studio
                        <span class="spy-bar opacity-0 absolute bottom-0 left-0 right-0 h-[2px] bg-[#E5C185] rounded-full transition-opacity"></span>
                    </a>
                    <a href="{{ route('landing') }}#showcase" data-spy="showcase"
                       class="nav-item relative py-5 text-[#B8A398] hover:text-[#FFF9EE] hidden md:inline transition">
                        Hasil Cetak
                        <span class="spy-bar opacity-0 absolute bottom-0 left-0 right-0 h-[2px] bg-[#E5C185] rounded-full transition-opacity"></span>
                    </a>
                    <a href="{{ route('landing') }}#frame-populer" data-spy="frame-populer"
                       class="nav-item relative py-5 text-[#B8A398] hover:text-[#FFF9EE] hidden sm:inline transition">
                        Katalog
                        <span class="spy-bar opacity-0 absolute bottom-0 left-0 right-0 h-[2px] bg-[#E5C185] rounded-full transition-opacity"></span>
                    </a>

                    <div class="flex items-center gap-2 pl-2">
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-full text-[#EADBD0] hover:text-white transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-luxury-primary px-4 py-1.5 rounded-full text-xs font-bold">
                            Daftar
                        </a>
                    </div>
                @else
                    <a href="{{ route('landing') }}"
                       class="relative py-5 transition {{ request()->routeIs('landing') ? 'text-[#FFF9EE] font-semibold' : 'text-[#B8A398] hover:text-[#FFF9EE]' }}">
                        Beranda
                        @if(request()->routeIs('landing'))
                            <span class="absolute bottom-0 left-0 right-0 h-[2px] bg-[#E5C185] rounded-full"></span>
                        @endif
                    </a>
                    <a href="{{ route('frames.index') }}"
                       class="relative py-5 transition {{ request()->routeIs('frames.*') ? 'text-[#FFF9EE] font-semibold' : 'text-[#B8A398] hover:text-[#FFF9EE]' }}">
                        Koleksi Frame
                        @if(request()->routeIs('frames.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-[2px] bg-[#E5C185] rounded-full"></span>
                        @endif
                    </a>
                    <a href="{{ route('photobooth.booth') }}"
                       class="relative py-5 transition {{ request()->routeIs('photobooth.*') ? 'text-[#FFF9EE] font-semibold' : 'text-[#B8A398] hover:text-[#FFF9EE]' }}">
                        Bilik Foto
                        @if(request()->routeIs('photobooth.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-[2px] bg-[#E5C185] rounded-full"></span>
                        @endif
                    </a>
                    <a href="{{ route('gallery.index') }}"
                       class="relative py-5 transition {{ request()->routeIs('gallery.*') ? 'text-[#FFF9EE] font-semibold' : 'text-[#B8A398] hover:text-[#FFF9EE]' }}">
                        Galeri Saya
                        @if(request()->routeIs('gallery.*'))
                            <span class="absolute bottom-0 left-0 right-0 h-[2px] bg-[#E5C185] rounded-full"></span>
                        @endif
                    </a>

                    <!-- Clean Single Profile Avatar (Admin link tucked neatly inside dropdown) -->
                    <div class="relative pl-1" id="profile-dropdown-wrapper">
                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="flex items-center gap-2 pl-2.5 pr-1.5 py-1 rounded-full bg-[#1C0209] border border-[#E5C185]/30 hover:border-[#E5C185]/60 transition cursor-pointer">
                            <span class="hidden sm:inline text-xs text-[#EADBD0] max-w-[90px] truncate">{{ $words[0] }}</span>
                            <span class="w-7 h-7 rounded-full bg-[#360613] text-[#E5C185] font-mono font-semibold text-[11px] flex items-center justify-center">
                                {{ $initials }}
                            </span>
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full pt-2 w-56 z-50">
                            <div class="bg-[#160207] border border-[#E5C185]/25 rounded-2xl shadow-[0_24px_48px_rgba(0,0,0,0.95)] py-1.5 overflow-hidden">
                                <div class="px-4 py-2.5 border-b border-[#E5C185]/12">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-semibold text-[#FFF9EE] truncate">{{ auth()->user()->name }}</p>
                                        @if(auth()->user()->role === 'admin')
                                            <span class="font-mono text-[9px] px-1.5 py-0.5 rounded bg-[#E5C185]/15 text-[#E5C185]">ADMIN</span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-[10px] text-[#9E877C] truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <div class="p-1.5 border-b border-[#E5C185]/12">
                                        <a href="{{ route('admin.dashboard') }}"
                                           class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-[#E5C185] hover:bg-[#2B040F] transition">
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
                <div class="bg-emerald-950/85 border border-emerald-400/30 text-emerald-200 px-4 py-3 rounded-2xl text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Studio -->
    <footer class="border-t border-[#E5C185]/12 bg-[#080002] mt-24">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <span class="w-7 h-7 rounded-full border border-[#E5C185]/40 bg-[#24030B] flex items-center justify-center text-[#E5C185]">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                        <circle cx="12" cy="12" r="3.2"/>
                    </svg>
                </span>
                <div>
                    <span class="font-serif italic text-base font-bold text-[#FFF9EE]">Snaptic</span>
                    <span class="font-mono text-[10px] text-[#9E877C] tracking-[0.2em] uppercase ml-2">Maison Atelier</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-[#9E877C]">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-[#E5C185]/35">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-[#E5C185]/35">&bull;</span>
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

            // Scroll Spy untuk memperbarui garis indikator dan nama section di navbar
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
                        link.classList.toggle('text-[#FFF9EE]', active);
                        link.classList.toggle('text-[#B8A398]', !active);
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