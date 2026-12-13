@php
    $safePortraits = $samplePortraits ?? [
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80',
    ];
@endphp
<section id="showcase" class="max-w-7xl mx-auto px-6 pb-24">
    <div class="luxury-card rounded-[2.25rem] p-8 sm:p-12">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.25em] text-indigo-600 mb-3">Editorial Output</p>
            <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">Hasil cetak dengan karakter khas.</h2>
            <p class="text-slate-600 text-sm mt-3">
                Pratinjau komposisi strip 3-pose dan 4-pose dengan tekstur kertas foto matte dan warna akurat.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
            <!-- Strip 1 -->
            <div class="flex flex-col items-center">
                <div class="w-52 p-3 rounded-2xl bg-white border border-slate-200 shadow-[0_18px_36px_-10px_rgba(15,23,42,0.14)] -rotate-2 hover:rotate-0 transition-transform duration-300">
                    <div class="space-y-2">
                        @foreach(array_slice($safePortraits, 0, 3) as $imgUrl)
                            <div class="aspect-[4/3] rounded-lg overflow-hidden bg-slate-100">
                                <img src="{{ $imgUrl }}" alt="Ivory Strip" loading="lazy" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                    <p class="text-center font-display font-extrabold text-[10px] tracking-[0.2em] text-slate-900 mt-2.5">SNAPTIC &bull; IVORY</p>
                </div>
                <span class="font-mono text-[11px] font-medium text-slate-500 mt-4">01 / Classic Ivory 3-Pose</span>
            </div>

            <!-- Strip 2 (Center Highlight) -->
            <div class="flex flex-col items-center">
                <div class="w-56 p-3.5 rounded-2xl bg-slate-900 border border-slate-800 shadow-[0_24px_48px_-12px_rgba(15,23,42,0.28)] hover:scale-[1.02] transition-transform duration-300">
                    <div class="space-y-2">
                        @foreach($safePortraits as $imgUrl)
                            <div class="aspect-[16/10] rounded-lg overflow-hidden bg-slate-800">
                                <img src="{{ $imgUrl }}" alt="Noir Strip" loading="lazy" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                    <p class="text-center font-display font-extrabold text-[10px] tracking-[0.22em] text-indigo-300 mt-3">SNAPTIC &bull; NOIR EDITION</p>
                </div>
                <span class="font-mono text-[11px] font-semibold text-indigo-600 mt-4">02 / Signature Noir 4-Pose</span>
            </div>

            <!-- Strip 3 -->
            <div class="flex flex-col items-center">
                <div class="w-52 p-3 rounded-2xl bg-indigo-50/90 border border-indigo-200 shadow-[0_18px_36px_-10px_rgba(79,70,229,0.14)] rotate-2 hover:rotate-0 transition-transform duration-300">
                    <div class="space-y-2">
                        @foreach(array_slice($safePortraits, 1, 3) as $imgUrl)
                            <div class="aspect-[4/3] rounded-lg overflow-hidden bg-indigo-100">
                                <img src="{{ $imgUrl }}" alt="Periwinkle Strip" loading="lazy" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                    <p class="text-center font-display font-extrabold text-[10px] tracking-[0.2em] text-indigo-950 mt-2.5">SNAPTIC &bull; PASTEL</p>
                </div>
                <span class="font-mono text-[11px] font-medium text-slate-500 mt-4">03 / Pastel Studio 3-Pose</span>
            </div>
        </div>
    </div>
</section>