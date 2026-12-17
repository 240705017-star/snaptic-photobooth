<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi — Snaptic Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F7F3EC; color: #141B34; }
        .font-editorial { font-family: 'Cormorant Garamond', Georgia, serif; }
    </style>
</head>
<body class="snaptic-canvas min-h-screen flex flex-col justify-between antialiased">
    <header class="sticky top-0 z-40 pt-4 px-4">
        <nav class="max-w-5xl mx-auto bg-white/95 border border-[#E6DFD5] rounded-full px-5 py-2.5 flex items-center justify-between shadow-sm">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group shrink-0">
    <span class="w-9 h-9 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#FFFFFF]/25 group-hover:bg-[#3A0D15] transition-colors duration-150">
        <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF]" />
    </span>
    <span class="flex items-baseline gap-2">
        <span class="font-serif italic text-2xl font-medium tracking-tight text-[#141B34]">Snaptic</span>
        <span class="font-mono text-[9px] uppercase tracking-[0.28em] text-[#4E131D] font-semibold">Studio</span>
    </span>
</a>
            <div class="flex items-center gap-2 text-sm">
                <a href="/" class="px-3.5 py-1.5 rounded-full text-[#36454F] hover:bg-[#F5EFEA] transition-colors">Beranda</a>
                <a href="/privacy" class="px-3.5 py-1.5 rounded-full bg-[#F5EFEA] text-[#4E131D] font-semibold">Privasi</a>
                <a href="/security" class="px-3.5 py-1.5 rounded-full text-[#36454F] hover:bg-[#F5EFEA] transition-colors">Keamanan</a>
            </div>
        </nav>
    </header>

    <main class="max-w-3xl w-full mx-auto px-5 py-12 flex-1">
        <div class="mb-8">
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#F5EFEA] border border-[#E6DFD5] text-[11px] font-mono tracking-widest uppercase text-[#4E131D] mb-4">
                Dokumen Legal • Pembaruan 2026
            </span>
            <h1 class="font-editorial text-4xl sm:text-5xl font-bold text-[#141B34] leading-tight">
                Kebijakan <span class="italic text-[#4E131D]">Privasi.</span>
            </h1>
            <p class="mt-3 text-sm sm:text-base text-[#36454F] leading-relaxed">
                Snaptic dirancang dengan prinsip privasi sejak awal. Halaman ini menjelaskan bagaimana kami mengelola akses kamera, penyimpanan hasil foto, dan data akun Anda.
            </p>
        </div>

        <div class="space-y-5">
            <section class="luxury-card rounded-3xl p-6 sm:p-7">
                <h2 class="font-editorial text-2xl font-bold text-[#141B34] mb-2">1. Akses Kamera & Pemrosesan Lokal</h2>
                <p class="text-sm text-[#36454F] leading-relaxed">
                    Pratinjau kamera (<em>live viewfinder</em>) dan penerapan 8 filter sinematik diproses langsung di perangkat Anda melalui peramban. Snaptic tidak pernah merekam atau mengirim umpan kamera ke server sebelum Anda menekan tombol rana dan menyelesaikan sesi foto.
                </p>
            </section>

            <section class="luxury-card rounded-3xl p-6 sm:p-7">
                <h2 class="font-editorial text-2xl font-bold text-[#141B34] mb-2">2. Penyimpanan Foto & Live Motion Clip</h2>
                <p class="text-sm text-[#36454F] leading-relaxed">
                    Hasil cetakan Twin Strip HD dan klip gerak <em>Live Photo Motion</em> disimpan secara terisolasi pada akun Anda agar dapat diakses kembali melalui menu <strong>Galeri Saya</strong> maupun diunduh ke ponsel menggunakan tautan QR pribadi.
                </p>
            </section>

            <section class="luxury-card rounded-3xl p-6 sm:p-7">
                <h2 class="font-editorial text-2xl font-bold text-[#141B34] mb-2">3. Data Akun yang Dikumpulkan</h2>
                <p class="text-sm text-[#36454F] leading-relaxed">
                    Kami hanya menyimpan informasi minimum yang diperlukan untuk autentikasi dan pengelolaan galeri, yaitu nama tampilan, alamat email, serta kata sandi yang telah dienkripsi satu arah. Kami tidak menjual atau membagikan data pribadi Anda kepada pihak ketiga untuk kepentingan iklan.
                </p>
            </section>

            <section class="luxury-card rounded-3xl p-6 sm:p-7">
                <h2 class="font-editorial text-2xl font-bold text-[#141B34] mb-2">4. Kendali Penuh & Penghapusan Data</h2>
                <p class="text-sm text-[#36454F] leading-relaxed">
                    Anda memiliki kendali penuh atas setiap karya yang dibuat. Anda dapat mengunduh atau menghapus foto dari galeri kapan saja, dan file terkait akan dihapus secara permanen dari penyimpanan server kami.
                </p>
            </section>
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-[#E6DFD5]">
            <a href="/" class="text-sm font-medium text-[#36454F] hover:text-[#141B34]">&larr; Kembali ke Beranda</a>
            <a href="/security" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#4E131D] text-[#FFF8F0] text-sm font-semibold hover:opacity-95 transition-opacity">
                Lihat Standar Keamanan &rarr;
            </a>
        </div>
    </main>

    <footer class="snaptic-pro-footer relative mt-16 overflow-hidden border-t border-[#E6DFD5] bg-[#FDFBF8]">
        <!-- Aksen Garis Atas Emas - Burgundy -->
        <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-[#4E131D]/60 to-transparent"></div>

        <div class="relative z-10 max-w-6xl mx-auto px-5 sm:px-6 pt-12 pb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 pb-10">
                <!-- Kolom 1: Brand & Spesifikasi (Lebar 5 kolom di desktop) -->
                <div class="space-y-4 lg:col-span-5 lg:pr-8">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group shrink-0">
                        <span class="w-9 h-9 rounded-full bg-[#4E131D] flex items-center justify-center ring-1 ring-[#FFFFFF]/25 group-hover:bg-[#3A0D15] transition-colors duration-150">
                            <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#FFFFFF]" />
                        </span>
                        <span class="flex items-baseline gap-2">
                            <span class="font-serif italic text-2xl font-medium tracking-tight text-[#141B34]">Snaptic</span>
                            <span class="font-mono text-[9px] uppercase tracking-[0.28em] text-[#4E131D] font-semibold">Studio</span>
                        </span>
                    </a>
                    <p class="text-[13px] leading-relaxed text-[#36454F] max-w-sm">
                        Bilik foto digital berestetika editorial dengan hasil <em>Twin Strip HD</em>, 8 filter sinematik, Live Photo Motion, dan unduhan QR instan.
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full border border-[#E6DFD5] bg-[#FFFFFF] font-mono text-[10px] tracking-wide text-[#36454F]">
                            1200 &times; 1750 HD
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full border border-[#E6DFD5] bg-[#FFFFFF] font-mono text-[10px] tracking-wide text-[#36454F]">
                            Live Motion &amp; QR
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border border-[#E6DFD5] bg-[#FFFFFF] font-mono text-[10px] tracking-wide text-[#36454F]">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Online
                        </span>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi -->
                <div class="lg:col-span-2">
                    <h4 class="text-[11px] font-mono uppercase tracking-[0.22em] text-[#4E131D] font-semibold mb-4">
                        {{ request()->is('admin*') ? 'Admin' : 'Navigasi' }}
                    </h4>
                    <ul class="space-y-2.5 text-[13.5px] text-[#36454F]">
                        @if(request()->is('admin*'))
                            <li><a href="{{ url('/admin/dashboard') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Dashboard</a></li>
                            <li><a href="{{ url('/admin/frames') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Kelola Frame</a></li>
                            <li><a href="{{ url('/admin/users') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Pengguna</a></li>
                            <li><a href="{{ url('/admin/photos') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Hasil Foto</a></li>
                        @else
                            <li><a href="{{ url('/') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Beranda</a></li>
                            <li><a href="{{ auth()->check() ? route('frames.index') : url('/#katalog') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Katalog Frame</a></li>
                            <li><a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Bilik Foto</a></li>
                            <li><a href="{{ auth()->check() ? route('gallery.index') : route('login') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Galeri Saya</a></li>
                        @endif
                    </ul>
                </div>

                <!-- Kolom 3: Akun -->
                <div class="lg:col-span-2">
                    <h4 class="text-[11px] font-mono uppercase tracking-[0.22em] text-[#4E131D] font-semibold mb-4">Akun</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-[#36454F]">
                        @auth
                            @if(request()->is('admin*'))
                                <li><a href="{{ url('/') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Lihat Situs User</a></li>
                            @elseif(auth()->user()->is_admin ?? (auth()->user()->role ?? '') === 'admin')
                                <li><a href="{{ url('/admin/dashboard') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Dashboard Admin</a></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150 cursor-pointer">Keluar Akun</button>
                                </form>
                            </li>
                        @else
                            <li><a href="{{ route('login') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Daftar Akun</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Kolom 4: Legal & Privasi -->
                <div class="lg:col-span-3">
                    <h4 class="text-[11px] font-mono uppercase tracking-[0.22em] text-[#4E131D] font-semibold mb-4">Legal &amp; Privasi</h4>
                    <ul class="space-y-2.5 text-[13.5px] text-[#36454F]">
                        <li><a href="/privacy" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Kebijakan Privasi</a></li>
                        <li><a href="/security" class="inline-block hover:text-[#4E131D] hover:translate-x-0.5 transition-all duration-150">Keamanan &amp; Ketentuan</a></li>
                    </ul>
                </div>
            </div>

            <!-- Baris Bawah -->
            <div class="pt-6 border-t border-[#E6DFD5] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#36454F]/85">
                <span class="font-mono text-[11px] tracking-wide">&copy; {{ date('Y') }} Snaptic Studio &bull; Maison de Photographie</span>
                <div class="flex items-center gap-4 text-[12px]">
                    <a href="/privacy" class="hover:text-[#4E131D] transition-colors">Privasi</a>
                    <span class="text-[#C8A45D]">&bull;</span>
                    <a href="/security" class="hover:text-[#4E131D] transition-colors">Keamanan</a>
                </div>
            </div>
        </div>

        <!-- Editorial Watermark Wordmark Halus di Latar Paling Bawah -->
        <div aria-hidden="true" class="pointer-events-none select-none overflow-hidden flex justify-center -mt-3 -mb-5 sm:-mb-7">
            <span class="font-serif italic text-[4.5rem] sm:text-[7rem] md:text-[8.5rem] leading-none tracking-tight text-[#4E131D]/[0.045] whitespace-nowrap">
                Snaptic Studio
            </span>
        </div>
    </footer>
</body>
</html>