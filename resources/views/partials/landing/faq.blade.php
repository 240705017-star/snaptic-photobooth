<section id="faq" class="bg-[#F3F6F7] text-[#0E222B] py-20">
    <div class="max-w-4xl mx-auto px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <div class="flex items-center gap-3 font-mono text-[10px] tracking-[0.26em] text-[#4A6470] uppercase mb-2">
                    <span>04</span>
                    <span class="w-8 h-[1px] bg-[#0E222B]/25"></span>
                    <span>PANDUAN STUDIO</span>
                </div>
                <h2 class="font-serif text-3xl sm:text-4xl font-normal text-[#0E222B]">Pertanyaan Umum</h2>
            </div>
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
                <details class="group luxury-card rounded-2xl p-5 cursor-pointer">
                    <summary class="flex items-center justify-between gap-4 font-semibold text-sm text-[#0E222B] list-none">
                        <span>{{ $item[0] }}</span>
                        <span class="w-6 h-6 rounded-full bg-[#EDF2F4] text-[#0E222B] flex items-center justify-center font-mono text-xs group-open:rotate-45 transition-transform">+</span>
                    </summary>
                    <p class="text-sm text-[#4A6470] mt-3 pt-3 border-t border-[#E2E9EC] leading-relaxed">
                        {{ $item[1] }}
                    </p>
                </details>
            @endforeach
        </div>
    </div>
</section>