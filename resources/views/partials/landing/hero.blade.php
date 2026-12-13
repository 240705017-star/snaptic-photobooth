@php
    $safeTotalFrames = $totalFrames ?? (isset($frames) ? count($frames) : (isset($featuredFrames) ? count($featuredFrames) : 14));
    $safePortraits = $samplePortraits ?? [
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80',
    ];
@endphp
<section id="beranda" class="relative max-w-7xl mx-auto px-6 pt-12 pb-20 lg:pt-16 lg:pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Copy -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-50 border border-indigo-200/80 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                <span class="font-mono text-[10px] font-semibold text-indigo-700 uppercase tracking-[0.2em]">Self-Photo &amp; Strip Booth Studio</span>
            </div>

            <h1 class="font-display text-4xl sm:text-6xl font-extrabold text-slate-900 leading-[1.06] tracking-tight">
                Abadikan momen,<br>
                <span class="text-studio-gradient">dalam balutan klasik.</span>
            </h1>

            <p class="text-slate-600 text-base sm:text-lg max-w-xl leading-relaxed">
                Masuk ke bilik foto digital dengan nuansa studio modern. Dilengkapi <strong class="text-slate-900 font-semibold">Live Photo Motion</strong>, 8 filter real-time, timer fleksibel, dan cetak Twin Strip HD dalam hitungan detik.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-luxury-primary group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-2xl font-bold text-sm">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 text-indigo-300" />
                    <span>Masuk ke Bilik Foto</span>
                    <x-snaptic-icon name="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                </a>
                <a href="#frame-populer"
                   class="group inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-2xl bg-white border border-slate-200 text-slate-800 font-bold text-sm shadow-xs hover:border-indigo-300 hover:bg-indigo-50/40 transition">
                    <x-snaptic-icon name="frames" class="w-4 h-4 text-indigo-600" />
                    <span>Lihat Katalog Frame</span>
                </a>
            </div>

            <div class="grid grid-cols-3 gap-6 pt-6 border-t border-slate-200/80 max-w-md">
                <div>
                    <div class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">0{{ $safeTotalFrames }}+</div>
                    <div class="font-mono text-[10px] font-medium text-slate-500 uppercase tracking-wider mt-1">Koleksi Frame</div>
                </div>
                <div>
                    <div class="font-display text-2xl sm:text-3xl font-extrabold text-indigo-600">Live</div>
                    <div class="font-mono text-[10px] font-medium text-slate-500 uppercase tracking-wider mt-1">Motion Clip</div>
                </div>
                <div>
                    <div class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">QR</div>
                    <div class="font-mono text-[10px] font-medium text-slate-500 uppercase tracking-wider mt-1">Unduh ke HP</div>
                </div>
            </div>
        </div>

        <!-- Right Interactive Mini Booth (Clean Light Studio Machine) -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm luxury-card rounded-[2rem] p-5">
                <!-- Studio Header -->
                <div class="flex items-center justify-between mb-3.5 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="snaptic-mascot" onclick="triggerMiniSnap()" title="Uji kilat kamera"
                                class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition cursor-pointer">
                            <x-snaptic-icon name="aperture" class="w-4 h-4" />
                        </button>
                        <div>
                            <p class="font-display text-sm font-bold text-slate-900">Snaptic Mini Booth</p>
                            <p class="font-mono text-[9px] text-slate-500">Klik shutter untuk uji kilat</p>
                        </div>
                    </div>
                    <span id="demo-pose-badge" data-count="1" class="font-mono text-[10px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700">
                        Pose #1/4
                    </span>
                </div>

                <!-- Printed Strip Chamber (Soft Studio Light Box) -->
                <div class="relative bg-slate-100/90 rounded-2xl p-4 border border-slate-200/80 flex flex-col items-center overflow-hidden">
                    <div id="demo-flash" class="pointer-events-none absolute inset-0 bg-white opacity-0 transition-opacity duration-150 z-20"></div>

                    <!-- Dispenser Slot Bar -->
                    <div class="w-48 h-2 rounded-full bg-slate-300/90 border border-slate-300 mb-3 shadow-inner"></div>

                    <div id="demo-strip" class="animate-float w-44 p-2.5 rounded-xl shadow-[0_18px_36px_-8px_rgba(15,23,42,0.18)] border border-slate-200/70 transition-all duration-300" style="background-color: #FFFFFF;">
                        <div class="space-y-1.5">
                            @foreach(array_slice($safePortraits, 0, 3) as $idx => $imgUrl)
                                <div class="aspect-[16/10] rounded-lg overflow-hidden bg-slate-200">
                                    <img src="{{ $imgUrl }}" alt="Demo Pose {{ $idx + 1 }}" loading="lazy"
                                         class="demo-photo w-full h-full object-cover transition-all duration-300">
                                </div>
                            @endforeach
                        </div>
                        <div id="demo-strip-label" class="text-center font-display font-extrabold text-[10px] tracking-[0.2em] mt-2 text-slate-900">
                            SNAPTIC &bull; {{ date('Y') }}
                        </div>
                    </div>
                </div>

                <!-- Interactive Controls -->
                <div class="mt-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5" title="Ganti warna kertas strip">
                        <button type="button" onclick="setDemoPaper('#FFFFFF','#0F172A')" class="w-5 h-5 rounded-full bg-[#FFFFFF] border border-slate-300 shadow-xs hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#111827','#F8FAFC')" class="w-5 h-5 rounded-full bg-[#111827] border border-slate-300 shadow-xs hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#EEF2FF','#312E81')" class="w-5 h-5 rounded-full bg-[#EEF2FF] border border-indigo-200 shadow-xs hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#ECFDF5','#065F46')" class="w-5 h-5 rounded-full bg-[#ECFDF5] border border-emerald-200 shadow-xs hover:scale-110 transition cursor-pointer"></button>
                    </div>

                    <div class="flex items-center gap-1 text-[10px] font-mono">
                        <button type="button" onclick="setDemoFilter('none')" class="px-2 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-medium hover:border-indigo-300 hover:bg-white cursor-pointer">Normal</button>
                        <button type="button" onclick="setDemoFilter('sepia(0.35) contrast(1.08)')" class="px-2 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-medium hover:border-indigo-300 hover:bg-white cursor-pointer">Vintage</button>
                        <button type="button" onclick="setDemoFilter('grayscale(1) contrast(1.25)')" class="px-2 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-medium hover:border-indigo-300 hover:bg-white cursor-pointer">Noir</button>
                    </div>

                    <button type="button" onclick="triggerMiniSnap()" title="Jepret Demo"
                            class="w-9 h-9 rounded-full btn-luxury-primary flex items-center justify-center cursor-pointer">
                        <x-snaptic-icon name="aperture" class="w-4 h-4 text-indigo-300" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>