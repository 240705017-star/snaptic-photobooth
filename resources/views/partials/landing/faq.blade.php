<section id="faq" class="max-w-4xl mx-auto px-6 pb-12 ">
    <div class="text-center mb-10">
        <p class="font-mono text-[10px] font-medium uppercase tracking-[0.25em] text-[#8B0000] mb-2">Panduan Studio</p>
        <h2 class="text-3xl font-semibold text-[#8B0000]">Pertanyaan Umum</h2>
    </div>

    <div class="space-y-3">
        @php
            $faqs = [
                ['Apakah perlu mengunduh aplikasi untuk berfoto?', 'Tidak perlu. Snaptic berjalan langsung dari browser ponsel maupun laptop dengan akses kamera HD dan pemrosesan cepat.'],
                ['Bagaimana cara menyimpan hasil foto & Live Motion ke HP?', 'Setelah sesi selesai, Anda dapat mengunduh file foto strip PNG resolusi penuh, video Live Motion, atau memindai QR Code langsung dari ponsel.'],
                ['Apakah bisa mengulang pose sebelum dicetak?', 'Bisa. Anda dapat meninjau setiap jepretan dan menekan tombol Ulangi pada pose tertentu sebelum masuk ke tahap pemilihan filter dan frame.'],
            ];
        @endphp

        @foreach($faqs as $item)
            <details class="group luxury-card snaptic-card-shadow rounded-2xl p-5 cursor-pointer">
                <summary class="flex items-center justify-between gap-4 font-semibold text-sm text-[#8B0000] list-none">
                    <span>{{ $item[0] }}</span>
                    <span class="w-6 h-6 rounded-full bg-[#FFF8F0] text-[#8B0000] flex items-center justify-center font-mono text-xs group-open:rotate-45 transition-transform">+</span>
                </summary>
                <p class="text-[16px] text-[#6B615C] mt-3 pt-3 border-t border-[#FFF8F0] leading-relaxed">
                    {{ $item[1] }}
                </p>
            </details>
        @endforeach
    </div>

    <!-- Editorial Burgundy CTA Banner -->
    <div class="mt-20 rounded-[2.25rem] bg-[#F5F0E1] text-[#8B0000] border border-[#8B0000] hover:bg-[#8B0000] hover:text-[#FFFFFF] snaptic-cta-shadow snaptic-cta-shadow p-8 sm:p-12 text-center space-y-5 shadow-[0_24px_48px_-14px_rgba(110,31,47,0.35)]">
        <p class="font-mono text-[10px] uppercase tracking-[0.25em] text-[#FFF8F0]/80">Siap Mengabadikan Momen</p>
        <h2 class="text-3xl sm:text-5xl font-semibold leading-tight">
            Masuk ke bilik foto, <span class="font-serif italic font-normal text-[#FFF8F0]">sekarang juga.</span>
        </h2>
        <p class="text-[#FFF8F0]/85 text-sm sm:text-base max-w-lg mx-auto">
            Pilih bingkai favoritmu, atur timer, dan abadikan ekspresi terbaik dalam hitungan detik.
        </p>
        <div class="pt-2">
            <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}" class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-[#FFFFFF] text-[#8B0000] text-sm font-semibold shadow-[0_10px_28px_rgba(0,0,0,0.28)] ring-1 ring-[#C8A45D]/50 hover:bg-[#F5F0E1] hover:-translate-y-0.5 transition-all duration-300"><x-snaptic-icon name="camera" class="w-4 h-4 text-[#8B0000]" /><span>Mulai Sesi Foto</span><span>&rarr;</span></a>
        </div>
    </div>
</section>