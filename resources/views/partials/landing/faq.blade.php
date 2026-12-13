<section id="faq" class="max-w-4xl mx-auto px-6 pb-24">
    <div class="text-center mb-10">
        <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.25em] text-indigo-600 mb-2">Studio Guide</p>
        <h2 class="font-display text-3xl font-extrabold text-slate-900">Pertanyaan Umum</h2>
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
                <summary class="flex items-center justify-between gap-4 font-semibold text-sm text-slate-900 list-none">
                    <span>{{ $item[0] }}</span>
                    <span class="font-mono text-indigo-600 font-bold group-open:rotate-45 transition-transform">+</span>
                </summary>
                <p class="text-sm text-slate-600 mt-3 pt-3 border-t border-slate-100 leading-relaxed">
                    {{ $item[1] }}
                </p>
            </details>
        @endforeach
    </div>

    <!-- Clean Final CTA Banner -->
    <div class="mt-20 luxury-card rounded-[2.25rem] p-8 sm:p-12 text-center space-y-6 bg-gradient-to-br from-white via-indigo-50/40 to-sky-50/40">
        <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.25em] text-indigo-600">Ready When You Are</p>
        <h2 class="font-display text-3xl sm:text-5xl font-extrabold text-slate-900">Siap masuk ke bilik foto?</h2>
        <p class="text-slate-600 text-sm sm:text-base max-w-lg mx-auto">
            Pilih bingkai favoritmu, atur timer, dan abadikan ekspresi terbaik dalam hitungan detik.
        </p>
        <div>
            <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
               class="btn-luxury-primary inline-flex items-center gap-2.5 px-8 py-4 rounded-2xl font-bold text-sm">
                <x-snaptic-icon name="aperture" class="w-4 h-4 text-indigo-300" />
                <span>Mulai Sesi Foto Sekarang</span>
            </a>
        </div>
    </div>
</section>