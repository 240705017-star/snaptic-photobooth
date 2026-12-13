<section id="faq" class="max-w-4xl mx-auto px-6 py-16 border-t border-white/[0.07]">
    <div class="text-center mb-10">
        <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#F47280]">Studio Guide</span>
        <h2 class="font-serif text-3xl font-bold text-[#FFFFFF] mt-1">Pertanyaan yang Sering Ditanyakan</h2>
    </div>

    <div class="space-y-3">
        <details class="luxury-card rounded-2xl p-5 group cursor-pointer" open>
            <summary class="font-serif text-base font-bold text-[#FFFFFF] flex items-center justify-between list-none">
                <span>Bagaimana cara kerja fitur Live Photo di Snaptic?</span>
                <span class="font-mono text-xs text-[#F47280] group-open:rotate-45 transition-transform">+</span>
            </summary>
            <p class="text-xs text-[#A1A1AA] mt-3 leading-relaxed">
                Saat tombol <strong>Live Photo</strong> aktif di panel Settings bilik kamera, sistem otomatis merekam klip video gerak pendek di setiap hitungan mundur sehingga kamu bisa memutar ulang momen ekspresimu atau mengunduh klipnya.
            </p>
        </details>

        <details class="luxury-card rounded-2xl p-5 group cursor-pointer">
            <summary class="font-serif text-base font-bold text-[#FFFFFF] flex items-center justify-between list-none">
                <span>Apakah bisa mengunggah foto dari galeri HP/Laptop?</span>
                <span class="font-mono text-xs text-[#F47280] group-open:rotate-45 transition-transform">+</span>
            </summary>
            <p class="text-xs text-[#A1A1AA] mt-3 leading-relaxed">
                Bisa! Di bilik pemotretan tersedia mode <strong>Upload</strong> di sebelah tombol Webcam. Semua foto yang diunggah tetap otomatis mendapatkan efek filter pilihanmu dan masuk ke bingkai dengan rapi.
            </p>
        </details>

        <details class="luxury-card rounded-2xl p-5 group cursor-pointer">
            <summary class="font-serif text-base font-bold text-[#FFFFFF] flex items-center justify-between list-none">
                <span>Apakah hasil cetakan tersimpan di akun saya?</span>
                <span class="font-mono text-xs text-[#F47280] group-open:rotate-45 transition-transform">+</span>
            </summary>
            <p class="text-xs text-[#A1A1AA] mt-3 leading-relaxed">
                Ya, seluruh hasil cetakanmu tersimpan otomatis di halaman <strong>Galeri Saya</strong> dan dilengkapi kode QR unik untuk langsung diunduh ke ponsel kapan saja.
            </p>
        </details>
    </div>

    <!-- Final CTA Banner -->
    <div class="mt-14 luxury-card rounded-[2rem] p-8 sm:p-10 text-center border border-[#F47280]/40 shadow-[0_24px_48px_rgba(0,0,0,0.95)]">
        <span class="inline-block px-3 py-1 rounded-full bg-[#1A1419] border border-[#F47280]/35 font-mono text-[10px] text-[#F47280] uppercase tracking-[0.24em]">
            Ready When You Are • ‿ •
        </span>
        <h3 class="font-serif text-3xl sm:text-4xl font-bold text-[#FFFFFF] mt-3">
            Siap mencetak strip pertamamu?
        </h3>
        <p class="text-sm text-[#A1A1AA] max-w-md mx-auto mt-2">
            Pilih bingkai favoritmu, atur filter studio, dan abadikan pose terbaik dalam hitungan detik.
        </p>
        <div class="mt-6">
            <a href="{{ auth()->check() ? route('photobooth.booth') : route('register') }}"
               class="btn-luxury-primary inline-flex items-center gap-2.5 px-8 py-4 rounded-full font-bold text-sm">
                <span>Mulai Sesi Photobooth</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>
</section>