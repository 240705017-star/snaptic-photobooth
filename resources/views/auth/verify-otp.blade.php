@extends('layouts.snapbox')

@section('title', 'Verifikasi Kode — Snaptic Studio')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md rounded-3xl bg-[#FFFFFF] border border-[#E7E2DA] p-8 snaptic-card-shadow">
        <div class="text-center space-y-2 mb-6">
            <span class="font-mono text-[10px] uppercase tracking-[0.25em] text-[#4E131D] font-semibold">Keamanan Perangkat Baru</span>
            <h1 class="font-serif italic text-3xl text-[#141B34]">Verifikasi Kode</h1>
            <p class="text-[13px] text-[#36454F]">
                Kami telah mengirim kode 6 digit ke email Anda. Perangkat ini akan otomatis diingat setelah diverifikasi.
            </p>
        </div>

        <form method="POST" action="{{ route('otp.verify') }}" class="space-y-5">
            @csrf
            <div>
                <label for="code" class="block text-xs font-mono uppercase tracking-[0.18em] text-[#36454F] mb-2">Kode 6 Digit</label>
                <input id="code" name="code" type="text" inputmode="numeric" maxlength="6" required autofocus
                       placeholder="000000"
                       class="w-full text-center font-mono text-2xl tracking-[0.5em] px-4 py-3 rounded-2xl border border-[#E7E2DA] bg-[#FDFBF8] text-[#141B34] focus:outline-none focus:border-[#4E131D]">
                @error('code')
                    <p class="mt-2 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-full btn-burgundy text-white text-sm font-medium snaptic-cta-shadow cursor-pointer">
                Verifikasi &amp; Masuk
            </button>
        </form>
    </div>
</div>
@endsection
