<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — Snaptic Studio</title>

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
            background-color: #F5F0E1;
            background-image:
                radial-gradient(circle at 18% 12%, rgba(255, 255, 255, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 82% 85%, rgba(235, 227, 215, 0.55) 0%, transparent 50%);
            box-shadow: inset 0 0 90px rgba(20, 27, 52, 0.045);
        }
        .snaptic-cta-shadow {
            box-shadow: 0 8px 20px rgba(78, 19, 29, 0.28);
            transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
        }
        .snaptic-cta-shadow:hover {
            box-shadow: 0 10px 24px rgba(78, 19, 29, 0.36);
            transform: translateY(-1px);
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
    </style>
</head>
<body class="snaptic-canvas min-h-screen text-[#8B0000] font-sans antialiased flex flex-col">

    <!-- Top Back Navigation -->
    <div class="w-full max-w-6xl mx-auto px-6 pt-7">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-[0.2em] text-[#8B0000] hover:text-[#8B0000] transition-colors">
            <span>&larr;</span>
            <span>Beranda</span>
        </a>
    </div>

    <!-- Main Split Editorial Container -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

        <!-- Left Editorial Showcase (Matching Homepage Aesthetic) -->
        <div class="lg:col-span-6 flex flex-col items-center text-center">
            <!-- Dual Strip Preview Card -->
            <div class="relative w-72 sm:w-80 h-72 mb-8 flex items-center justify-center">
                <!-- Back Oxblood Strip -->
                <div class="w-36 sm:w-40 rounded-2xl bg-[#8B0000] p-3 border border-[#C8A45D]/40 shadow-[0_18px_36px_-10px_rgba(78,19,29,0.35)] -rotate-6 -translate-x-8 translate-y-2">
                    <div class="flex items-center justify-between font-mono text-[7px] tracking-widest text-[#FFF8F0]/75 mb-2">
                        <span>VELVET 01</span>
                        <span>24</span>
                    </div>
                    <div class="space-y-2">
                        <div class="h-14 rounded-lg bg-[#6E0000] border border-[#C8A45D]/20 flex items-end p-1.5 font-serif italic text-[9px] text-[#FFF8F0]/60">I</div>
                        <div class="h-14 rounded-lg bg-[#6E0000] border border-[#C8A45D]/20 flex items-end p-1.5 font-serif italic text-[9px] text-[#FFF8F0]/60">II</div>
                        <div class="h-14 rounded-lg bg-[#6E0000] border border-[#C8A45D]/20 flex items-end p-1.5 font-serif italic text-[9px] text-[#FFF8F0]/60">III</div>
                    </div>
                    <div class="mt-2.5 flex items-center justify-between font-mono text-[7px] tracking-[0.22em] text-[#C8A45D]">
                        <span>SNAPTIC</span>
                        <span>2026</span>
                    </div>
                </div>

                <!-- Front Pure White Archival Strip -->
                <div class="w-36 sm:w-40 rounded-2xl bg-[#FFFFFF] p-3 border border-[#8B0000] shadow-[0_18px_36px_-10px_rgba(20,27,52,0.14)] rotate-6 translate-x-8 -translate-y-1">
                    <div class="flex items-center justify-between font-mono text-[7px] tracking-widest text-[#8B0000]/70 mb-2">
                        <span>ARCHIVAL</span>
                        <span>12.26</span>
                    </div>
                    <div class="space-y-2">
                        <div class="h-14 rounded-lg bg-[#F5F0E1] border border-[#8B0000] flex items-end p-1.5 font-serif italic text-[9px] text-[#8B0000]/60">I</div>
                        <div class="h-14 rounded-lg bg-[#F5F0E1] border border-[#8B0000] flex items-end p-1.5 font-serif italic text-[9px] text-[#8B0000]/60">II</div>
                        <div class="h-14 rounded-lg bg-[#F5F0E1] border border-[#8B0000] flex items-end p-1.5 font-serif italic text-[9px] text-[#8B0000]/60">III</div>
                    </div>
                    <div class="mt-2.5 flex items-center justify-between font-mono text-[7px] tracking-[0.22em] text-[#8B0000] font-semibold">
                        <span>SNAPTIC</span>
                        <span>STUDIO</span>
                    </div>
                </div>
            </div>

            <h1 class="font-serif text-3xl sm:text-4xl font-medium tracking-tight text-[#8B0000] leading-tight">
                Abadikan momen,<br>
                <span class="italic font-normal text-[#8B0000]">dalam bingkai.</span>
            </h1>
            <p class="mt-3 text-sm text-[#8B0000] max-w-sm leading-relaxed">
                Masuk ke bilik foto digital untuk mulai memotret, memilih filter sinematik, dan menyimpan koleksi strip HD-mu.
            </p>
        </div>

        <!-- Right Pure White Editorial Login Card -->
        <div class="lg:col-span-6 flex justify-center">
            <div class="w-full max-w-md rounded-3xl bg-[#FFFFFF] border border-[#8B0000] p-7 sm:p-9 shadow-[0_14px_36px_-8px_rgba(20,27,52,0.1),0_4px_12px_rgba(78,19,29,0.04)]">

                <!-- Brand Header (Consistent with Navbar) -->
                <div class="flex items-center justify-between mb-6">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 group">
                        <span class="w-8 h-8 rounded-full bg-[#8B0000] flex items-center justify-center ring-1 ring-[#C8A45D]/60 group-hover:bg-[#6E0000] transition-colors">
                            <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#C8A45D] snaptic-logo-spin" />
                        </span>
                        <span class="flex items-baseline gap-1.5">
                            <span class="font-serif italic text-xl font-medium tracking-tight text-[#8B0000]">Snaptic</span>
                            <span class="font-mono text-[8px] uppercase tracking-[0.26em] text-[#9E7B36] font-semibold">Studio</span>
                        </span>
                    </a>

                    <span class="px-3 py-1 rounded-full bg-[#F5F0E1] border border-[#8B0000] font-mono text-[9px] uppercase tracking-[0.2em] text-[#8B0000]">
                        Masuk Akun
                    </span>
                </div>

                <h2 class="font-sans text-[24px] sm:text-[26px] font-medium text-[#8B0000] tracking-tight">
                    Selamat datang kembali
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-[#8B0000]">
                    Masuk untuk mulai mencetak foto strip.
                </p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl bg-[#8B0000]/8 border border-[#8B0000]/25 px-4 py-3 text-xs text-[#8B0000]">
                        {{ $errors->first() === 'These credentials do not match our records.' ? 'Email atau password tidak sesuai dengan akun yang terdaftar.' : $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-medium text-[#8B0000] mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="" autocomplete="off" required autofocus
                               placeholder="kamu@email.com"
                               class="w-full h-11 px-4 rounded-xl bg-[#F5F0E1]/65 border border-[#8B0000] text-sm text-[#8B0000] placeholder-[#8B0000]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#8B0000] focus:ring-2 focus:ring-[#8B0000]/15 transition-all">
                    </div>

                    <!-- Password with Professional Eye Icon Toggle -->
                    <div>
                        <label for="password" class="block text-xs font-medium text-[#8B0000] mb-1.5">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required
                                   placeholder="••••••••"
                                   class="w-full h-11 pl-4 pr-11 rounded-xl bg-[#F5F0E1]/65 border border-[#8B0000] text-sm text-[#8B0000] placeholder-[#8B0000]/45 focus:outline-none focus:bg-[#FFFFFF] focus:border-[#8B0000] focus:ring-2 focus:ring-[#8B0000]/15 transition-all">
                            <button type="button" id="togglePasswordBtn" aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center justify-center text-[#8B0000]/70 hover:text-[#8B0000] transition-colors cursor-pointer">
                                <!-- Eye Open Icon (stroke-width 1.5) -->
                                <svg id="eyeOpenIcon" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <!-- Eye Off Icon (stroke-width 1.5) -->
                                <svg id="eyeOffIcon" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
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
                            class="w-full h-11 mt-2 rounded-full bg-[#F5F0E1] text-[#8B0000] border border-[#8B0000] hover:bg-[#8B0000] hover:text-[#FFFFFF] text-sm font-medium hover:bg-[#6E0000] snaptic-cta-shadow cursor-pointer">
                        Masuk ke Studio
                    </button>
                </form>

                <!-- Quick Demo Access -->
                <div class="mt-6 pt-5 border-t border-[#8B0000]">
                    <p class="text-center font-mono text-[9px] uppercase tracking-[0.24em] text-[#8B0000]/70 mb-3">
                        Akses Cepat Demo
                    </p>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" onclick="fillDemoLogin('test@gmail.com', 'password')"
                                class="h-9 rounded-full bg-[#F5F0E1] border border-[#8B0000] text-xs font-medium text-[#8B0000] hover:border-[#8B0000]/45 hover:text-[#8B0000] transition-colors cursor-pointer">
                            User Demo
                        </button>
                        <button type="button" onclick="fillDemoLogin('admin@snaptic.id', 'password')"
                                class="h-9 rounded-full bg-[#F5F0E1] border border-[#8B0000] text-xs font-medium text-[#8B0000] hover:border-[#8B0000]/45 hover:text-[#8B0000] transition-colors cursor-pointer">
                            Admin Demo
                        </button>
                    </div>
                </div>

                @if (Route::has('register'))
                    <p class="mt-5 text-center text-xs text-[#8B0000]">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-[#8B0000] hover:underline">Daftar</a>
                    </p>
                @endif
            </div>
        </div>
    </main>

    <script>
        (function () {
            const pwdInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const eyeOpen = document.getElementById('eyeOpenIcon');
            const eyeOff = document.getElementById('eyeOffIcon');

            if (toggleBtn && pwdInput) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = pwdInput.type === 'password';
                    pwdInput.type = isHidden ? 'text' : 'password';
                    eyeOpen.classList.toggle('hidden', isHidden);
                    eyeOff.classList.toggle('hidden', !isHidden);
                });
            }

            window.fillDemoLogin = function (email, pass) {
                const emailEl = document.getElementById('email');
                if (emailEl && pwdInput) {
                    emailEl.value = email;
                    pwdInput.value = pass;
                    emailEl.focus();
                }
            };
                    window.fillDemoLogin = function (email, pass) {
                const emailEl = document.getElementById('email');
                const passEl = document.getElementById('password');
                if (emailEl && passEl) {
                    emailEl.value = email;
                    passEl.value = pass;
                    emailEl.dispatchEvent(new Event('input', { bubbles: true }));
                    passEl.dispatchEvent(new Event('input', { bubbles: true }));
                }
            };
        })();
    </script>
</body>
</html>