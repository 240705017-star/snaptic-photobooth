@extends('layouts.snapbox')

@section('title', 'Verifikasi Kode — Snaptic Studio')

@section('content')
<div class="relative min-h-[75vh] flex items-center justify-center px-4 py-12 overflow-hidden">
    {{-- Watermark Latar Belakang SNAPTIC --}}
    <div class="pointer-events-none select-none fixed inset-0 flex items-center justify-center opacity-[0.03] z-0">
        <span class="font-serif text-[14vw] font-bold tracking-widest uppercase text-[#4E131D]">SNAPTIC</span>
    </div>

    <div class="relative z-10 w-full max-w-md rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] overflow-hidden snaptic-card-shadow">
        {{-- Accent Bar --}}
        <div class="h-1.5 w-full bg-gradient-to-r from-[#4E131D] via-[#C6A87C] to-[#4E131D]"></div>

        <div class="p-8 sm:p-10">
            {{-- Header & Logo Bulat --}}
            <div class="flex flex-col items-center text-center mb-7">
                <div class="w-12 h-12 rounded-full bg-[#4E131D]/5 border border-[#C6A87C]/50 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[#4E131D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M14.31 8l5.74 9.94M9.69 8h11.48M7.38 12l5.74-9.94M9.69 16L3.95 6.06M14.31 16H2.83M16.62 12l-5.74 9.94"/>
                    </svg>
                </div>
                <span class="font-mono text-[10px] uppercase tracking-[0.25em] text-[#4E131D] font-semibold">
                    Keamanan Perangkat Baru
                </span>
                <h1 class="font-serif italic text-3xl text-[#141B34] mt-1">
                    Verifikasi Kode
                </h1>
                <p class="text-[13px] text-[#36454F] mt-2 leading-relaxed">
                    Kami telah mengirim kode 6 digit ke
                    <span class="font-medium text-[#141B34]">{{ session('otp_email', 'email Anda') }}</span>.
                    Perangkat ini akan otomatis diingat setelah diverifikasi.
                </p>
            </div>

            {{-- Alerts --}}
            @if (session('error'))
                <div class="mb-5 px-4 py-3 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('success'))
                <div class="mb-5 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Form Verifikasi --}}
            <form method="POST" action="{{ route('otp.verify') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="code" class="block text-center text-[11px] font-mono uppercase tracking-[0.2em] text-[#36454F] mb-2.5">
                        Kode 6 Digit
                    </label>
                    <input
                        id="code"
                        name="code"
                        type="text"
                        inputmode="numeric"
                        maxlength="6"
                        autocomplete="one-time-code"
                        required
                        autofocus
                        placeholder="000000"
                        class="w-full text-center font-mono text-3xl font-semibold tracking-[0.45em] px-4 py-3.5 rounded-2xl border border-[#E7E2DA] bg-[#FDFBF8] text-[#141B34] focus:outline-none focus:ring-2 focus:ring-[#C6A87C]/50 focus:border-[#4E131D] transition placeholder:text-[#141B34]/20"
                    >
                    @error('code')
                        <p class="mt-2 text-xs text-red-700 text-center">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-3.5 rounded-full btn-burgundy text-white text-sm font-medium snaptic-cta-shadow cursor-pointer transition hover:opacity-95">
                    Verifikasi &amp; Masuk
                </button>
            </form>

            {{-- Countdown & Kirim Ulang (Tipis / Normal) --}}
            <div class="mt-7 pt-5 border-t border-[#E7E2DA] text-center">
                <p class="text-[12px] text-[#36454F] mb-2">Tidak menerima kode di inbox atau spam?</p>
                <form method="POST" action="{{ route('otp.resend') }}">
                    @csrf
                    <button
                        type="submit"
                        id="resend-btn"
                        disabled
                        class="font-mono text-[11px] font-normal uppercase tracking-[0.16em] text-[#36454F]/60 cursor-not-allowed transition"
                    >
                        Kirim ulang dalam <span id="countdown">60</span>d
                    </button>
                </form>
            </div>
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
                btn.classList.remove('text-[#36454F]/60', 'cursor-not-allowed', 'font-normal');
                btn.classList.add('text-[#4E131D]', 'hover:text-[#141B34]', 'cursor-pointer', 'underline', 'underline-offset-4', 'font-medium');
                btn.textContent = 'Kirim Ulang Kode Sekarang';
            }
        }, 1000);
    })();
</script>
@endsection