<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun — Snaptic Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 18% 12%, rgba(255, 255, 255, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 82% 85%, rgba(235, 227, 215, 0.55) 0%, transparent 50%);
            box-shadow: inset 0 0 90px rgba(20, 27, 52, 0.045);
        }
        .snaptic-cta-shadow {
            box-shadow: 0 4px 14px rgba(78, 19, 29, 0.22);
            transition: background-color 0.18s ease, box-shadow 0.18s ease;
        }
        .snaptic-cta-shadow:hover {
            box-shadow: 0 6px 18px rgba(78, 19, 29, 0.28);
        }
        @keyframes snapticCleanEnter {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .snaptic-auth-enter {
            animation: snapticCleanEnter 0.24s ease-out both;
        }
    </style>
<link rel="stylesheet" href="{{ asset('snaptic-layout-lock.css') }}?v=1">
<style id="snaptic-luxury-stage">
        @view-transition {
            navigation: auto;
        }
        header {
            view-transition-name: snaptic-navbar;
        }
        main {
            view-transition-name: snaptic-main-stage;
        }
        footer {
            view-transition-name: snaptic-footer;
        }
        [data-active-nav="true"] {
            view-transition-name: snaptic-active-pill;
        }

        ::view-transition-old(snaptic-navbar),
        ::view-transition-new(snaptic-navbar),
        ::view-transition-old(snaptic-footer),
        ::view-transition-new(snaptic-footer) {
            animation: none;
        }

        ::view-transition-group(snaptic-active-pill) {
            animation-duration: 360ms;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }

        ::view-transition-old(snaptic-main-stage) {
            animation: 220ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutForward;
        }
        ::view-transition-new(snaptic-main-stage) {
            animation: 340ms cubic-bezier(0.22, 1, 0.36, 1) both snapticSlideInForward;
        }
        html[data-nav-dir="back"]::view-transition-old(snaptic-main-stage) {
            animation: 220ms cubic-bezier(0.4, 0, 0.2, 1) both snapticSlideOutBack;
        }
        html[data-nav-dir="back"]::view-transition-new(snaptic-main-stage) {
            animation: 340ms cubic-bezier(0.22, 1, 0.36, 1) both snapticSlideInBack;
        }

        @keyframes snapticSlideOutForward {
            from { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
            to   { opacity: 0; transform: translate3d(-14px, 0, 0) scale(0.99); }
        }
        @keyframes snapticSlideInForward {
            from { opacity: 0; transform: translate3d(18px, 0, 0) scale(0.992); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }
        @keyframes snapticSlideOutBack {
            from { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
            to   { opacity: 0; transform: translate3d(14px, 0, 0) scale(0.99); }
        }
        @keyframes snapticSlideInBack {
            from { opacity: 0; transform: translate3d(-18px, 0, 0) scale(0.992); }
            to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }

        /* 1. Kartu muncul 1 per 1 dari kiri ke kanan (GPU transform + opacity) */
        @keyframes snapticCardWaveIn {
            from {
                opacity: 0;
                transform: translate3d(-12px, 10px, 0) scale(0.985);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }
        main .snaptic-seq-card {
            animation: snapticCardWaveIn 420ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(var(--seq-idx, 0) * 65ms);
        }

        /* 2. Batang grafik tumbuh naik dari bawah ke atas sesuai tinggi datanya */
        @keyframes snapticBarRise {
            from {
                transform: scaleY(0.06);
                opacity: 0.45;
            }
            to {
                transform: scaleY(1);
                opacity: 1;
            }
        }
        main .snaptic-chart-bar {
            transform-origin: bottom center;
            animation: snapticBarRise 620ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(180ms + (var(--bar-idx, 0) * 65ms));
        }

        /* 3. Bar progres horizontal terisi halus dari kiri ke kanan sesuai datanya */
        @keyframes snapticProgressFill {
            from {
                transform: scaleX(0);
            }
            to {
                transform: scaleX(1);
            }
        }
        main .snaptic-progress-bar {
            transform-origin: left center;
            animation: snapticProgressFill 680ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(220ms + (var(--prog-idx, 0) * 85ms));
        }

        /* 4. Baris tabel muncul berurutan halus */
        @keyframes snapticRowGlide {
            from { opacity: 0; transform: translate3d(-8px, 0, 0); }
            to   { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        main tbody tr {
            animation: snapticRowGlide 320ms cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: calc(80ms + (var(--row-idx, 0) * 35ms));
        }

        body.snaptic-canvas {
            background-color: #F7F3EC;
            background-image:
                radial-gradient(circle at 14% 10%, rgba(255, 255, 255, 0.94) 0%, transparent 44%),
                radial-gradient(circle at 86% 24%, rgba(200, 164, 93, 0.09) 0%, transparent 46%),
                radial-gradient(circle at 50% 90%, rgba(235, 227, 215, 0.55) 0%, transparent 55%);
        }
        .luxury-card,
        .frame-card,
        .admin-photo-card {
            transition: border-color 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .luxury-card:hover,
        .frame-card:hover,
        .admin-photo-card:hover {
            border-color: rgba(78, 19, 29, 0.34);
            box-shadow: 0 20px 42px -16px rgba(78, 19, 29, 0.14),
                        0 4px 14px -4px rgba(20, 27, 52, 0.06);
        }
        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*),
            main .snaptic-seq-card,
            main .snaptic-chart-bar,
            main .snaptic-progress-bar,
            main tbody tr {
                animation: none !important;
            }
        }
    </style>
    <script id="snaptic-nav-direction">
        (function () {
            const routeOrder = [
                '/', '/frames', '/gallery', '/login', '/register',
                '/admin/dashboard', '/admin/analytics', '/admin/frames', '/admin/users', '/admin/photos'
            ];
            const getRank = (pathname) => {
                const idx = routeOrder.findIndex(r => r === '/' ? pathname === '/' : pathname.startsWith(r));
                return idx === -1 ? 99 : idx;
            };
            const prevRank = Number(sessionStorage.getItem('snaptic_prev_rank') ?? -1);
            const currRank = getRank(window.location.pathname);
            document.documentElement.setAttribute('data-nav-dir', (prevRank !== -1 && currRank < prevRank) ? 'back' : 'forward');
            sessionStorage.setItem('snaptic_prev_rank', String(currRank));

            window.addEventListener('pageswap', (e) => {
                if (!e.activation || !e.activation.entry) return;
                const nextUrl = new URL(e.activation.entry.url);
                document.documentElement.setAttribute('data-nav-dir', getRank(nextUrl.pathname) < currRank ? 'back' : 'forward');
            });

            document.addEventListener('DOMContentLoaded', () => {
                // Tandai pill navbar aktif
                document.querySelectorAll('header nav a').forEach(link => {
                    if (link.className.includes('bg-[#F5EFEA]') && !link.className.includes('hover:bg-[#F5EFEA]')) {
                        link.setAttribute('data-active-nav', 'true');
                    }
                });

                // 1. Urutkan kartu 1 per 1 dari kiri ke kanan di semua halaman Admin & User
                const cards = Array.from(document.querySelectorAll('main .luxury-card, main .frame-card, main .admin-photo-card'));
                cards.forEach((card, idx) => {
                    card.style.setProperty('--seq-idx', String(Math.min(idx, 12)));
                    card.classList.add('snaptic-seq-card');
                });

                // 2. Urutkan baris tabel jika ada
                document.querySelectorAll('main tbody tr').forEach((tr, idx) => {
                    tr.style.setProperty('--row-idx', String(Math.min(idx, 15)));
                });

                // 3. Animasi naik dari bawah untuk batang grafik harian/bulanan/tahunan (Sen-Min)
                const chartBars = Array.from(document.querySelectorAll('main [style*="height:"]')).filter(el => {
                    const st = el.getAttribute('style') || '';
                    return /height:\s*[\d.]+(%|px)/i.test(st) && (el.className.includes('bg-[#4E131D]') || el.className.includes('bg-[#E7E2DA]') || el.className.includes('rounded-'));
                });
                chartBars.forEach((bar, idx) => {
                    bar.style.setProperty('--bar-idx', String(idx));
                    bar.classList.add('snaptic-chart-bar');
                });

                // 4. Animasi bar progres horizontal (Bingkai Terpopuler)
                const progBars = Array.from(document.querySelectorAll('main [style*="width:"]')).filter(el => {
                    const st = el.getAttribute('style') || '';
                    return /width:\s*[\d.]+%/i.test(st) && el.className.includes('bg-[#4E131D]');
                });
                progBars.forEach((prog, idx) => {
                    prog.style.setProperty('--prog-idx', String(idx));
                    prog.classList.add('snaptic-progress-bar');
                });

                // 5. Smooth Count-Up untuk angka statistik utama (mis. 03, 07, 128)
                document.querySelectorAll('main .luxury-card p, main .luxury-card div, main .luxury-card span').forEach(el => {
                    if (el.children.length > 0) return;
                    const raw = el.textContent.trim();
                    if (!/^\d{1,5}$/.test(raw)) return;
                    const target = parseInt(raw, 10);
                    if (target <= 0) return;
                    const padLen = raw.length > 1 && raw.startsWith('0') ? raw.length : 0;
                    const duration = 620;
                    const start = performance.now();
                    const tick = (now) => {
                        const t = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - t, 4);
                        const val = Math.round(eased * target);
                        el.textContent = padLen ? String(val).padStart(padLen, '0') : String(val);
                        if (t < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                });
            });
        })();
    </script>
</head>
<body class="snaptic-canvas min-h-screen text-[#36454F] font-sans antialiased flex flex-col">

    <!-- Top Back Navigation (Sejajar lurus max-w-6xl dengan konten di bawah) -->
    <div class="w-full max-w-6xl mx-auto px-6 pt-7">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-[0.2em] text-[#36454F] hover:text-[#4E131D] transition-colors">
            <span>&larr;</span>
            <span>Beranda</span>
        </a>
    </div>

    <!-- Main Split Editorial Container -->
    <main class="snaptic-auth-enter flex-1 w-full max-w-6xl mx-auto px-6 py-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

        <!-- Left Editorial Showcase -->
        <div class="lg:col-span-6 flex flex-col items-center text-center">
            <!-- Dual Strip Preview Card -->
            <div class="relative w-72 sm:w-80 h-72 mb-8 flex items-center justify-center">
                <!-- Back Oxblood Strip -->
                <div class="w-36 sm:w-40 rounded-2xl bg-[#4E131D] p-3 border border-[#C8A45D]/40 shadow-[0_18px_36px_-10px_rgba(78,19,29,0.35)] -rotate-6 -translate-x-8 translate-y-2">
                    <div class="flex items-center justify-between font-mono text-[7px] tracking-widest text-[#FFF8F0]/75 mb-2">
                        <span>VELVET 01</span>
                        <span>24</span>
                    </div>
                    <div class="space-y-2">
                        <div class="h-14 rounded-lg bg-[#3A0D15] border border-[#C8A45D]/20 flex items-end p-1.5 font-serif italic text-[9px] text-[#FFF8F0]/60">I</div>
                        <div class="h-14 rounded-lg bg-[#3A0D15] border border-[#C8A45D]/20 flex items-end p-1.5 font-serif italic text-[9px] text-[#FFF8F0]/60">II</div>
                        <div class="h-14 rounded-lg bg-[#3A0D15] border border-[#C8A45D]/20 flex items-end p-1.5 font-serif italic text-[9px] text-[#FFF8F0]/60">III</div>
                    </div>
                    <div class="mt-2.5 flex items-center justify-between font-mono text-[7px] tracking-[0.22em] text-[#FFFFFF]">
                        <span>SNAPTIC</span>
                        <span>2026</span>
                    </div>
                </div>

                <!-- Front Pure White Archival Strip -->
                <div class="w-36 sm:w-40 rounded-2xl bg-[#FFFFFF] p-3 border border-[#E7E2DA] shadow-[0_18px_36px_-10px_rgba(20,27,52,0.14)] rotate-6 translate-x-8 -translate-y-1">
                    <div class="flex items-center justify-between font-mono text-[7px] tracking-widest text-[#36454F]/70 mb-2">
                        <span>ARCHIVAL</span>
                        <span>12.26</span>
                    </div>
                    <div class="space-y-2">
                        <div class="h-14 rounded-lg bg-[#F7F3EC] border border-[#E7E2DA] flex items-end p-1.5 font-serif italic text-[9px] text-[#36454F]/60">I</div>
                        <div class="h-14 rounded-lg bg-[#F7F3EC] border border-[#E7E2DA] flex items-end p-1.5 font-serif italic text-[9px] text-[#36454F]/60">II</div>
                        <div class="h-14 rounded-lg bg-[#F7F3EC] border border-[#E7E2DA] flex items-end p-1.5 font-serif italic text-[9px] text-[#36454F]/60">III</div>
                    </div>
                    <div class="mt-2.5 flex items-center justify-between font-mono text-[7px] tracking-[0.22em] text-[#141B34] font-semibold">
                        <span>SNAPTIC</span>
                        <span>STUDIO</span>
                    </div>
                </div>
            </div>

            <h1 class="font-serif text-3xl sm:text-4xl font-medium tracking-tight text-[#141B34] leading-tight">
                Abadikan momen,<br>
                <span class="italic font-normal text-[#4E131D]">dalam bingkai.</span>
            </h1>
            <p class="mt-3 text-sm text-[#36454F] max-w-sm leading-relaxed">
                Buat akun gratis untuk menyimpan semua cetakan foto strip HD dan Live Motion ke galeri pribadimu.
            </p>
        </div>

        <!-- Right Pure White Editorial Register Card -->
        <div class="lg:col-span-6 flex justify-center">
            <div class="w-full max-w-md rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] p-7 sm:p-9 shadow-[0_14px_36px_-8px_rgba(20,27,52,0.1),0_4px_12px_rgba(78,19,29,0.04)]">

                <!-- Brand Header (Consistent with Navbar & Login) -->
                <div class="flex items-center justify-between mb-6">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 group">
                        <span class="w-8 h-8 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#FFFFFF]/25 group-hover:bg-[#3A0D15] transition-colors">
                            <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF] snaptic-logo-spin" />
                        </span>
                        <span class="flex items-baseline gap-1.5">
                            <span class="font-serif italic text-xl font-medium tracking-tight text-[#141B34]">Snaptic</span>
                            <span class="font-mono text-[8px] uppercase tracking-[0.26em] text-[#4E131D] font-semibold">Studio</span>
                        </span>
                    </a>

                    <span class="px-3 py-1 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] font-mono text-[9px] uppercase tracking-[0.2em] text-[#36454F]">
                        Daftar Akun
                    </span>
                </div>

                <h2 class="font-serif text-2xl sm:text-[26px] font-medium text-[#141B34] tracking-tight">
                    Buat akun baru
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-[#36454F]">
                    Gratis, tidak sampai satu menit.
                </p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl bg-[#4E131D]/8 border border-[#4E131D]/25 px-4 py-3 text-xs text-[#4E131D]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="mt-5 space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-medium text-[#141B34] mb-1.5">Nama lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                               placeholder="Rani Aulia"
                               class="w-full h-11 px-4 rounded-xl bg-[#F7F3EC]/65 border border-[#E7E2DA] text-sm text-[#141B34] placeholder-[#36454F]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#4E131D] focus:ring-2 focus:ring-[#4E131D]/15 transition-all">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-medium text-[#141B34] mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               placeholder="kamu@email.com"
                               class="w-full h-11 px-4 rounded-xl bg-[#F7F3EC]/65 border border-[#E7E2DA] text-sm text-[#141B34] placeholder-[#36454F]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#4E131D] focus:ring-2 focus:ring-[#4E131D]/15 transition-all">
                    </div>

                    <!-- Password with Eye Icon Toggle -->
                    <div>
                        <label for="password" class="block text-xs font-medium text-[#141B34] mb-1.5">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required
                                   placeholder="Minimal 8 karakter"
                                   class="w-full h-11 pl-4 pr-11 rounded-xl bg-[#F7F3EC]/65 border border-[#E7E2DA] text-sm text-[#141B34] placeholder-[#36454F]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#4E131D] focus:ring-2 focus:ring-[#4E131D]/15 transition-all">
                            <button type="button" data-toggle-pwd="password" aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center justify-center text-[#36454F]/70 hover:text-[#4E131D] transition-colors cursor-pointer">
                                <svg data-eye-open class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg data-eye-off class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
                                    <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
                                    <path d="m2 2 20 20"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Konfirmasi Password with Eye Icon Toggle -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-medium text-[#141B34] mb-1.5">Konfirmasi password</label>
                        <div class="relative">
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                   placeholder="Ulangi password"
                                   class="w-full h-11 pl-4 pr-11 rounded-xl bg-[#F7F3EC]/65 border border-[#E7E2DA] text-sm text-[#141B34] placeholder-[#36454F]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#4E131D] focus:ring-2 focus:ring-[#4E131D]/15 transition-all">
                            <button type="button" data-toggle-pwd="password_confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center justify-center text-[#36454F]/70 hover:text-[#4E131D] transition-colors cursor-pointer">
                                <svg data-eye-open class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg data-eye-off class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
                                    <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
                                    <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
                                    <path d="m2 2 20 20"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Primary Burgundy CTA -->
                    <button type="submit"
                            class="w-full h-11 mt-2 rounded-full bg-[#4E131D] text-[#FFFFFF] text-sm font-medium hover:bg-[#3A0D15] snaptic-cta-shadow cursor-pointer">
                        Daftar
                    </button>
                </form>

                <p class="mt-5 text-center text-xs text-[#36454F]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[#4E131D] hover:underline">Masuk</a>
                </p>
            </div>
        </div>
    </main>

    <script>
        document.querySelectorAll('[data-toggle-pwd]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = btn.getAttribute('data-toggle-pwd');
                const input = document.getElementById(targetId);
                const eyeOpen = btn.querySelector('[data-eye-open]');
                const eyeOff = btn.querySelector('[data-eye-off]');
                if (!input) return;

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeOff.classList.toggle('hidden', !isHidden);
            });
        });
    </script>
    </body>
</html>