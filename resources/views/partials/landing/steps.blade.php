<section id="cara-kerja" class="py-16 border-t border-[#E5C185]/15 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#E5C185]">Seamless Workflow</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#F5F0E1] mt-1">Tiga langkah menuju cetakan klasik.</h2>
        </div>
        <a href="{{ auth()->check() ? route('frames.index') : route('register') }}" class="font-mono text-xs text-[#E5C185] hover:underline">
            Mulai Sesi Sekarang &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="luxury-card snaptic-card-shadow rounded-3xl p-6">
            <div class="font-mono text-xs text-[#E5C185] mb-2">LANGKAH 01</div>
            <h3 class="font-sans text-[24px] font-bold text-[#F5F0E1]">Pilih Template Frame</h3>
            <p class="text-xs text-[#CBB8AE] mt-2 leading-relaxed">Tentukan desain Twin Strip atau Grid favorit dari katalog tematik yang sudah dikurasi.</p>
        </div>

        <div class="luxury-card snaptic-card-shadow rounded-3xl p-6">
            <div class="font-mono text-xs text-[#E5C185] mb-2">LANGKAH 02</div>
            <h3 class="font-sans text-[24px] font-bold text-[#F5F0E1]">Atur Filter &amp; Berpose</h3>
            <p class="text-xs text-[#CBB8AE] mt-2 leading-relaxed">Pilih timer 1s/3s/5s dan filter warna, lalu ambil pose atau ulangi jepretan hingga puas.</p>
        </div>

        <div class="luxury-card snaptic-card-shadow rounded-3xl p-6">
            <div class="font-mono text-xs text-[#E5C185] mb-2">LANGKAH 03</div>
            <h3 class="font-sans text-[24px] font-bold text-[#F5F0E1]">Cetak, GIF &amp; Scan QR</h3>
            <p class="text-xs text-[#CBB8AE] mt-2 leading-relaxed">Unduh strip resolusi penuh, animasi GIF, atau scan QR untuk menyimpan ke galeri HP.</p>
        </div>
    </div>
    </div>
</section>