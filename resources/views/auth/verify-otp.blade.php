<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Keamanan — Snaptic Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;700&family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        burgundy: '#4A0E17',
                        'burgundy-dark': '#32080E',
                        gold: '#C6A87C',
                        cream: '#FAF7F2',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-cream min-h-screen flex items-center justify-center p-4 font-sans text-stone-800 relative overflow-hidden">
    <div class="pointer-events-none select-none fixed inset-0 flex items-center justify-center opacity-[0.03]">
        <span class="font-serif text-[14vw] font-bold tracking-widest uppercase text-burgundy">SNAPTIC</span>
    </div>

    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-[0_20px_60px_-15px_rgba(74,14,23,0.12)] border border-stone-200/80 overflow-hidden">
        <div class="h-1.5 w-full bg-gradient-to-r from-burgundy via-gold to-burgundy"></div>

        <div class="p-8 sm:p-10">
            <div class="flex flex-col items-center text-center mb-8">
                <div class="w-12 h-12 rounded-xl bg-burgundy/5 border border-gold/40 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-burgundy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M14.31 8l5.74 9.94M9.69 8h11.48M7.38 12l5.74-9.94M9.69 16L3.95 6.06M14.31 16H2.83M16.62 12l-5.74 9.94"/>
                    </svg>
                </div>
                <span class="font-mono text-[10px] tracking-[0.22em] uppercase text-gold font-semibold mb-2">
                    Keamanan Perangkat Baru
                </span>
                <h1 class="font-serif text-3xl font-bold text-burgundy tracking-tight">
                    Verifikasi Kode
                </h1>
                <p class="text-sm text-stone-500 mt-2.5 leading-relaxed">
                    Masukkan 6 digit kode OTP yang telah kami kirim ke
                    <span class="font-medium text-stone-700">{{ session('otp_email', 'email Anda') }}</span>.
                    Perangkat ini akan otomatis diingat setelah terverifikasi.
                </p>
            </div>

            @if (session('error'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('success'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @error('code')
                <div class="mb-5 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                    {{ $message }}
                </div>
            @enderror

            <form method="POST" action="{{ route('otp.verify') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="code" class="block font-mono text-[11px] uppercase tracking-[0.18em] text-stone-500 mb-2.5 text-center">
                        Kode 6 Digit
                    </label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        autocomplete="one-time-code"
                        required
                        autofocus
                        placeholder="000000"
                        class="w-full py-4 px-3 text-center font-mono text-3xl font-bold tracking-[0.45em] text-burgundy bg-cream/60 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gold/60 focus:border-burgundy transition placeholder:text-stone-300"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-3.5 px-6 rounded-xl bg-burgundy hover:bg-burgundy-dark text-white font-semibold text-sm tracking-wide shadow-lg shadow-burgundy/20 transition-all duration-200 cursor-pointer"
                >
                    Verifikasi &amp; Masuk
                </button>
            </form>

            <div class="mt-7 pt-6 border-t border-stone-100 text-center">
                <p class="text-xs text-stone-500 mb-2">Tidak menerima email kode OTP?</p>

                <form id="resend-form" method="POST" action="{{ route('otp.resend') }}">
                    @csrf
                    <button
                        type="submit"
                        id="resend-btn"
                        disabled
                        class="font-mono text-xs font-semibold tracking-wider uppercase text-stone-400 cursor-not-allowed transition"
                    >
                        Kirim ulang dalam <span id="countdown">60</span>d
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('resend-btn');
            const codeInput = document.getElementById('code');
            let seconds = 60;

            if (codeInput) {
                codeInput.addEventListener('input', function () {
                    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
                });
            }

            const timer = setInterval(() => {
                seconds--;
                const span = document.getElementById('countdown');
                if (seconds > 0) {
                    if (span) span.textContent = seconds;
                } else {
                    clearInterval(timer);
                    btn.disabled = false;
                    btn.classList.remove('text-stone-400', 'cursor-not-allowed');
                    btn.classList.add('text-burgundy', 'hover:text-gold', 'cursor-pointer', 'underline', 'underline-offset-4');
                    btn.textContent = 'Kirim Ulang Kode Sekarang';
                }
            }, 1000);
        })();
    </script>
</body>
</html>
