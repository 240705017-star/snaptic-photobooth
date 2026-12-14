<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Snaptic â€” Editorial Photobooth Studio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,500&family=JetBrains+Mono:wght@400;500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --bg-ivory: #F8F8F6;
            --surface-sand: #FFF8F0;
            --ink-primary: #141B34;
            --accent-burgundy: #4E131D;
            --accent-burgundy-hover: #581724;
            --text-muted: #36454F;
            --border-sand: #F7E7CE;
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
            border-color: #9E7B36;
            box-shadow: 0 18px 36px -14px rgba(110, 31, 47, 0.10);
        }
        /* Deep Burgundy Pill Button */
        .btn-burgundy {
            background-color: var(--accent-burgundy);
            color: #F8F8F6;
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
            .snaptic-logo-spin {
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .group:hover .snaptic-logo-spin {
            transform: rotate(180deg);
        }
        .group:active .snaptic-logo-spin {
            transform: rotate(360deg) scale(0.92);
            transition-duration: 0.3s;
        }
                                            body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 18% 12%, rgba(255, 255, 255, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 82% 38%, rgba(235, 227, 215, 0.55) 0%, transparent 50%),
                radial-gradient(circle at 50% 85%, rgba(235, 227, 215, 0.5) 0%, transparent 55%);
            box-shadow: inset 0 0 90px rgba(20, 27, 52, 0.045);
        }
    </style>
    @stack('styles')
    <style>
        .snaptic-card-shadow {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .snaptic-card-shadow:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        .snaptic-cta-shadow {
            box-shadow: 0 8px 20px rgba(78, 19, 29, 0.28);
            transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
        }
        .snaptic-cta-shadow:hover {
            box-shadow: 0 10px 24px rgba(78, 19, 29, 0.36);
            transform: translateY(-1px);
        }
        .snaptic-frame-shadow {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease, background-color 0.35s ease;
        }
        .group:hover .snaptic-frame-shadow {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }
            .snaptic-logo-spin {
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .group:hover .snaptic-logo-spin {
            transform: rotate(180deg);
        }
        .group:active .snaptic-logo-spin {
            transform: rotate(360deg) scale(0.92);
            transition-duration: 0.3s;
        }
                                            body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 18% 12%, rgba(255, 255, 255, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 82% 38%, rgba(235, 227, 215, 0.55) 0%, transparent 50%),
                radial-gradient(circle at 50% 85%, rgba(235, 227, 215, 0.5) 0%, transparent 55%);
            box-shadow: inset 0 0 90px rgba(20, 27, 52, 0.045);
        }
    </style>
    <style>
        .snaptic-navbar-shadow {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
            .snaptic-logo-spin {
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .group:hover .snaptic-logo-spin {
            transform: rotate(180deg);
        }
        .group:active .snaptic-logo-spin {
            transform: rotate(360deg) scale(0.92);
            transition-duration: 0.3s;
        }
                                            body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 18% 12%, rgba(255, 255, 255, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 82% 38%, rgba(235, 227, 215, 0.55) 0%, transparent 50%),
                radial-gradient(circle at 50% 85%, rgba(235, 227, 215, 0.5) 0%, transparent 55%);
            box-shadow: inset 0 0 90px rgba(20, 27, 52, 0.045);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-[#4E131D] selection:text-[#F8F8F6] overflow-x-hidden">

    <!-- Clean Ivory & Burgundy Sticky Header -->
        <!-- Floating Editorial Pill Navbar -->
        <!-- Clean 60-30-10 Editorial Navbar (White/Ivory + Charcoal/Navy + Burgundy/Gold) -->
        <!-- Luxury Floating Clean Navbar (#FFFFFF + #F7E7CE + #4E131D + #C8A45D + #36454F) -->
    <header class="sticky top-0 z-50 pt-3.5 px-4 sm:px-6 pointer-events-none">
        <div class="max-w-7xl mx-auto h-16 px-4 sm:px-6 rounded-full bg-[#FFFFFF]/95 backdrop-blur-md border border-[#E7E2DA] snaptic-navbar-shadow flex items-center justify-between gap-4 pointer-events-auto">
            <!-- Kiri: Brand / Logo (Playfair Display + Aksen Gold #C8A45D) -->
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group shrink-0">
                <span class="w-9 h-9 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#C8A45D]/60 group-hover:bg-[#3A0D15] transition-colors duration-300">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#C8A45D] snaptic-logo-spin" />
                </span>
                <span class="flex items-baseline gap-2">
                    <span class="font-serif italic text-2xl font-medium tracking-tight text-[#141B34]">Snaptic</span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.28em] text-[#9E7B36] font-semibold hidden sm:inline">Studio</span>
                </span>
            </a>

            <!-- Tengah: Menu Utama Aplikasi (Font Inter, Ikon Minimalis #36454F, Tanpa Garis Bawah) -->
            <nav class="hidden md:flex items-center gap-1.5 text-[14px] font-medium">
                <a href="{{ url('/') }}"
                   class="px-4 py-2 rounded-full inline-flex items-center gap-2 transition-all duration-300 {{ request()->is('/') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34] hover:bg-[#F5EFEA]/60' }}">
                    <x-snaptic-icon name="home" class="w-4 h-4 {{ request()->is('/') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Beranda</span>
                </a>

                <a href="{{ auth()->check() ? route('frames.index') : url('/#katalog') }}"
                   class="px-4 py-2 rounded-full inline-flex items-center gap-2 transition-all duration-300 {{ request()->routeIs('frames.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34] hover:bg-[#F5EFEA]/60' }}">
                    <x-snaptic-icon name="frames" class="w-4 h-4 {{ request()->routeIs('frames.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Katalog Frame</span>
                </a>

                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="px-4 py-2 rounded-full inline-flex items-center gap-2 transition-all duration-300 {{ request()->routeIs('photobooth.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34] hover:bg-[#F5EFEA]/60' }}">
                    <x-snaptic-icon name="camera" class="w-4 h-4 {{ request()->routeIs('photobooth.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Bilik Foto</span>
                </a>

                @auth
                    <a href="{{ route('gallery.index') }}"
                       class="px-4 py-2 rounded-full inline-flex items-center gap-2 transition-all duration-300 {{ request()->routeIs('gallery.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34] hover:bg-[#F5EFEA]/60' }}">
                        <x-snaptic-icon name="gallery" class="w-4 h-4 {{ request()->routeIs('gallery.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                        <span>Galeri Saya</span>
                    </a>
                @endauth
            </nav>

            <!-- Kanan: Tombol CTA Utama Burgundy (#4E131D) & Profil Pengguna -->
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 rounded-full bg-[#4E131D] text-[#FFFFFF] text-[13px] font-medium hover:bg-[#3A0D15] snaptic-cta-shadow">
                    <x-snaptic-icon name="plus" class="w-3.5 h-3.5 text-[#FFFFFF]" />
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
                    <div class="relative group"><button type="button" class="inline-flex items-center gap-2 p-1 pr-3 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] group-hover:border-[#4E131D]/40 transition-colors cursor-pointer"><span class="w-7 h-7 rounded-full bg-[#141B34] text-[#FFFFFF] font-mono text-[10px] font-semibold flex items-center justify-center ring-1 ring-[#C8A45D]/50">{{ $initials ?: 'U' }}</span><span class="text-xs font-medium text-[#36454F] group-hover:text-[#141B34] max-w-[90px] truncate hidden sm:inline transition-colors">{{ auth()->user()->name }}</span><svg class="w-3.5 h-3.5 text-[#36454F] group-hover:text-[#4E131D] group-hover:rotate-180 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg></button><div class="absolute right-0 top-full pt-2 w-52 opacity-0 invisible translate-y-1 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 transition-all duration-200 z-50"><div class="p-2 rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_14px_34px_rgba(20,27,52,0.12)]"><div class="px-3 py-2 border-b border-[#E7E2DA]/70 mb-1.5"><p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#9E7B36]">Akun Studio</p><p class="text-xs font-semibold text-[#141B34] truncate mt-0.5">{{ auth()->user()->name }}</p></div><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-[#4E131D] hover:bg-[#4E131D] hover:text-[#FFFFFF] transition-colors cursor-pointer"><svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg><span>Keluar Akun</span></button></form></div></div></div>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-full bg-[#F5EFEA] text-[#36454F] text-[13px] font-medium hover:text-[#141B34] hover:bg-[#F7E7CE] transition-colors">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-6 mt-6">
                <div class="bg-[#FFF8F0] border border-[#9E7B36] text-[#141B34] px-4 py-3 rounded-2xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Ivory & Warm Sand Footer -->
    <footer class="border-t border-[#E7E2DA] bg-[#FFF8F0]/55 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-[#4E131D] text-[#F8F8F6] flex items-center justify-center">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 snaptic-logo-spin" />
                </span>
                <div>
                    <span class="font-serif italic text-xl text-[#141B34]">Snaptic</span>
                    <span class="font-mono text-[10px] text-[#36454F] tracking-[0.22em] uppercase ml-2">Photobooth Studio</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-[#36454F]">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-[#9E7B36]">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-[#9E7B36]">&bull;</span>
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