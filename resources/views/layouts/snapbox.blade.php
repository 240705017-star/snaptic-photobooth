<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SnapBox — Maison de Photographie')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,400;1,9..144,600&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                radial-gradient(ellipse 80% 50% at 50% -5%, rgba(82, 8, 26, 0.55) 0%, transparent 65%),
                radial-gradient(circle at 85% 35%, rgba(56, 5, 18, 0.4) 0%, transparent 50%),
                linear-gradient(175deg, #24030B 0%, #120105 48%, #080002 100%);
            background-color: #0B0103;
            color: #F6EFE6;
            overflow-x: hidden;
        }
        .mirror { transform: scaleX(-1); }

        /* Champagne Gold Gradient Text */
        .text-gold-gradient {
            background: linear-gradient(135deg, #FFF6E8 0%, #E5C185 50%, #B3863E 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Deep Burgundy Luxury Card (GPU-friendly, tanpa heavy blur) */
        .luxury-card {
            background: linear-gradient(155deg, #2D0510 0%, #160207 65%, #0E0104 100%);
            border: 1px solid rgba(229, 193, 133, 0.22);
            box-shadow:
                0 28px 55px -12px rgba(0, 0, 0, 0.96),
                0 12px 28px -6px rgba(58, 5, 19, 0.55),
                inset 0 1px 0 0 rgba(255, 246, 232, 0.14);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.35s ease, box-shadow 0.35s ease;
        }
        .luxury-card:hover {
            border-color: rgba(229, 193, 133, 0.52);
            box-shadow:
                0 36px 70px -12px rgba(0, 0, 0, 0.98),
                0 16px 36px -4px rgba(84, 8, 27, 0.65),
                inset 0 1px 0 0 rgba(255, 246, 232, 0.25);
        }

        /* Primary Champagne Silk Button */
        .btn-luxury-primary {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #FCF6EC 0%, #EAD5B5 55%, #D6B682 100%);
            color: #190208;
            box-shadow:
                0 14px 30px -6px rgba(0, 0, 0, 0.85),
                0 4px 16px -2px rgba(229, 193, 133, 0.28),
                inset 0 1px 0 0 #FFFFFF;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease;
        }
        .btn-luxury-primary:active {
            transform: scale(0.97);
        }
        .btn-luxury-primary:hover {
            box-shadow:
                0 18px 36px -6px rgba(0, 0, 0, 0.92),
                0 6px 22px -2px rgba(229, 193, 133, 0.45),
                inset 0 1px 0 0 #FFFFFF;
        }

        /* Subtle Atelier Line Grid */
        .bg-atelier-grid {
            background-size: 84px 84px;
            background-image: 
                linear-gradient(to right, rgba(229, 193, 133, 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(229, 193, 133, 0.035) 1px, transparent 1px);
            mask-image: radial-gradient(ellipse 80% 60% at 50% 10%, #000 50%, transparent 100%);
        }

        /* 1. Initial Entry Curtain (Hanya 1x saat buka web pertama kali) */
        #initial-curtain {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: radial-gradient(circle at 50% 42%, #2C040F 0%, #110105 65%, #070002 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: transform 0.7s cubic-bezier(0.77, 0, 0.175, 1), opacity 0.4s ease;
            pointer-events: none;
        }
        #initial-curtain.hide-curtain {
            transform: translateY(-100%);
        }

        /* 2. Top Gold Hairline Progress Bar (Untuk klik navigasi antar halaman - super ringan) */
        #nav-progress {
            position: fixed;
            top: 0; left: 0;
            height: 2px;
            width: 0%;
            z-index: 9998;
            background: linear-gradient(90deg, #B3863E, #FFF6E8, #E5C185);
            box-shadow: 0 0 10px rgba(229, 193, 133, 0.75);
            transition: width 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Active Nav Link Indicator */
        .nav-link {
            position: relative;
            padding: 0.35rem 0;
            color: #BFA99E;
            transition: color 0.25s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            width: 0%;
            height: 1.5px;
            background: linear-gradient(90deg, transparent, #E5C185, transparent);
            transform: translateX(-50%);
            transition: width 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .nav-link:hover,
        .nav-link.is-active {
            color: #FCF6EC;
        }
        .nav-link.is-active::after {
            width: 100%;
        }

        /* Floating Animations */
        @keyframes floatLeft {
            0%, 100% { transform: translateY(0px) rotate(-5.5deg); }
            50% { transform: translateY(-9px) rotate(-4deg); }
        }
        @keyframes floatRight {
            0%, 100% { transform: translateY(0px) rotate(6.5deg); }
            50% { transform: translateY(-7px) rotate(8deg); }
        }
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }

        .animate-float-left { animation: floatLeft 6.5s ease-in-out infinite; }
        .animate-float-right { animation: floatRight 7.5s ease-in-out infinite; }
        .animate-marquee { display: flex; width: max-content; animation: marquee 34s linear infinite; }
        .animate-marquee:hover { animation-play-state: paused; }

        /* Scroll Reveal */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.7s ease, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-[#E5C185] selection:text-[#140106]">

    <!-- Top Hairline Progress Bar (Untuk pindah halaman cepat) -->
    <div id="nav-progress"></div>

    <!-- Initial Entry Curtain (Hanya muncul sekali saat pertama membuka web) -->
    <div id="initial-curtain" style="display: none;">
        <div class="flex flex-col items-center gap-3">
            <div class="w-11 h-11 rounded-full border border-[#E5C185]/45 flex items-center justify-center shadow-[0_0_30px_rgba(229,193,133,0.2)]">
                <span class="w-2.5 h-2.5 rounded-full bg-[#E5C185]"></span>
            </div>
            <span class="font-serif italic text-2xl font-semibold text-[#FCF6EC]">SnapBox</span>
            <span class="font-mono text-[9px] tracking-[0.32em] text-[#E5C185]/75 uppercase">Maison Atelier</span>
        </div>
    </div>

    <!-- Navbar Deep Burgundy -->
    <header class="sticky top-0 z-50 border-b border-[#E5C185]/15 bg-[#0F0104]/95 shadow-[0_14px_38px_-10px_rgba(0,0,0,0.92)]">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3.5 group nav-fast-link">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#3D0614] to-[#170106] border border-[#E5C185]/50 flex items-center justify-center shadow-[0_4px_14px_rgba(0,0,0,0.8),inset_0_1px_0_rgba(255,255,255,0.2)] group-hover:border-[#FCF6EC] transition">
                    <span class="w-2 h-2 rounded-full bg-gradient-to-tr from-[#B3863E] to-[#FFF6E8]"></span>
                </div>
                <div class="flex flex-col">
                    <span class="font-serif italic text-2xl font-bold leading-none text-[#FCF6EC]">SnapBox</span>
                    <span class="font-mono text-[8px] tracking-[0.32em] text-[#E5C185]/85 uppercase mt-1">Maison Atelier</span>
                </div>
            </a>

            <!-- Navigation Links + Active Location Indicator -->
            <nav class="flex items-center gap-7 text-sm font-medium">
                @guest
                    <a href="{{ route('landing') }}#beranda" data-spy="beranda" class="nav-link is-active hidden lg:inline">Beranda</a>
                    <a href="{{ route('landing') }}#fitur" data-spy="fitur" class="nav-link hidden md:inline">Keunggulan</a>
                    <a href="{{ route('landing') }}#cara-kerja" data-spy="cara-kerja" class="nav-link hidden md:inline">Cara Kerja</a>
                    <a href="{{ route('landing') }}#frame-populer" data-spy="frame-populer" class="nav-link hidden sm:inline">Koleksi Frame</a>

                    <div class="flex items-center gap-3 pl-2">
                        <a href="{{ route('login') }}" class="nav-fast-link px-4 py-2 rounded-full text-[#EADBD0] hover:text-white hover:bg-white/[0.05] active:scale-95 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="nav-fast-link btn-luxury-primary px-6 py-2.5 rounded-full font-bold hover:-translate-y-0.5">
                            Daftar
                        </a>
                    </div>
                @else
                    <a href="{{ route('frames.index') }}"
                       class="nav-fast-link px-3.5 py-1.5 rounded-full active:scale-95 transition {{ request()->routeIs('frames.*') ? 'bg-[#2B040E] border border-[#E5C185]/45 text-[#FCF6EC] font-semibold shadow-md' : 'text-[#BFA99E] hover:text-[#FCF6EC]' }}">
                        Koleksi Frame
                    </a>
                    <a href="{{ route('photobooth.booth') }}"
                       class="nav-fast-link px-3.5 py-1.5 rounded-full active:scale-95 transition {{ request()->routeIs('photobooth.*') ? 'bg-[#2B040E] border border-[#E5C185]/45 text-[#FCF6EC] font-semibold shadow-md' : 'text-[#BFA99E] hover:text-[#FCF6EC]' }}">
                        Bilik Foto
                    </a>
                    <a href="{{ route('gallery.index') }}"
                       class="nav-fast-link px-3.5 py-1.5 rounded-full active:scale-95 transition {{ request()->routeIs('gallery.*') ? 'bg-[#2B040E] border border-[#E5C185]/45 text-[#FCF6EC] font-semibold shadow-md' : 'text-[#BFA99E] hover:text-[#FCF6EC]' }}">
                        Galeri Saya
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-fast-link font-mono text-[10px] tracking-[0.2em] px-3.5 py-1.5 rounded-full bg-[#29040D] border border-[#E5C185]/45 text-[#E5C185] hover:bg-[#3F0715] active:scale-95 transition shadow-md">
                            ADMIN
                        </a>
                    @endif

                    <!-- Avatar Dropdown (Click-to-Toggle + Jembatan Hover) -->
                    <div class="relative" id="profile-dropdown-wrapper">
                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="w-9 h-9 rounded-full bg-gradient-to-br from-[#3F0715] to-[#170106] border border-[#E5C185]/50 text-[#FCF6EC] font-mono font-bold text-xs flex items-center justify-center shadow-lg hover:border-[#FCF6EC] active:scale-95 transition cursor-pointer">
                            {{ $initials }}
                        </button>

                        <!-- Menu Dropdown -->
                        <div id="profile-dropdown-menu"
                             class="hidden absolute right-0 top-full pt-2.5 w-52 z-50">
                            <div class="bg-[#180207] border border-[#E5C185]/30 rounded-2xl shadow-[0_24px_55px_rgba(0,0,0,0.96)] py-2 overflow-hidden">
                                <div class="px-4 py-2.5 border-b border-[#E5C185]/15">
                                    <p class="text-xs font-semibold text-[#FCF6EC] truncate">{{ auth()->user()->name }}</p>
                                    <p class="font-mono text-[10px] text-[#9E877C] truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="p-1.5">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm font-medium text-rose-300 hover:bg-rose-950/60 hover:text-rose-200 transition cursor-pointer">
                                        <span>Keluar Akun</span>
                                        <span class="font-mono text-xs">&rarr;</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endguest
            </nav>
        </div>

        <!-- Subtle Breadcrumb / Current Location Bar for Inner Pages -->
        @auth
            <div class="border-t border-[#E5C185]/10 bg-[#0A0002]">
                <div class="max-w-6xl mx-auto px-6 py-2 flex items-center justify-between text-[11px]">
                    <div class="flex items-center gap-2 text-[#9E877C]">
                        <span>SnapBox Atelier</span>
                        <span class="text-[#E5C185]/45">/</span>
                        <span class="text-[#E5C185] font-medium">
                            @if(request()->routeIs('frames.*')) Koleksi Frame
                            @elseif(request()->routeIs('photobooth.booth')) Bilik Pemotretan
                            @elseif(request()->routeIs('photobooth.result')) Hasil Cetakan Strip
                            @elseif(request()->routeIs('gallery.*')) Arsip Galeri Saya
                            @else Studio @endif
                        </span>
                    </div>
                    <span class="font-mono text-[10px] text-[#9E877C] hidden sm:inline">
                        {{ auth()->user()->name }}
                    </span>
                </div>
            </div>
        @endauth
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-6xl mx-auto px-6 mt-6">
                <div class="bg-emerald-950/80 border border-emerald-400/30 text-emerald-200 px-4 py-3 rounded-xl text-sm shadow-lg">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Deep Burgundy -->
    <footer class="border-t border-[#E5C185]/15 bg-[#080002] mt-24">
        <div class="max-w-6xl mx-auto px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-[#E5C185]"></span>
                <span class="font-serif italic text-lg font-bold text-[#FCF6EC]">SnapBox</span>
                <span class="font-mono text-[10px] text-[#9E877C] tracking-[0.22em] uppercase">&mdash; Bespoke Photobooth Atelier</span>
            </div>
            <div class="font-mono text-xs text-[#9E877C]">
                &copy; {{ date('Y') }} SnapBox Studio
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Initial Curtain HANYA muncul 1x saat pertama kali buka website
            const curtain = document.getElementById('initial-curtain');
            if (!sessionStorage.getItem('snapbox_visited')) {
                sessionStorage.setItem('snapbox_visited', '1');
                curtain.style.display = 'flex';
                requestAnimationFrame(() => {
                    setTimeout(() => {
                        curtain.classList.add('hide-curtain');
                        setTimeout(() => curtain.remove(), 750);
                    }, 380);
                });
            } else {
                curtain.remove();
            }

            // 2. Top Hairline Progress Bar saat klik pindah halaman (cepat & ringan)
            const progress = document.getElementById('nav-progress');
            document.querySelectorAll('a.nav-fast-link').forEach(link => {
                link.addEventListener('click', () => {
                    progress.style.width = '82%';
                });
            });

            // 3. Scroll Reveal Observer
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, { threshold: 0.12 });
            document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

            // 4. Scroll Spy untuk Indikator Posisi Section
            const sections = document.querySelectorAll('section[id]');
            const spyLinks = document.querySelectorAll('[data-spy]');
            if (sections.length && spyLinks.length) {
                window.addEventListener('scroll', () => {
                    let current = 'beranda';
                    sections.forEach(sec => {
                        const top = sec.offsetTop - 180;
                        if (window.scrollY >= top) {
                            current = sec.getAttribute('id');
                        }
                    });
                    spyLinks.forEach(link => {
                        link.classList.toggle('is-active', link.getAttribute('data-spy') === current);
                    });
                }, { passive: true });
            }

            // 5. Profile Dropdown Click-to-Toggle (Tidak hilang saat kursor digeser)
            const profileBtn = document.getElementById('profile-dropdown-btn');
            const profileMenu = document.getElementById('profile-dropdown-menu');
            const profileWrapper = document.getElementById('profile-dropdown-wrapper');

            if (profileBtn && profileMenu) {
                profileBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    profileMenu.classList.toggle('hidden');
                });

                document.addEventListener('click', (e) => {
                    if (!profileWrapper.contains(e.target)) {
                        profileMenu.classList.add('hidden');
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>