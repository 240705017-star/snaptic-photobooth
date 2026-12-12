<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SnapBox Maison Atelier</title>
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
                radial-gradient(circle at 25% 25%, rgba(82, 8, 26, 0.5) 0%, transparent 55%),
                linear-gradient(160deg, #24030B 0%, #120105 50%, #080002 100%);
            background-color: #0B0103;
            color: #F6EFE6;
            overflow-x: hidden;
        }
        .text-gold-gradient {
            background: linear-gradient(135deg, #FFF6E8 0%, #E5C185 50%, #B3863E 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .luxury-panel {
            background: linear-gradient(155deg, #2D0510 0%, #150206 65%, #0D0104 100%);
            border: 1px solid rgba(229, 193, 133, 0.28);
            box-shadow:
                0 35px 75px -12px rgba(0, 0, 0, 0.96),
                0 14px 32px -6px rgba(58, 5, 19, 0.55),
                inset 0 1px 0 0 rgba(255, 246, 232, 0.16);
        }
        .btn-luxury-primary {
            background: linear-gradient(135deg, #FCF6EC 0%, #EAD5B5 55%, #D6B682 100%);
            color: #190208;
            box-shadow:
                0 14px 30px -6px rgba(0, 0, 0, 0.85),
                0 4px 16px -2px rgba(229, 193, 133, 0.28),
                inset 0 1px 0 0 #FFFFFF;
            transition: transform 0.2s ease, box-shadow 0.25s ease;
        }
        .btn-luxury-primary:active {
            transform: scale(0.97);
        }
        .bg-atelier-grid {
            background-size: 76px 76px;
            background-image: 
                linear-gradient(to right, rgba(229, 193, 133, 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(229, 193, 133, 0.035) 1px, transparent 1px);
        }
        @keyframes cardSlideIn {
            from { opacity: 0; transform: translateX(20px) scale(0.985); }
            to { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes floatLeft {
            0%, 100% { transform: translateY(0px) rotate(-5.5deg); }
            50% { transform: translateY(-9px) rotate(-4deg); }
        }
        @keyframes floatRight {
            0%, 100% { transform: translateY(0px) rotate(6.5deg); }
            50% { transform: translateY(-7px) rotate(8deg); }
        }
        .animate-card-in { animation: cardSlideIn 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-float-left { animation: floatLeft 6.5s ease-in-out infinite; }
        .animate-float-right { animation: floatRight 7.5s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen text-[#F6EFE6] grid grid-cols-1 lg:grid-cols-2 antialiased selection:bg-[#E5C185] selection:text-[#140106]">

    <!-- KOLOM KIRI: Deep Burgundy Showcase -->
    <div class="hidden lg:flex relative flex-col items-center justify-center border-r border-[#E5C185]/15 p-12 overflow-hidden">
        <div class="absolute inset-0 bg-atelier-grid pointer-events-none"></div>

        <a href="{{ route('landing') }}" class="absolute top-8 left-8 z-20 font-mono text-[11px] tracking-[0.2em] text-[#CBB8AE] hover:text-[#FCF6EC] transition">
            &larr; BERANDA
        </a>

        <div onclick="triggerAuthFlash()" title="Klik untuk simulasi lampu studio!"
             class="relative z-10 flex items-center justify-center mb-10 cursor-pointer select-none">
            <div id="auth-flash" class="pointer-events-none absolute -inset-10 bg-[#FFF8EB] opacity-0 rounded-3xl z-30 transition-opacity duration-150"></div>

            <div class="animate-float-left w-40 bg-gradient-to-b from-[#3B0714] to-[#160106] border border-[#E5C185]/45 p-3 rounded-xl shadow-[0_34px_70px_rgba(0,0,0,0.98),inset_0_1px_0_rgba(255,255,255,0.18)]">
                <div class="flex justify-between font-mono text-[7px] text-[#E5C185] mb-1.5">
                    <span>VELVET 01</span><span>24</span>
                </div>
                <div class="space-y-2">
                    <div class="h-20 rounded bg-gradient-to-br from-[#4F0A1B] to-[#23030B] flex items-end p-1.5"><span class="font-serif italic text-[10px] text-[#FCF6EC]/85">I</span></div>
                    <div class="h-20 rounded bg-gradient-to-br from-[#5B0C20] to-[#2B040E] flex items-end p-1.5"><span class="font-serif italic text-[10px] text-[#FCF6EC]/85">II</span></div>
                    <div class="h-20 rounded bg-gradient-to-br from-[#440817] to-[#1C0209] flex items-end p-1.5"><span class="font-serif italic text-[10px] text-[#FCF6EC]/85">III</span></div>
                </div>
                <div class="flex justify-between mt-2.5 font-serif italic text-[9px] font-bold tracking-widest text-[#FCF6EC]">
                    <span>SNAPBOX</span><span class="font-mono not-italic text-[#E5C185]">ATELIER</span>
                </div>
            </div>

            <div class="animate-float-right w-40 bg-gradient-to-b from-[#FCF6EC] to-[#EAD7BA] border border-[#C59B52]/65 p-3 rounded-xl shadow-[0_36px_75px_rgba(0,0,0,0.99),inset_0_1px_0_#FFFFFF] -ml-6 mt-12">
                <div class="flex justify-between font-mono text-[7px] text-[#7D5E46] mb-1.5">
                    <span>ARCHIVAL</span><span>12.26</span>
                </div>
                <div class="space-y-2">
                    <div class="h-20 rounded bg-gradient-to-br from-[#E9D6BE] to-[#D4B696] flex items-end p-1.5"><span class="font-serif italic text-[10px] text-[#3B0714]">I</span></div>
                    <div class="h-20 rounded bg-gradient-to-br from-[#E1C4AC] to-[#C89F84] flex items-end p-1.5"><span class="font-serif italic text-[10px] text-[#3B0714]">II</span></div>
                    <div class="h-20 rounded bg-gradient-to-br from-[#ECDBC7] to-[#D8C0A6] flex items-end p-1.5"><span class="font-serif italic text-[10px] text-[#3B0714]">III</span></div>
                </div>
                <div class="flex justify-between mt-2.5 font-serif italic text-[9px] font-bold tracking-widest text-[#190208]">
                    <span>SNAPBOX</span><span class="font-mono not-italic text-[#5B0C20]">STUDIO</span>
                </div>
            </div>
        </div>

        <div class="relative z-10 text-center max-w-sm">
            <h2 class="font-serif text-3xl font-bold text-[#FCF6EC] leading-snug drop-shadow-[0_6px_18px_rgba(0,0,0,0.8)]">
                Abadikan momen,<br>
                <span class="italic font-normal text-gold-gradient">satu strip sekali.</span>
            </h2>
            <p class="text-xs text-[#CBB8AE] mt-2.5 leading-relaxed">
                Masuk ke bilik foto digital untuk mulai memotret dan menyimpan koleksi stripmu.
            </p>
        </div>
    </div>

    <!-- KOLOM KANAN: Form Masuk -->
    <div class="flex items-center justify-center p-6 sm:p-12">
        <div class="animate-card-in luxury-panel w-full max-w-md rounded-3xl p-8 sm:p-10">
            <!-- Current Page Breadcrumb Indicator -->
            <div class="flex items-center justify-between">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-[#E5C185]"></span>
                    <span class="font-serif italic text-2xl font-bold text-[#FCF6EC]">SnapBox</span>
                </a>
                <span class="font-mono text-[9px] tracking-[0.24em] uppercase px-3 py-1 rounded-full bg-[#24030B] border border-[#E5C185]/35 text-[#E5C185]">
                    Masuk Akun
                </span>
            </div>

            <h1 class="font-serif text-3xl font-bold text-[#FCF6EC] mt-5 tracking-tight">Selamat datang kembali</h1>
            <p class="text-sm text-[#CBB8AE] mt-1">Masuk untuk mulai mencetak foto strip.</p>

            @if($errors->any())
                <div class="mt-5 p-3.5 rounded-2xl bg-rose-950/85 border border-rose-400/35 text-rose-200 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="login-form" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#EADBD0] mb-1.5">Email</label>
                    <input type="email" id="login-email" name="email" value="{{ old('email') }}" required autofocus placeholder="kamu@email.com"
                           class="w-full px-4 py-3 rounded-xl bg-[#0D0104] border border-[#E5C185]/25 text-sm text-[#FCF6EC] placeholder-[#7D645B] shadow-inner focus:outline-none focus:border-[#E5C185] transition">
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#EADBD0] mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" id="login-password" name="password" required placeholder="••••••••"
                               class="w-full px-4 py-3 pr-14 rounded-xl bg-[#0D0104] border border-[#E5C185]/25 text-sm text-[#FCF6EC] placeholder-[#7D645B] shadow-inner focus:outline-none focus:border-[#E5C185] transition">
                        <button type="button" onclick="togglePass('login-password')" class="absolute right-3.5 top-1/2 -translate-y-1/2 font-mono text-[10px] text-[#9E877C] hover:text-[#FCF6EC]">
                            LIHAT
                        </button>
                    </div>
                </div>

                <button type="submit" id="btn-login-submit"
                        class="btn-luxury-primary w-full py-3.5 rounded-full font-bold text-sm mt-2 flex items-center justify-center gap-2">
                    <span id="btn-login-text">Masuk ke Studio</span>
                </button>
            </form>

            <!-- Quick Fill Akun Demo -->
            <div class="mt-6 pt-5 border-t border-[#E5C185]/15">
                <p class="font-mono text-[9px] uppercase tracking-[0.24em] text-[#9E877C] text-center mb-2.5">Akses Cepat Demo</p>
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" onclick="fillDemo('test@gmail.com', '123456789')"
                            class="py-2 px-3 rounded-full bg-[#120105] border border-[#E5C185]/25 hover:border-[#E5C185] active:scale-95 text-xs text-[#EADBD0] hover:text-white transition shadow-md">
                        User Demo
                    </button>
                    <button type="button" onclick="fillDemo('admin@gmail.com', '123456789')"
                            class="py-2 px-3 rounded-full bg-[#120105] border border-[#E5C185]/25 hover:border-[#E5C185] active:scale-95 text-xs text-[#EADBD0] hover:text-white transition shadow-md">
                        Admin Demo
                    </button>
                </div>
            </div>

            <p class="text-center text-xs text-[#CBB8AE] mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#E5C185] hover:text-[#FCF6EC] font-semibold underline underline-offset-4">Daftar</a>
            </p>
        </div>
    </div>

    <script>
        document.getElementById('login-form').addEventListener('submit', function () {
            const btn = document.getElementById('btn-login-submit');
            const txt = document.getElementById('btn-login-text');
            btn.style.opacity = '0.85';
            txt.textContent = 'Membuka Studio...';
        });

        function triggerAuthFlash() {
            const flash = document.getElementById('auth-flash');
            flash.style.opacity = '0.8';
            setTimeout(() => flash.style.opacity = '0', 150);
        }
        function togglePass(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
        function fillDemo(email, pass) {
            document.getElementById('login-email').value = email;
            document.getElementById('login-password').value = pass;
        }
    </script>
</body>
</html>