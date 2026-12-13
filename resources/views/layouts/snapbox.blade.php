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
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,400&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                radial-gradient(ellipse 80% 45% at 50% -5%, rgba(88, 9, 28, 0.52) 0%, transparent 65%),
                linear-gradient(175deg, #24030B 0%, #120105 48%, #080002 100%);
            background-color: #0B0103;
            color: #F6EFE6;
            overflow-x: hidden;
        }
        .text-gold-gradient {
            background: linear-gradient(135deg, #FFF6E8 0%, #E5C185 55%, #B3863E 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .luxury-card {
            background: linear-gradient(155deg, #2B050F 0%, #150207 70%, #0D0104 100%);
            border: 1px solid rgba(229, 193, 133, 0.2);
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.9);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .luxury-card:hover {
            transform: translateY(-4px);
            border-color: rgba(229, 193, 133, 0.5);
        }
        .btn-luxury-primary {
            background: linear-gradient(135deg, #FCF6EC 0%, #EAD5B5 55%, #D6B682 100%);
            color: #190208;
            box-shadow: 0 10px 24px -6px rgba(0, 0, 0, 0.8), inset 0 1px 0 #FFFFFF;
            transition: transform 0.18s ease, filter 0.18s ease;
        }
        .btn-luxury-primary:hover { filter: brightness(1.04); }
        .btn-luxury-primary:active { transform: scale(0.97); }
        @keyframes floatY {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(-2deg); }
            50% { transform: translate3d(0, -8px, 0) rotate(1.5deg); }
        }
        @keyframes marquee {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .animate-float { animation: floatY 5.5s ease-in-out infinite; }
        .animate-marquee { display: flex; width: max-content; animation: marquee 28s linear infinite; }
        .animate-marquee:hover { animation-play-state: paused; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-[#E5C185] selection:text-[#140106]">

    <header class="sticky top-0 z-50 border-b border-[#E5C185]/15 bg-[#0F0104]/95">
        <div class="max-w-6xl mx-auto px-6 py-3.5 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-2xl bg-gradient-to-br from-[#3D0614] to-[#170106] border border-[#E5C185]/50 flex items-center justify-center group-hover:rotate-6 transition-transform">
                    <span class="w-3.5 h-3.5 rounded-full border-2 border-[#E5C185] flex items-center justify-center">
                        <span class="w-1 h-1 rounded-full bg-[#FFF6E8]"></span>
                    </span>
                </div>
                <div class="flex flex-col">
                    <span class="font-serif italic text-xl font-bold leading-none text-[#FCF6EC]">Snaptic</span>
                    <span class="font-mono text-[8px] tracking-[0.3em] text-[#E5C185]/85 uppercase mt-1">Maison Atelier</span>
                </div>
            </a>

            <nav class="flex items-center gap-6 text-sm font-medium">
                @guest
                    <a href="{{ route('landing') }}#beranda" class="text-[#FCF6EC] hidden lg:inline">Beranda</a>
                    <a href="{{ route('landing') }}#fitur" class="text-[#BFA99E] hover:text-[#FCF6EC] hidden md:inline transition">Studio</a>
                    <a href="{{ route('landing') }}#cara-kerja" class="text-[#BFA99E] hover:text-[#FCF6EC] hidden md:inline transition">Alur Cetak</a>
                    <a href="{{ route('landing') }}#frame-populer" class="text-[#BFA99E] hover:text-[#FCF6EC] hidden sm:inline transition">Koleksi Frame</a>

                    <div class="flex items-center gap-2.5 pl-2">
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-[#EADBD0] hover:text-white hover:bg-white/[0.05] transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-luxury-primary px-5 py-2 rounded-full font-bold">
                            Daftar
                        </a>
                    </div>
                @else
                    <a href="{{ route('frames.index') }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('frames.*') ? 'bg-[#2B040E] border border-[#E5C185]/45 text-[#FCF6EC] font-semibold' : 'text-[#BFA99E] hover:text-[#FCF6EC]' }}">
                        Koleksi Frame
                    </a>
                    <a href="{{ route('photobooth.booth') }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('photobooth.*') ? 'bg-[#2B040E] border border-[#E5C185]/45 text-[#FCF6EC] font-semibold' : 'text-[#BFA99E] hover:text-[#FCF6EC]' }}">
                        Bilik Foto
                    </a>
                    <a href="{{ route('gallery.index') }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('gallery.*') ? 'bg-[#2B040E] border border-[#E5C185]/45 text-[#FCF6EC] font-semibold' : 'text-[#BFA99E] hover:text-[#FCF6EC]' }}">
                        Galeri Saya
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="font-mono text-[10px] tracking-[0.2em] px-3 py-1.5 rounded-full bg-[#29040D] border border-[#E5C185]/45 text-[#E5C185]">
                            ADMIN
                        </a>
                    @endif

                    <div class="relative" id="profile-dropdown-wrapper">
                        @php
                            $words = explode(' ', trim(auth()->user()->name));
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <button type="button" id="profile-dropdown-btn"
                                class="w-9 h-9 rounded-full bg-[#2B040E] border border-[#E5C185]/50 text-[#FCF6EC] font-mono font-bold text-xs flex items-center justify-center cursor-pointer">
                            {{ $initials }}
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 top-full pt-2 w-52 z-50">
                            <div class="bg-[#180207] border border-[#E5C185]/30 rounded-2xl shadow-2xl py-2">
                                <div class="px-4 py-2 border-b border-[#E5C185]/15">
                                    <p class="text-xs font-semibold text-[#FCF6EC] truncate">{{ auth()->user()->name }}</p>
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
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-6xl mx-auto px-6 mt-6">
                <div class="bg-emerald-950/80 border border-emerald-400/30 text-emerald-200 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-[#E5C185]/15 bg-[#080002] mt-20">
        <div class="max-w-6xl mx-auto px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-[#E5C185]"></span>
                <span class="font-serif italic text-lg font-bold text-[#FCF6EC]">Snaptic</span>
                <span class="font-mono text-[10px] text-[#9E877C] tracking-[0.2em] uppercase">&mdash; Bespoke Photobooth Atelier</span>
            </div>
            <div class="font-mono text-xs text-[#9E877C]">
                1200 &times; 1750 Twin Strip &bull; &copy; {{ date('Y') }} Snaptic Studio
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
        });
    </script>
    @stack('scripts')
</body>
</html>