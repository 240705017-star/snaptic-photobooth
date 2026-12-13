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
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,soft,wght@0,9..144,100,600;0,9..144,100,700;1,9..144,100,400;1,9..144,100,600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
                radial-gradient(ellipse 75% 42% at 50% -4%, rgba(122, 16, 44, 0.48) 0%, transparent 65%),
                radial-gradient(circle at 12% 28%, rgba(229, 193, 133, 0.06) 0%, transparent 45%),
                radial-gradient(circle at 88% 62%, rgba(92, 10, 32, 0.35) 0%, transparent 50%),
                linear-gradient(180deg, #22030B 0%, #120105 52%, #090002 100%);
            background-color: #0B0103;
            color: #F7F0E8;
            overflow-x: hidden;
        }
        .text-gold-gradient {
            background: linear-gradient(135deg, #FFF9EE 0%, #F0D29B 48%, #C49448 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .luxury-card {
            background: linear-gradient(155deg, rgba(48, 6, 18, 0.92) 0%, rgba(22, 2, 8, 0.96) 68%, rgba(13, 1, 4, 0.98) 100%);
            border: 1px solid rgba(229, 193, 133, 0.22);
            box-shadow:
                0 22px 44px -14px rgba(0, 0, 0, 0.92),
                0 8px 24px -6px rgba(105, 12, 37, 0.35),
                inset 0 1px 0 0 rgba(255, 248, 235, 0.16);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.28s ease, box-shadow 0.28s ease;
        }
        .luxury-card:hover {
            transform: translateY(-4px);
            border-color: rgba(229, 193, 133, 0.52);
            box-shadow:
                0 28px 52px -12px rgba(0, 0, 0, 0.96),
                0 12px 30px -4px rgba(138, 18, 50, 0.45),
                inset 0 1px 0 0 rgba(255, 248, 235, 0.24);
        }
        .btn-luxury-primary {
            background: linear-gradient(135deg, #FFF9EE 0%, #EED8B5 52%, #D7B47A 100%);
            color: #1A0208;
            box-shadow:
                0 12px 26px -6px rgba(0, 0, 0, 0.85),
                0 4px 16px -2px rgba(229, 193, 133, 0.35),
                inset 0 1px 0 0 #FFFFFF;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, filter 0.2s ease;
        }
        .btn-luxury-primary:hover {
            filter: brightness(1.04);
            box-shadow:
                0 16px 32px -6px rgba(0, 0, 0, 0.9),
                0 6px 22px -2px rgba(229, 193, 133, 0.5),
                inset 0 1px 0 0 #FFFFFF;
        }
        .btn-luxury-primary:active { transform: scale(0.97); }

        .nav-spy-link {
            position: relative;
            padding: 0.4rem 0.25rem;
            color: #CBB8AE;
            transition: color 0.2s ease;
        }
        .nav-spy-link::after {
            content: '';
            position: absolute;
            bottom: -1px; left: 0; right: 0;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, transparent, #E5C185, transparent);
            opacity: 0;
            transform: scaleX(0.5);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .nav-spy-link:hover, .nav-spy-link.is-active { color: #FFF9EE; }
        .nav-spy-link.is-active::after { opacity: 1; transform: scaleX(1); }

        @keyframes floatY {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(-1.8deg); }
            50% { transform: translate3d(0, -8px, 0) rotate(1.5deg); }
        }
        @keyframes marquee {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .animate-float { animation: floatY 5.5s ease-in-out infinite; }
        .animate-marquee { display: flex; width: max-content; animation: marquee 30s linear infinite; }
        .animate-marquee:hover { animation-play-state: paused; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-[#E5C185] selection:text-[#140106]">

    @php
        $currentLocation = match(true) {
            request()->routeIs('landing') => 'Beranda Utama',
            request()->routeIs('frames.*') => 'Koleksi Frame',
            request()->routeIs('photobooth.booth') => 'Bilik Pemotretan',
            request()->routeIs('photobooth.result') => 'Hasil Cetakan Strip',
            request()->routeIs('gallery.*') => 'Galeri Saya',
            request()->routeIs('profile.*') => 'Pengaturan Akun',
            default => 'Studio Atelier',
        };
    @endphp

    <!-- Global Sticky Header (Uniform max-w-7xl) -->
    <header class="sticky top-0 z-50 border-b border-[#E5C185]/15 bg-[#100105]/95 backdrop-blur-md shadow-[0_14px_34px_-10px_rgba(0,0,0,0.92)]">
        <div class="max-w-7xl mx-auto px-6 h-18 py-3.5 flex items-center justify-between gap-4">
            <!-- Brand Logo dengan Aperture Shutter Vector SVG -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3.5 group shrink-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#3D0614] via-[#22020A] to-[#110104] border border-[#E5C185]/45 flex items-center justify-center shadow-[0_6px_16px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,248,235,0.2)] group-hover:border-[#E5C185] transition-all">
                    <svg class="w-5 h-5 text-[#E5C185] group-hover:rotate-45 transition-transform duration-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9.5"/>
                        <line x1="14.31" y1="8" x2="20.05" y2="17.94"/>
                        <line x1="9.69" y1="8" x2="21.17" y2="8"/>
                        <line x1="7.38" y1="12" x2="13.12" y2="2.06"/>
                        <line x1="9.69" y1="16" x2="3.95" y2="6.06"/>
                        <line x1="14.31" y1="16" x2="2.83" y2="16"/>
                        <line x1="16.62" y1="12" x2="10.88" y2="21.94"/>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="font-serif italic text-[22px] font-bold leading-none text-[#FFF9EE] tracking-tight">Snaptic</span>
                    <span class="font-mono text-[8px] tracking-[0.32em] text-[#E5C185]/90 uppercase mt-1">Maison Atelier</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="flex items-center gap-6 text-sm font-medium">
                @guest
                    <a href="{{ route('landing') }}#beranda" data-spy="beranda" class="nav-spy-link is-active hidden lg:inline">Beranda</a>
                    <a href="{{ route('landing') }}#fitur" data-spy="fitur" class="nav-spy-link hidden md:inline">Studio</a>
                    <a href="{{ route('landing') }}#showcase" data-spy="showcase" class="nav-spy-link hidden md:inline">Hasil Cetak</a>
                    <a href="{{ route('landing') }}#frame-populer" data-spy="frame-populer" class="nav-spy-link hidden sm:inline">Katalog</a>
                    <a href="{{ route('landing') }}#faq" data-spy="faq" class="nav-spy-link hidden lg:inline">FAQ</a>

                    <div class="flex items-center gap-2.5 pl-2">
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-[#EADBD0] hover:text-white hover:bg-white/[0.06] transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-luxury-primary px-5 py-2 rounded-full font-bold">
                            Daftar
                        </a>
                    </div>
                @else
                    <a href="{{ route('landing') }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('landing') ? 'bg-[#320511] border border-[#E5C185]/50 text-[#FFF9EE] font-semibold shadow-[0_4px_14px_rgba(229,193,133,0.18)]' : 'text-[#CBB8AE] hover:text-[#FFF9EE]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('frames.index') }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('frames.*') ? 'bg-[#320511] border border-[#E5C185]/50 text-[#FFF9EE] font-semibold shadow-[0_4px_14px_rgba(229,193,133,0.18)]' : 'text-[#CBB8AE] hover:text-[#FFF9EE]' }}">
                        Koleksi Frame
                    </a>
                    <a href="{{ route('photobooth.booth') }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('photobooth.*') ? 'bg-[#320511] border border-[#E5C185]/50 text-[#FFF9EE] font-semibold shadow-[0_4px_14px_rgba(229,193,133,0.18)]' : 'text-[#CBB8AE] hover:text-[#FFF9EE]' }}">
                        Bilik Foto
                    </a>
                    <a href="{{ route('gallery.index') }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('gallery.*') ? 'bg-[#320511] border border-[#E5C185]/50 text-[#FFF9EE] font-semibold shadow-[0_4px_14px_rgba(229,193,133,0.18)]' : 'text-[#CBB8AE] hover:text-[#FFF9EE]' }}">
                        Galeri Saya
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="font-mono text-[10px] tracking-[0.2em] px-3 py-1.5 rounded-full bg-[#320511] border border-[#E5C185]/45 text-[#E5C185] hover:border-[#E5C185] transition">
                            ADMIN
                        </a>
                    @endif

                    <!-- Profile Dropdown -->
                    <div class="relative" id="profile-dropdown-wrapper">
                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#470819] to-[#1B0208] border border-[#E5C185]/55 text-[#FFF9EE] font-mono font-bold text-xs flex items-center justify-center shadow-[0_4px_12px_rgba(0,0,0,0.8)] hover:border-[#E5C185] transition cursor-pointer">
                            {{ $initials }}
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full pt-2 w-56 z-50">
                            <div class="bg-[#1A0208] border border-[#E5C185]/35 rounded-2xl shadow-[0_24px_48px_rgba(0,0,0,0.95)] py-2">
                                <div class="px-4 py-2.5 border-b border-[#E5C185]/15">
                                    <p class="text-xs font-semibold text-[#FFF9EE] truncate">{{ auth()->user()->name }}</p>
                                    <p class="font-mono text-[10px] text-[#9E877C] truncate">{{ auth()->user()->email }}</p>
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

        <!-- Bar Lokasi Layar Aktif (Selalu Terlihat & Konsisten di Semua Halaman) -->
        <div class="border-t border-[#E5C185]/10 bg-[#0A0002]/90">
            <div class="max-w-7xl mx-auto px-6 py-2 flex items-center justify-between text-[11px]">
                <div class="flex items-center gap-2 font-mono">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span class="text-[#9E877C]">Snaptic Studio</span>
                    <span class="text-[#E5C185]/40">/</span>
                    <span id="active-screen-label" class="text-[#E5C185] font-semibold tracking-wide">{{ $currentLocation }}</span>
                </div>
                <span class="font-mono text-[10px] text-[#9E877C] hidden sm:inline">
                    @auth {{ auth()->user()->name }} &bull; @endauth 1200&times;1750 Atelier
                </span>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-6 mt-6">
                <div class="bg-emerald-950/85 border border-emerald-400/35 text-emerald-200 px-4 py-3 rounded-2xl text-sm shadow-[0_12px_28px_rgba(0,0,0,0.75)]">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Studio -->
    <footer class="border-t border-[#E5C185]/15 bg-[#090002] mt-24">
        <div class="max-w-7xl mx-auto px-6 py-12 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3.5">
                <div class="w-9 h-9 rounded-xl bg-[#29040E] border border-[#E5C185]/45 flex items-center justify-center text-[#E5C185]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <circle cx="12" cy="12" r="9.5"/>
                        <line x1="14.31" y1="8" x2="20.05" y2="17.94"/>
                        <line x1="9.69" y1="8" x2="21.17" y2="8"/>
                        <line x1="7.38" y1="12" x2="13.12" y2="2.06"/>
                        <line x1="9.69" y1="16" x2="3.95" y2="6.06"/>
                        <line x1="14.31" y1="16" x2="2.83" y2="16"/>
                        <line x1="16.62" y1="12" x2="10.88" y2="21.94"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-serif italic text-lg font-bold text-[#FFF9EE]">Snaptic</span>
                        <span class="font-mono text-[9px] text-[#E5C185] px-2 py-0.5 rounded-full border border-[#E5C185]/35 bg-[#24030B]">STUDIO EDITION</span>
                    </div>
                    <p class="font-mono text-[10px] text-[#9E877C] tracking-[0.2em] uppercase mt-0.5">Bespoke Photobooth Atelier</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-[#9E877C]">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-[#E5C185]/40">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-[#E5C185]/40">&bull;</span>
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

            // Scroll Spy untuk Beranda (Memperbarui garis emas & teks indikator lokasi layar)
            const sections = document.querySelectorAll('section[id]');
            const spyLinks = document.querySelectorAll('[data-spy]');
            const screenLabel = document.getElementById('active-screen-label');
            const sectionNames = {
                'beranda': 'Beranda Utama',
                'fitur': 'Beranda — Fitur Studio',
                'showcase': 'Beranda — Hasil Cetak',
                'frame-populer': 'Beranda — Katalog Frame',
                'faq': 'Beranda — Panduan & FAQ'
            };

            if (sections.length && spyLinks.length) {
                window.addEventListener('scroll', () => {
                    let current = 'beranda';
                    const y = window.scrollY + 190;
                    sections.forEach(sec => {
                        if (y >= sec.offsetTop) current = sec.id;
                    });
                    spyLinks.forEach(l => l.classList.toggle('is-active', l.dataset.spy === current));
                    if (screenLabel && sectionNames[current]) {
                        screenLabel.textContent = sectionNames[current];
                    }
                }, { passive: true });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>