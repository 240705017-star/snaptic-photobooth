<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Snaptic — Editorial Photobooth Studio')</title>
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
            --bg-ivory: #F7F3EC;
            --surface-sand: #FFF8F0;
            --ink-primary: #141B34;
            --accent-burgundy: #4E131D;
            --accent-burgundy-hover: #3A0D15;
            --text-muted: #36454F;
            --border-sand: #E7E2DA;
        }
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 18% 12%, rgba(255, 255, 255, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 82% 38%, rgba(235, 227, 215, 0.55) 0%, transparent 50%),
                radial-gradient(circle at 50% 85%, rgba(235, 227, 215, 0.5) 0%, transparent 55%);
            color: var(--ink-primary);
            overflow-x: hidden;
        }
        .luxury-card {
            background: #FFFFFF;
            border: 1px solid var(--border-sand);
            box-shadow: 0 10px 28px -14px rgba(20, 27, 52, 0.08);
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .luxury-card:hover {
            border-color: rgba(78, 19, 29, 0.35);
            box-shadow: 0 18px 36px -14px rgba(78, 19, 29, 0.12);
        }
        .btn-burgundy {
            background-color: var(--accent-burgundy);
            color: #FFFFFF;
            box-shadow: 0 8px 20px -6px rgba(78, 19, 29, 0.35);
            transition: background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-burgundy:hover {
            background-color: var(--accent-burgundy-hover);
            box-shadow: 0 12px 24px -6px rgba(78, 19, 29, 0.45);
        }
        .snaptic-navbar-shadow { box-shadow: 0 6px 20px -6px rgba(20, 27, 52, 0.08); }
        .snaptic-card-shadow { box-shadow: 0 6px 18px -6px rgba(20, 27, 52, 0.07); }
        .snaptic-cta-shadow { box-shadow: 0 8px 20px rgba(78, 19, 29, 0.25); }
        .snaptic-logo-spin { transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1); }
        .group:hover .snaptic-logo-spin { transform: rotate(180deg); }
        .group:active .snaptic-logo-spin { transform: rotate(360deg) scale(0.92); transition-duration: 0.25s; }
        @keyframes floatY {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(-1deg); }
            50% { transform: translate3d(0, -6px, 0) rotate(1deg); }
        }
        .animate-float { animation: floatY 6s ease-in-out infinite; }
        .snaptic-word-mask { display: inline-block; overflow: hidden; vertical-align: bottom; padding-bottom: 0.08em; margin-bottom: -0.08em; }
        .snaptic-word { display: inline-block; will-change: transform, opacity; }
        .snaptic-click-ripple {
            position: fixed;
            width: 26px;
            height: 26px;
            margin-left: -13px;
            margin-top: -13px;
            border-radius: 9999px;
            border: 1.5px solid rgba(78, 19, 29, 0.55);
            background: radial-gradient(circle, rgba(200, 164, 93, 0.28) 0%, transparent 70%);
            pointer-events: none;
            z-index: 9998;
            will-change: transform, opacity;
        }
    </style>
    @stack('styles')
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin><link rel="preconnect" href="https://unpkg.com" crossorigin><script defer src="https://unpkg.com/lenis@1.1.20/dist/lenis.min.js"></script><script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script><script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script><script defer src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script><script defer src="{{ asset('js/snaptic-motion.js') }}?v=2026"></script>
<link rel="stylesheet" href="{{ asset('snaptic-layout-lock.css') }}?v=1">
</head>
<body class="snaptic-canvas min-h-screen flex flex-col antialiased selection:bg-[#4E131D] selection:text-[#F8F8F6] overflow-x-hidden">

    <!-- Floating Editorial Pill Navbar -->
    <header class="sticky top-0 z-50 pt-3.5 px-4 sm:px-6 pointer-events-none">
        <div class="max-w-7xl mx-auto h-16 px-4 sm:px-6 rounded-full bg-[#FFFFFF]/95 backdrop-blur-md border border-[#E7E2DA] snaptic-navbar-shadow flex items-center justify-between gap-4 pointer-events-auto">
            <!-- Brand -->
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group shrink-0">
                <span class="w-9 h-9 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#FFFFFF]/25 group-hover:bg-[#3A0D15] transition-colors duration-300">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF] snaptic-logo-spin" />
                </span>
                <span class="flex items-baseline gap-2">
                    <span class="font-serif italic text-2xl font-medium tracking-tight text-[#141B34]">Snaptic</span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.28em] text-[#4E131D] font-semibold hidden sm:inline">Studio</span>
                </span>
            </a>

            <!-- Menu Utama dengan Gliding Hover Pill (Motion Layout) -->
            <nav id="snaptic-nav-list" class="relative hidden md:flex items-center gap-1 text-[14px] font-medium">
                <span id="snaptic-nav-glide" aria-hidden="true" class="pointer-events-none absolute top-0 left-0 h-full rounded-full bg-[#F5EFEA] opacity-0"></span>

                <a href="{{ url('/') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-200 {{ request()->is('/') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34]' }}">
                    <x-snaptic-icon name="home" class="w-4 h-4 {{ request()->is('/') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Beranda</span>
                </a>

                <a href="{{ auth()->check() ? route('frames.index') : url('/#katalog') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-200 {{ request()->routeIs('frames.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34]' }}">
                    <x-snaptic-icon name="frames" class="w-4 h-4 {{ request()->routeIs('frames.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Katalog Frame</span>
                </a>

                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}" data-nav-item
                   class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-200 {{ request()->routeIs('photobooth.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34]' }}">
                    <x-snaptic-icon name="camera" class="w-4 h-4 {{ request()->routeIs('photobooth.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                    <span>Bilik Foto</span>
                </a>

                @auth
                    <a href="{{ route('gallery.index') }}" data-nav-item
                       class="relative z-10 px-4 py-2 rounded-full inline-flex items-center gap-2 transition-colors duration-200 {{ request()->routeIs('gallery.*') ? 'bg-[#F5EFEA] text-[#4E131D] font-semibold' : 'text-[#36454F] hover:text-[#141B34]' }}">
                        <x-snaptic-icon name="gallery" class="w-4 h-4 {{ request()->routeIs('gallery.*') ? 'text-[#4E131D]' : 'text-[#36454F]' }}" />
                        <span>Galeri Saya</span>
                    </a>
                @endauth
            </nav>

            <!-- CTA & Profil -->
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
                    <div class="relative group">
                        <button type="button" class="inline-flex items-center gap-2 p-1 pr-3 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] group-hover:border-[#4E131D]/40 transition-colors cursor-pointer">
                            <span class="w-7 h-7 rounded-full bg-[#141B34] text-[#FFFFFF] font-mono text-[10px] font-semibold flex items-center justify-center ring-1 ring-[#FFFFFF]/25">{{ $initials ?: 'U' }}</span>
                            <span class="text-xs font-medium text-[#36454F] group-hover:text-[#141B34] max-w-[90px] truncate hidden sm:inline transition-colors">{{ auth()->user()->name }}</span>
                            <svg class="w-3.5 h-3.5 text-[#36454F] group-hover:text-[#4E131D] group-hover:rotate-180 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                        <div class="absolute right-0 top-full pt-2 w-52 opacity-0 invisible translate-y-1 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 transition-all duration-200 z-50">
                            <div class="p-2 rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_14px_34px_rgba(20,27,52,0.12)]">
                                <div class="px-3 py-2 border-b border-[#E7E2DA]/70 mb-1.5">
                                    <p class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#4E131D]">Akun Studio</p>
                                    <p class="text-xs font-semibold text-[#141B34] truncate mt-0.5">{{ auth()->user()->name }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-[#4E131D] hover:bg-[#4E131D] hover:text-[#FFFFFF] transition-colors cursor-pointer">
                                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                                        <span>Keluar Akun</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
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

    <!-- Footer -->
    <footer class="border-t border-[#E7E2DA] bg-[#FFF8F0]/55 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3 group cursor-pointer">
                <span class="w-8 h-8 rounded-full bg-[#4E131D] text-[#FFFFFF] ring-1 ring-[#FFFFFF]/25 flex items-center justify-center">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 snaptic-logo-spin" />
                </span>
                <div>
                    <span class="font-serif italic text-xl text-[#141B34]">Snaptic</span>
                    <span class="font-mono text-[10px] text-[#36454F] tracking-[0.22em] uppercase ml-2">Photobooth Studio</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-[#36454F]">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-[#4E131D]">&bull;</span>
                <span>Live Motion &amp; QR</span>
                <span class="text-[#4E131D]">&bull;</span>
                <span>&copy; {{ date('Y') }} Snaptic Studio</span>
            </div>
        </div>
    </footer>

    <!-- Lightweight GPU Motion Stack: Lenis + GSAP + ScrollTrigger + Motion -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const MotionLib = window.Motion || {};
            const mAnimate = MotionLib.animate;
            const mInView = MotionLib.inView;

            // 1. LENIS SMOOTH SCROLL + GSAP TICKER SYNC
            let lenis = null;
            if (!prefersReduced && window.Lenis) {
                lenis = new Lenis({
                    lerp: 0.085,
                    smoothWheel: true,
                    wheelMultiplier: 0.95,
                });

                document.querySelectorAll('a[href*="#"]').forEach(anchor => {
                    anchor.addEventListener('click', e => {
                        const url = new URL(anchor.href, window.location.origin);
                        if (url.pathname === window.location.pathname && url.hash) {
                            const target = document.querySelector(url.hash);
                            if (target) {
                                e.preventDefault();
                                lenis.scrollTo(target, { offset: -88, duration: 1.1 });
                            }
                        }
                    });
                });
            }

            // 2. GSAP + SCROLLTRIGGER (JUDUL PER KATA, ITEM 1-PER-1, PARALLAX)
            if (!prefersReduced && window.gsap && window.ScrollTrigger) {
                gsap.registerPlugin(ScrollTrigger);

                if (lenis) {
                    lenis.on('scroll', ScrollTrigger.update);
                    gsap.ticker.add(time => lenis.raf(time * 1000));
                    gsap.ticker.lagSmoothing(0);
                }

                // Helper: Split heading text into words while preserving inner <span> / <em> / <br>
                function splitHeadingWords(el) {
                    if (el.dataset.wordsSplit) return;
                    el.dataset.wordsSplit = '1';

                    const wrapTextNode = (node) => {
                        const text = node.nodeValue;
                        if (!text || !text.trim()) return;
                        const frag = document.createDocumentFragment();
                        text.split(/(\s+)/).forEach(part => {
                            if (!part) return;
                            if (/^\s+$/.test(part)) {
                                frag.appendChild(document.createTextNode(part));
                            } else {
                                const mask = document.createElement('span');
                                mask.className = 'snaptic-word-mask';
                                const word = document.createElement('span');
                                word.className = 'snaptic-word';
                                word.textContent = part;
                                mask.appendChild(word);
                                frag.appendChild(mask);
                            }
                        });
                        node.parentNode.replaceChild(frag, node);
                    };

                    const walk = (node) => {
                        if (node.nodeType === Node.TEXT_NODE) {
                            wrapTextNode(node);
                        } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') {
                            Array.from(node.childNodes).forEach(walk);
                        }
                    };
                    walk(el);
                }

                // Animate all main headings word-by-word
                document.querySelectorAll('main h1, main h2').forEach(heading => {
                    splitHeadingWords(heading);
                    const words = heading.querySelectorAll('.snaptic-word');
                    if (!words.length) return;

                    gsap.fromTo(words,
                        { yPercent: 115, opacity: 0 },
                        {
                            yPercent: 0,
                            opacity: 1,
                            duration: 0.72,
                            stagger: 0.055,
                            ease: 'power3.out',
                            clearProps: 'transform',
                            scrollTrigger: {
                                trigger: heading,
                                start: 'top 90%',
                                once: true,
                            }
                        }
                    );
                });

                // Animate other elements 1-by-1 per section (badges, paragraphs, buttons, FAQ items)
                document.querySelectorAll('main section').forEach(section => {
                    const items = Array.from(section.querySelectorAll(':scope > div > div > .inline-flex, :scope > div > p, :scope > div > div > p, :scope > div > div > div > p, :scope > div > div > .flex-wrap, :scope > .space-y-3 > details, :scope > .mt-20'))
                        .filter(el => !el.closest('#snaptic-splash'));

                    if (!items.length) return;

                    gsap.fromTo(items,
                        { y: 20, opacity: 0 },
                        {
                            y: 0,
                            opacity: 1,
                            duration: 0.65,
                            stagger: 0.09,
                            ease: 'power2.out',
                            clearProps: 'transform',
                            scrollTrigger: {
                                trigger: section,
                                start: 'top 85%',
                                once: true,
                            }
                        }
                    );
                });

                // Lightweight GPU Parallax on visual showcases & preview frames
                const parallaxTargets = document.querySelectorAll('main section .lg\\:col-span-5, main section .animate-float, #katalog .grid > div:nth-child(2)');
                parallaxTargets.forEach((el, idx) => {
                    const offset = idx % 2 === 0 ? -18 : 14;
                    gsap.fromTo(el,
                        { y: -offset },
                        {
                            y: offset,
                            ease: 'none',
                            force3D: true,
                            scrollTrigger: {
                                trigger: el.closest('section') || el,
                                start: 'top bottom',
                                end: 'bottom top',
                                scrub: 0.6,
                            }
                        }
                    );
                });
            }

            // 3. MOTION: ANIMASI MASUK CARD & SMOOTH HOVER LAYOUT GLIDE
            if (!prefersReduced && mAnimate) {
                // Card spring entrance (1-by-1)
                const cards = document.querySelectorAll('main .luxury-card, #katalog .grid > div, #pengalaman .grid > div');
                cards.forEach((card, i) => {
                    card.style.opacity = '0';
                    const triggerEnter = () => {
                        mAnimate(
                            card,
                            { opacity: [0, 1], transform: ['translate3d(0, 22px, 0) scale(0.97)', 'translate3d(0, 0, 0) scale(1)'] },
                            { duration: 0.55, delay: (i % 4) * 0.08, easing: [0.22, 1, 0.36, 1] }
                        );
                    };
                    if (mInView) {
                        mInView(card, triggerEnter, { amount: 0.15 });
                    } else {
                        triggerEnter();
                    }

                    // Smooth spring lift on card hover
                    card.addEventListener('mouseenter', () => {
                        mAnimate(card, { transform: 'translate3d(0, -5px, 0) scale(1.01)' }, { duration: 0.28, easing: [0.22, 1, 0.36, 1] });
                    });
                    card.addEventListener('mouseleave', () => {
                        mAnimate(card, { transform: 'translate3d(0, 0, 0) scale(1)' }, { duration: 0.32, easing: [0.22, 1, 0.36, 1] });
                    });
                });

                // Navbar Smooth Layout Glide Pill (perpindahan latar halus saat hover menu)
                const navList = document.getElementById('snaptic-nav-list');
                const navGlide = document.getElementById('snaptic-nav-glide');
                const navItems = navList ? navList.querySelectorAll('[data-nav-item]') : [];

                if (navList && navGlide && navItems.length) {
                    navItems.forEach(item => {
                        item.addEventListener('mouseenter', () => {
                            const left = item.offsetLeft;
                            const width = item.offsetWidth;
                            mAnimate(
                                navGlide,
                                { opacity: 1, transform: `translate3d(${left}px, 0, 0)`, width: `${width}px` },
                                { duration: 0.28, easing: [0.22, 1, 0.36, 1] }
                            );
                        });
                    });
                    navList.addEventListener('mouseleave', () => {
                        mAnimate(navGlide, { opacity: 0 }, { duration: 0.2 });
                    });
                }

                // Shared Smooth Layout Highlight across Grid Cards (Katalog & Fitur)
                document.querySelectorAll('#katalog .grid, #pengalaman .grid').forEach(grid => {
                    grid.classList.add('relative');
                    const glowPill = document.createElement('div');
                    glowPill.setAttribute('aria-hidden', 'true');
                    glowPill.className = 'pointer-events-none absolute top-0 left-0 rounded-3xl bg-[#4E131D]/[0.045] ring-1 ring-[#4E131D]/15 opacity-0 -z-10';
                    grid.appendChild(glowPill);

                    grid.querySelectorAll(':scope > div').forEach(cell => {
                        cell.addEventListener('mouseenter', () => {
                            mAnimate(
                                glowPill,
                                {
                                    opacity: 1,
                                    transform: `translate3d(${cell.offsetLeft - 6}px, ${cell.offsetTop - 6}px, 0)`,
                                    width: `${cell.offsetWidth + 12}px`,
                                    height: `${cell.offsetHeight + 12}px`,
                                },
                                { duration: 0.34, easing: [0.22, 1, 0.36, 1] }
                            );
                        });
                    });

                    grid.addEventListener('mouseleave', () => {
                        mAnimate(glowPill, { opacity: 0 }, { duration: 0.22 });
                    });
                });
            }

            // 4. INTERACTIVE CLICK EFFECTS (ULTRA-LIGHTWEIGHT GPU RIPPLE + TACTILE SPRING)
            if (!prefersReduced) {
                document.addEventListener('pointerdown', e => {
                    // Ripple ring at cursor
                    const ripple = document.createElement('span');
                    ripple.className = 'snaptic-click-ripple';
                    ripple.style.left = `${e.clientX}px`;
                    ripple.style.top = `${e.clientY}px`;
                    document.body.appendChild(ripple);

                    if (mAnimate) {
                        mAnimate(
                            ripple,
                            { transform: ['scale(0.35)', 'scale(2.4)'], opacity: [0.85, 0] },
                            { duration: 0.48, easing: [0.22, 1, 0.36, 1] }
                        ).finished.then(() => ripple.remove());
                    } else {
                        setTimeout(() => ripple.remove(), 400);
                    }

                    // Tactile spring press on clickable buttons/links/cards
                    const clickable = e.target.closest('a, button, summary');
                    if (clickable && mAnimate) {
                        mAnimate(
                            clickable,
                            { transform: ['scale(1)', 'scale(0.96)', 'scale(1)'] },
                            { duration: 0.26, easing: [0.22, 1, 0.36, 1] }
                        );
                    }
                }, { passive: true });
            }
        });
    </script>
    @stack('scripts')
    </body>
</html>