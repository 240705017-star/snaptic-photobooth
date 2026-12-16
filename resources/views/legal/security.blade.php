<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keamanan & Ketentuan — Snaptic Studio</title>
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
            <a href="/" class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-[#4E131D] text-[#FFF8F0] flex items-center justify-center font-editorial italic font-bold text-base">S</span>
                <span class="font-editorial italic font-bold text-xl tracking-tight text-[#141B34]">Snaptic</span>
            </a>
            <div class="flex items-center gap-2 text-sm">
                <a href="/" class="px-3.5 py-1.5 rounded-full text-[#36454F] hover:bg-[#F5EFEA] transition-colors">Beranda</a>
                <a href="/privacy" class="px-3.5 py-1.5 rounded-full text-[#36454F] hover:bg-[#F5EFEA] transition-colors">Privasi</a>
                <a href="/security" class="px-3.5 py-1.5 rounded-full bg-[#F5EFEA] text-[#4E131D] font-semibold">Keamanan</a>
            </div>
        </nav>
    </header>

    <main class="max-w-3xl w-full mx-auto px-5 py-12 flex-1">
        <div class="mb-8">
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#F5EFEA] border border-[#E6DFD5] text-[11px] font-mono tracking-widest uppercase text-[#4E131D] mb-4">
                Infrastruktur & Perlindungan Akun
            </span>
            <h1 class="font-editorial text-4xl sm:text-5xl font-bold text-[#141B34] leading-tight">
                Keamanan & <span class="italic text-[#4E131D]">Ketentuan.</span>
            </h1>
            <p class="mt-3 text-sm sm:text-base text-[#36454F] leading-relaxed">
                Standar perlindungan teknis yang kami terapkan untuk menjaga integritas akun, sesi pengguna, dan setiap momen yang Anda abadikan di Snaptic.
            </p>
        </div>

        <div class="space-y-5">
            <section class="luxury-card rounded-3xl p-6 sm:p-7">
                <h2 class="font-editorial text-2xl font-bold text-[#141B34] mb-2">1. Enkripsi Kredensial & Transportasi HTTPS</h2>
                <p class="text-sm text-[#36454F] leading-relaxed">
                    Seluruh lalu lintas data antara perangkat Anda dan server Snaptic dilindungi enkripsi TLS/HTTPS. Kata sandi akun tidak pernah disimpan dalam bentuk teks biasa, melainkan di-<em>hash</em> menggunakan algoritma kriptografi standar industri (Bcrypt).
                </p>
            </section>

            <section class="luxury-card rounded-3xl p-6 sm:p-7">
                <h2 class="font-editorial text-2xl font-bold text-[#141B34] mb-2">2. Perlindungan Sesi & Anti-Pemalsuan Permintaan</h2>
                <p class="text-sm text-[#36454F] leading-relaxed">
                    Setiap formulir autentikasi, unggahan bingkai, dan tindakan penghapusan dilindungi oleh token verifikasi sesi (CSRF Protection) serta regenerasi ID sesi otomatis saat masuk untuk mencegah pembajakan sesi.
                </p>
            </section>

            <section class="luxury-card rounded-3xl p-6 sm:p-7">
                <h2 class="font-editorial text-2xl font-bold text-[#141B34] mb-2">3. Isolasi Hak Akses Pengguna & Studio Admin</h2>
                <p class="text-sm text-[#36454F] leading-relaxed">
                    Sistem menerapkan pemisahan peran (<em>Role-Based Access Control</em>) secara ketat antara pengunjung, pengguna terdaftar, dan pengelola studio sehingga rute administratif hanya dapat diakses oleh akun berwenang.
                </p>
            </section>

            <section class="luxury-card rounded-3xl p-6 sm:p-7">
                <h2 class="font-editorial text-2xl font-bold text-[#141B34] mb-2">4. Ketentuan Penggunaan Layanan</h2>
                <p class="text-sm text-[#36454F] leading-relaxed">
                    Pengguna bertanggung jawab menjaga kerahasiaan kata sandi akun masing-masing dan setuju untuk tidak mengunggah atau menyebarluaskan konten yang melanggar hukum, hak cipta, maupun norma kesusilaan melalui platform Snaptic.
                </p>
            </section>
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-[#E6DFD5]">
            <a href="/privacy" class="text-sm font-medium text-[#36454F] hover:text-[#141B34]">&larr; Baca Kebijakan Privasi</a>
            <a href="/photobooth" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#4E131D] text-[#FFF8F0] text-sm font-semibold hover:opacity-95 transition-opacity">
                Masuk ke Bilik Foto &rarr;
            </a>
        </div>
    </main>

    <footer class="border-t border-[#E6DFD5] py-6 px-5 text-center text-xs text-[#36454F]">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
            <span>&copy; {{ date('Y') }} Snaptic Studio. Seluruh hak cipta dilindungi.</span>
            <div class="flex items-center gap-5">
                <a href="/privacy" class="hover:text-[#4E131D] transition-colors">Kebijakan Privasi</a>
                <a href="/security" class="text-[#4E131D] font-semibold">Keamanan & Ketentuan</a>
            </div>
        </div>
    </footer>
</body>
</html>