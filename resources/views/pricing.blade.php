@extends('layouts.snapbox')

@section('title', 'Paket Langganan — Snaptic Studio')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
    <!-- Header -->
    <div class="text-center max-w-2xl mx-auto">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#F5EFEA] border border-[#E7E2DA] mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-[#4E131D]"></span>
            <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#4E131D] font-bold">
                Snaptic Pro Membership
            </span>
        </div>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-[#141B34] tracking-tight leading-tight">
            Buka Semua Template <span class="italic font-normal text-[#4E131D]">Premium.</span>
        </h1>
        <p class="text-sm sm:text-base text-[#36454F] mt-4 leading-relaxed">
            Pilih paket fleksibel mingguan, bulanan, atau tahunan. Akun baru bisa mencoba <strong class="text-[#141B34]">7 hari gratis</strong> terlebih dahulu.
        </p>
    </div>

    @if(auth()->check() && auth()->user()->isPro())
        <div class="mt-8 max-w-xl mx-auto p-4 rounded-2xl bg-[#F5EFEA] border border-[#4E131D]/25 text-center">
            <p class="text-xs font-semibold text-[#4E131D]">
                Status Aktif: <span class="uppercase">{{ auth()->user()->subscription_plan }}</span>
                &bull; Berlaku hingga {{ auth()->user()->subscription_expires_at->translatedFormat('d M Y') }}
            </p>
        </div>
    @endif

    <!-- Banner Free Trial 7 Hari -->
    @if(!auth()->check() || auth()->user()->canStartTrial())
        <div class="mt-10 rounded-3xl bg-[#141B34] text-white p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-lg">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-[#E7E2DA]">Khusus Pengguna Baru</span>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold mt-1">Coba Gratis 7 Hari</h2>
                <p class="text-xs sm:text-sm text-[#E7E2DA]/80 mt-1.5 max-w-md">
                    Nikmati seluruh template premium Snaptic Studio selama 7 hari penuh tanpa biaya. Satu kali untuk setiap akun.
                </p>
            </div>
            @auth
                <form method="POST" action="{{ route('subscription.trial') }}">
                    @csrf
                    <button type="submit" class="px-7 py-3.5 rounded-full bg-[#FDFBF8] text-[#141B34] text-xs font-bold hover:bg-[#F5EFEA] transition cursor-pointer shrink-0">
                        Mulai Uji Coba 7 Hari &rarr;
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-7 py-3.5 rounded-full bg-[#FDFBF8] text-[#141B34] text-xs font-bold hover:bg-[#F5EFEA] transition shrink-0">
                    Masuk &amp; Klaim 7 Hari Gratis &rarr;
                </a>
            @endauth
        </div>
    @endif

    <!-- Kartu Paket -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10 items-stretch">
        @foreach($plans as $key => $plan)
            @php $isFeatured = $key === 'monthly'; @endphp
            <div class="rounded-3xl p-7 sm:p-8 flex flex-col justify-between border transition {{ $isFeatured ? 'bg-[#FDFBF8] border-[#4E131D] shadow-xl ring-1 ring-[#4E131D]/15' : 'bg-white border-[#E7E2DA] shadow-xs' }}">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-serif text-2xl font-bold text-[#141B34]">{{ $plan['name'] }}</h3>
                        <span class="font-mono text-[10px] uppercase tracking-[0.16em] px-3 py-1 rounded-full font-bold {{ $isFeatured ? 'bg-[#4E131D] text-white' : 'bg-[#F5EFEA] text-[#4E131D]' }}">
                            {{ $plan['badge'] }}
                        </span>
                    </div>
                    <p class="text-xs text-[#36454F] leading-relaxed">{{ $plan['desc'] }}</p>

                    <div class="mt-6 pb-6 border-b border-[#E7E2DA]">
                        <span class="font-serif text-4xl font-bold text-[#141B34]">
                            Rp{{ number_format($plan['price'], 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-[#36454F] font-medium">/ {{ $plan['duration'] }}</span>
                    </div>

                    <ul class="mt-6 space-y-3 text-xs text-[#141B34]">
                        @foreach($plan['features'] as $feat)
                            <li class="flex items-center gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-[#4E131D]/10 text-[#4E131D] flex items-center justify-center text-[10px] font-bold shrink-0">&check;</span>
                                <span>{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-8">
                    @auth
                        <form method="POST" action="{{ route('subscription.subscribe') }}">
                            @csrf
                            <input type="hidden" name="plan" value="{{ $key }}">
                            <button type="submit" class="w-full py-3.5 rounded-full text-xs font-bold transition cursor-pointer {{ $isFeatured ? 'bg-[#4E131D] text-white hover:bg-[#3A0D15]' : 'bg-[#F5EFEA] text-[#141B34] border border-[#E7E2DA] hover:border-[#4E131D]' }}">
                                Pilih Paket {{ $plan['name'] }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-center w-full py-3.5 rounded-full text-xs font-bold transition {{ $isFeatured ? 'bg-[#4E131D] text-white hover:bg-[#3A0D15]' : 'bg-[#F5EFEA] text-[#141B34] border border-[#E7E2DA] hover:border-[#4E131D]' }}">
                            Masuk untuk Berlangganan
                        </a>
                    @endauth
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection