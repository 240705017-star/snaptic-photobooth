<!-- Running Studio Spec Ticker -->
<div class="border-y border-slate-200/80 bg-white py-3.5 overflow-hidden">
    <div class="animate-marquee font-mono text-[11px] font-medium tracking-[0.22em] text-slate-500 uppercase">
        @for($i = 0; $i < 2; $i++)
            <div class="flex items-center gap-8 pr-8">
                <span>1200 &times; 1750 Twin Strip</span>
                <span class="text-indigo-500">&bull;</span>
                <span>Instant QR Download</span>
                <span class="text-emerald-500">&bull;</span>
                <span>Mirror &amp; Delay Timer</span>
                <span class="text-indigo-500">&bull;</span>
                <span>Live Photo Motion</span>
                <span class="text-sky-500">&bull;</span>
                <span>8 Studio Filters</span>
                <span class="text-indigo-500">&bull;</span>
            </div>
        @endfor
    </div>
</div>

<!-- Studio Features Bento -->
<section id="fitur" class="max-w-7xl mx-auto px-6 py-24">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
        <div>
            <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.25em] text-indigo-600 mb-3">Studio Craftsmanship</p>
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">Bilik foto digital dengan rasa studio sungguhan.</h2>
        </div>
        <p class="text-slate-600 text-sm max-w-md">
            Setiap sesi dirancang tanpa antre dan tanpa aplikasi tambahan—cukup buka kamera, pilih bingkai, dan unduh hasil cetaknya.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="luxury-card rounded-3xl p-7 space-y-4">
            <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-200 flex items-center justify-center font-mono text-sm font-bold text-indigo-600">01</div>
            <h3 class="font-display text-xl font-bold text-slate-900">Live Photo Motion</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                Setiap pose terekam menjadi klip gerak lembut 2 detik yang hidup di dalam bingkai—siap dibagikan ke Instagram Story &amp; Reels.
            </p>
        </div>

        <div class="luxury-card rounded-3xl p-7 space-y-4">
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-center font-mono text-sm font-bold text-emerald-600">02</div>
            <h3 class="font-display text-xl font-bold text-slate-900">8 Filter Studio Real-Time</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                Dari <em class="text-slate-900 font-medium">Soft Glow</em>, <em class="text-slate-900 font-medium">Vintage Film</em>, hingga <em class="text-slate-900 font-medium">Classic Noir</em>—langsung terlihat di layar kamera sebelum tombol rana ditekan.
            </p>
        </div>

        <div class="luxury-card rounded-3xl p-7 space-y-4">
            <div class="w-11 h-11 rounded-2xl bg-sky-50 border border-sky-200 flex items-center justify-center font-mono text-sm font-bold text-sky-600">03</div>
            <h3 class="font-display text-xl font-bold text-slate-900">Twin Strip 1200&times;1750</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                Cetakan ganda siap potong atau simpan tunggal beresolusi tinggi dengan kode QR instan langsung ke ponsel.
            </p>
        </div>
    </div>
</section>