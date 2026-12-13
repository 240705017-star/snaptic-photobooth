@php
    $safeTotalFrames = $totalFrames ?? (isset($frames) ? count($frames) : (isset($featuredFrames) ? count($featuredFrames) : 14));
    $safePortraits = $samplePortraits ?? [
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80',
    ];
@endphp

<section id="beranda" class="relative max-w-7xl mx-auto px-6 pt-14 pb-20 lg:pt-20 lg:pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Copy -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#F4EFE8] border border-[#E6DFD5]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#9A7B56]"></span>
                <span class="font-mono text-[10px] font-medium text-[#7C603E] uppercase tracking-[0.22em]">Self-Photo &amp; Strip Booth Studio</span>
            </div>

            <h1 class="text-4xl sm:text-6xl font-semibold text-[#181512] leading-[1.08] tracking-tight">
                Abadikan momen,<br>
                <span class="font-serif italic font-normal text-studio-gradient text-5xl sm:text-[68px]">dalam balutan klasik.</span>
            </h1>

            <p class="text-[#6E665F] text-base sm:text-lg max-w-xl leading-relaxed">
                Masuk ke bilik foto digital dengan nuansa studio modern. Dilengkapi <strong class="text-[#181512] font-semibold">Live Photo Motion</strong>, 8 filter real-time, timer fleksibel, dan cetak Twin Strip HD dalam hitungan detik.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-1">
                <a href="{{ auth()->check() ? route('photobooth.booth') : route('login') }}"
                   class="btn-luxury-primary group inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full font-medium text-sm">
                    <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#D6C3AA]" />
                    <span>Masuk ke Bilik Foto</span>
                    <x-snaptic-icon name="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1" />
                </a>
                <a href="#frame-populer"
                   class="group inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-white border border-[#E6DFD5] text-[#181512] font-medium text-sm hover:border-[#9A7B56] transition">
                    <x-snaptic-icon name="frames" class="w-4 h-4 text-[#9A7B56]" />
                    <span>Lihat Katalog Frame</span>
                </a>
            </div>

            <div class="grid grid-cols-3 gap-6 pt-6 border-t border-[#E6DFD5] max-w-md">
                <div>
                    <div class="font-serif italic text-3xl sm:text-4xl text-[#181512]">0{{ $safeTotalFrames }}+</div>
                    <div class="font-mono text-[10px] text-[#6E665F] uppercase tracking-wider mt-1">Koleksi Frame</div>
                </div>
                <div>
                    <div class="font-serif italic text-3xl sm:text-4xl text-[#9A7B56]">Live</div>
                    <div class="font-mono text-[10px] text-[#6E665F] uppercase tracking-wider mt-1">Motion Clip</div>
                </div>
                <div>
                    <div class="font-serif italic text-3xl sm:text-4xl text-[#181512]">QR</div>
                    <div class="font-mono text-[10px] text-[#6E665F] uppercase tracking-wider mt-1">Unduh ke HP</div>
                </div>
            </div>
        </div>

        <!-- Right Interactive Mini Booth -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm luxury-card rounded-[2rem] p-5">
                <div class="flex items-center justify-between mb-3.5 pb-3 border-b border-[#F4EFE8]">
                    <div class="flex items-center gap-2.5">
                        <button type="button" id="snaptic-mascot" onclick="triggerMiniSnap()" title="Uji kilat kamera"
                                class="w-9 h-9 rounded-full bg-[#F4EFE8] border border-[#E6DFD5] text-[#181512] flex items-center justify-center hover:bg-[#181512] hover:text-[#FBF9F5] transition cursor-pointer">
                            <x-snaptic-icon name="aperture" class="w-4 h-4" />
                        </button>
                        <div>
                            <p class="font-serif italic text-lg leading-none text-[#181512]">Snaptic Mini Booth</p>
                            <p class="font-mono text-[9px] text-[#6E665F] mt-1">Klik shutter untuk uji kilat</p>
                        </div>
                    </div>
                    <span id="demo-pose-badge" data-count="1" class="font-mono text-[10px] px-2.5 py-1 rounded-full bg-[#F4EFE8] border border-[#E6DFD5] text-[#7C603E]">
                        Pose #1/4
                    </span>
                </div>

                <div class="relative bg-[#F4EFE8] rounded-2xl p-4 border border-[#E6DFD5] flex flex-col items-center overflow-hidden">
                    <div id="demo-flash" class="pointer-events-none absolute inset-0 bg-white opacity-0 transition-opacity duration-150 z-20"></div>
                    <div class="w-44 h-1.5 rounded-full bg-[#DCD3C6] mb-3"></div>

                    <div id="demo-strip" class="animate-float w-44 p-2.5 rounded-xl shadow-[0_18px_36px_-10px_rgba(24,21,18,0.16)] border border-[#E6DFD5] transition-all duration-300" style="background-color: #FFFFFF;">
                        <div class="space-y-1.5">
                            @foreach(array_slice($safePortraits, 0, 3) as $idx => $imgUrl)
                                <div class="aspect-[16/10] rounded-lg overflow-hidden bg-[#EFE9E0]">
                                    <img src="{{ $imgUrl }}" alt="Demo Pose {{ $idx + 1 }}" loading="lazy"
                                         class="demo-photo w-full h-full object-cover transition-all duration-300">
                                </div>
                            @endforeach
                        </div>
                        <div id="demo-strip-label" class="text-center font-serif italic text-xs tracking-[0.18em] mt-2 text-[#181512]">
                            SNAPTIC &bull; {{ date('Y') }}
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5" title="Ganti warna kertas strip">
                        <button type="button" onclick="setDemoPaper('#FFFFFF','#181512')" class="w-5 h-5 rounded-full bg-[#FFFFFF] border border-[#CBBBA6] hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#181512','#EFE9E0')" class="w-5 h-5 rounded-full bg-[#181512] border border-[#CBBBA6] hover:scale-110 transition cursor-pointer"></button>
                        <button type="button" onclick="setDemoPaper('#F4EFE8','#7C603E')" class="w-5 h-5 rounded-full bg-[#F4EFE8] border border-[#CBBBA6] hover:scale-110 transition cursor-pointer"></button>
                    </div>

                    <div class="flex items-center gap-1 text-[10px] font-mono">
                        <button type="button" onclick="setDemoFilter('none')" class="px-2 py-1 rounded-full bg-[#F4EFE8] border border-[#E6DFD5] text-[#181512] hover:border-[#9A7B56] cursor-pointer">Normal</button>
                        <button type="button" onclick="setDemoFilter('sepia(0.35) contrast(1.08)')" class="px-2 py-1 rounded-full bg-[#F4EFE8] border border-[#E6DFD5] text-[#181512] hover:border-[#9A7B56] cursor-pointer">Vintage</button>
                        <button type="button" onclick="setDemoFilter('grayscale(1) contrast(1.25)')" class="px-2 py-1 rounded-full bg-[#F4EFE8] border border-[#E6DFD5] text-[#181512] hover:border-[#9A7B56] cursor-pointer">Noir</button>
                    </div>

                    <button type="button" onclick="triggerMiniSnap()" title="Jepret Demo"
                            class="w-9 h-9 rounded-full btn-luxury-primary flex items-center justify-center cursor-pointer">
                        <x-snaptic-icon name="aperture" class="w-4 h-4 text-[#D6C3AA]" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>