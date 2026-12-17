@extends('layouts.snapbox')

@section('title', 'Bilik Foto ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â Snaptic Maison Atelier')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-16">
    <!-- Header Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.26em] text-[#4E131D]">Live Studio Session</span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#141B34] tracking-tight mt-0.5">Bilik Pemotretan</h1>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Mode Switcher Webcam / Upload -->
            <div class="inline-flex items-center p-1 rounded-full bg-[#FFFFFF] border border-[#E7E2DA]">
                <button type="button" id="btn-mode-webcam" onclick="setMode('webcam')"
                        class="px-5 py-1.5 rounded-full text-xs font-bold bg-[#4E131D] text-[#FFFFFF] shadow transition cursor-pointer">
                    Webcam
                </button>
                <button type="button" id="btn-mode-upload" onclick="setMode('upload')"
                        class="px-5 py-1.5 rounded-full text-xs font-semibold text-[#36454F] hover:text-[#141B34] transition cursor-pointer">
                    Upload
                </button>
            </div>

            <!-- Dropdown Ganti Frame -->
            <div class="relative"><button type="button" onclick="document.getElementById('boothFrameMenu').classList.toggle('hidden')" class="flex items-center justify-between gap-3 px-4 py-2 rounded-full bg-[#FFFFFF] hover:bg-[#F7F3EC]/70 border border-[#E7E2DA] shadow-[0_2px_10px_rgba(20,27,52,0.04)] text-xs font-medium text-[#141B34] transition cursor-pointer"><span>Frame: {{ $selectedFrame->name }} ({{ $selectedFrame->slot_count }} foto)</span><svg class="w-3.5 h-3.5 text-[#4E131D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg></button><div id="boothFrameMenu" class="hidden absolute right-0 mt-2 w-72 rounded-2xl bg-[#FFFFFF] border border-[#E7E2DA] shadow-[0_16px_36px_-8px_rgba(20,27,52,0.16)] p-1.5 z-50">@foreach($frames->whereIn('name',['Snaptic Royal Collage','Snaptic Silver Lace','Snaptic Crimson Pop','Snaptic Cinema Ticket','Snaptic Captured with Love','Snaptic Olive Sparkle','Snaptic Pink Hearts & Bunny']) as $frm)<a href="{{ route('photobooth.booth',['frame_id'=>$frm->id]) }}" class="flex items-center justify-between px-3.5 py-2 rounded-xl text-xs font-medium {{ $frm->id===$selectedFrame->id ? 'bg-[#4E131D] text-[#FFFFFF]' : 'text-[#141B34] hover:bg-[#F7F3EC] hover:text-[#4E131D]' }}"><span>{{ $frm->name }}</span><span class="font-mono text-[10px] opacity-80">{{ $frm->slot_count }} Foto</span></a>@endforeach</div></div>
        </div>
    </div>

    <!-- GRID UTAMA 3 KOLOM: Settings (Kiri) | Kamera & Filter (Tengah) | Hasil Strip (Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM 1 (KIRI): PANEL SETTINGS PROFESIONAL -->
        <aside id="studio-settings-panel" class="lg:col-span-3 bg-[#FFFFFF] shadow-[0_10px_28px_-6px_rgba(20,27,52,0.09),0_2px_6px_rgba(78,19,29,0.04)] rounded-3xl p-5 border border-[#E7E2DA] space-y-5">
            <div class="flex items-center justify-between border-b border-[#E7E2DA] pb-3">
                <h2 class="font-serif text-lg font-bold text-[#141B34]">Settings</h2>
                <span class="font-mono text-[10px] uppercase tracking-widest text-[#4E131D]/80">Studio Pro</span>
            </div>

            <!-- 1. Delay Timer (1s / 3s / 5s) -->
            <div class="space-y-2.5">
                <div class="flex items-center gap-2 text-xs font-semibold text-[#141B34]">
                    <span class="w-6 h-6 rounded-lg bg-[#4E131D]/15 border border-[#E7E2DA] flex items-center justify-center text-[#4E131D]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2.5M9 3h6"/></svg>
                    </span>
                    <span>Delay</span>
                </div>
                <div class="grid grid-cols-3 gap-1.5 p-1 rounded-2xl bg-[#F7F3EC] border border-[#E7E2DA]">
                    <button type="button" data-delay="1" onclick="setDelay(1)"
                            class="delay-btn py-2 rounded-xl text-xs font-bold text-[#36454F] hover:text-[#141B34] transition cursor-pointer">
                        1s
                    </button>
                    <button type="button" data-delay="3" onclick="setDelay(3)"
                            class="delay-btn py-2 rounded-xl text-xs font-bold bg-[#4E131D] text-[#FFFFFF] shadow transition cursor-pointer">
                        3s
                    </button>
                    <button type="button" data-delay="5" onclick="setDelay(5)"
                            class="delay-btn py-2 rounded-xl text-xs font-bold text-[#36454F] hover:text-[#141B34] transition cursor-pointer">
                        5s
                    </button>
                </div>
            </div>

            <!-- 2. Camera Switcher (Front / Back) -->
            <div class="space-y-2.5">
                <div class="flex items-center gap-2 text-xs font-semibold text-[#141B34]">
                    <span class="w-6 h-6 rounded-lg bg-[#4E131D]/15 border border-[#E7E2DA] flex items-center justify-center text-[#4E131D]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    </span>
                    <span>Camera</span>
                </div>
                <button type="button" id="btn-switch-camera" onclick="switchCamera()"
                        class="w-full py-2.5 px-4 rounded-xl bg-[#F7F3EC] border border-[#E7E2DA] hover:border-[#4E131D] text-xs font-semibold text-[#141B34] flex items-center justify-center gap-2 transition cursor-pointer">
                    <svg class="w-4 h-4 text-[#4E131D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 7h-3l-2-2H9L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/><path d="M9 13l3-3 3 3M12 10v6"/></svg>
                    <span id="camera-facing-label">Front</span>
                </button>
            </div>

            <!-- 3. Mirror Toggle Switch -->
            <div class="flex items-center justify-between pt-2 border-t border-[#E7E2DA]">
                <div class="flex items-center gap-2 text-xs font-semibold text-[#141B34]">
                    <span class="w-6 h-6 rounded-lg bg-[#4E131D]/15 border border-[#E7E2DA] flex items-center justify-center text-[#4E131D]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3v18M8 7l-5 5 5 5M16 7l5 5-5 5"/></svg>
                    </span>
                    <span>Mirror</span>
                </div>
                <button type="button" id="toggle-mirror" role="switch" aria-checked="true" onclick="toggleMirror()"
                        class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#4E131D] transition-colors cursor-pointer">
                    <span id="knob-mirror" class="inline-block h-4 w-4 transform rounded-full bg-[#FFFFFF] transition-transform translate-x-6 shadow"></span>
                </button>
            </div>

            <!-- 4. Live Photo Toggle Switch -->
            <div class="space-y-1.5 pt-2 border-t border-[#E7E2DA]">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-xs font-semibold text-[#141B34]">
                        <span class="w-6 h-6 rounded-lg bg-[#4E131D]/15 border border-[#E7E2DA] flex items-center justify-center text-[#4E131D]">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/></svg>
                        </span>
                        <span>Live Photo</span>
                    </div>
                    <button type="button" id="toggle-live" role="switch" aria-checked="true" onclick="toggleLivePhoto()"
                            class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#4E131D] transition-colors cursor-pointer">
                        <span id="knob-live" class="inline-block h-4 w-4 transform rounded-full bg-[#FFFFFF] transition-transform translate-x-6 shadow"></span>
                    </button>
                </div>
                <p id="live-status-hint" class="text-[11px] text-[#36454F]/80 leading-relaxed">
                    Merekam klip gerak 2 detik otomatis pada setiap jepretan.
                </p>
            </div>

            <!-- Quick Action Mulai Sesi -->
            <div class="pt-2">
                <button type="button" id="btn-start-session" onclick="triggerNextCapture()"
                        class="w-full py-3 rounded-2xl bg-[#4E131D] text-[#FFFFFF] text-xs font-bold shadow-lg hover:brightness-105 active:scale-95 transition cursor-pointer">
                    Mulai Sesi<span id="btn-delay-text" class="hidden">3s</span>
                </button>
            </div>
        </aside>

        <!-- KOLOM 2 (TENGAH): VIEWPORT KAMERA & CAROUSEL FILTER -->
        <div class="lg:col-span-6 space-y-4">
            <!-- Box Kamera / Area Upload -->
            <div class="relative w-full aspect-[4/3] bg-[#141B34] border border-[#E7E2DA] rounded-3xl overflow-hidden flex items-center justify-center shadow-[0_14px_32px_rgba(20,27,52,0.18)]">
                <!-- Mode Webcam -->
                <div id="webcam-container" class="w-full h-full relative">
                    <video id="video" autoplay playsinline muted class="w-full h-full object-cover -scale-x-100 transition-all duration-200"></video>

                    <!-- Overlay Efek Khusus (Rainbow / Neon Vignette) -->
                    <div id="filter-overlay-fx" class="pointer-events-none absolute inset-0 transition-opacity duration-300 opacity-0"></div>

                    <!-- Top Bar Badges -->
                    <div class="absolute top-3.5 inset-x-3.5 flex items-center justify-between gap-2 z-20">
                        <div class="flex items-center gap-2">
                            <span id="camera-status" class="font-mono text-[10px] text-[#141B34] bg-[#FFFFFF]/85 backdrop-blur-md border border-[#E7E2DA] px-3 py-1 rounded-full">
                                Menghubungkan...
                            </span>
                            <span id="live-pill-badge" class="inline-flex items-center gap-1.5 font-mono text-[10px] font-bold uppercase tracking-wider text-[#FFFFFF] bg-[#4E131D] px-2.5 py-1 rounded-full shadow">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-ping"></span>
                                LIVE
                            </span>
                        </div>

                        <span id="target-slot-badge" class="font-mono text-[10px] font-bold text-[#141B34] bg-[#FFFFFF]/85 backdrop-blur-md border border-[#E7E2DA] px-3 py-1 rounded-full shadow">
                            0 / {{ $selectedFrame->slot_count }} Foto
                        </span>
                    </div>

                    <!-- Countdown Overlay -->
                    <div id="countdown-overlay" class="hidden absolute inset-0 flex flex-col items-center justify-center bg-[#0B0103]/40 backdrop-blur-[2px] z-20 pointer-events-none">
                        <span id="countdown-number" class="font-serif italic text-8xl font-bold text-[#141B34] drop-shadow-[0_6px_24px_rgba(0,0,0,0.95)]">3</span>
                        <span id="countdown-label" class="font-mono text-xs uppercase tracking-[0.25em] text-[#4E131D] mt-2 drop-shadow">Bersiap Foto #1...</span>
                    </div>

                    <!-- Flash Overlay -->
                    <div id="flash-overlay" class="hidden absolute inset-0 bg-[#FFF8EB] transition-opacity duration-200 z-30 pointer-events-none"></div>

                    <!-- Tombol Shutter Bulat di Bawah Tengah (Seperti Studio Booth) -->
                    <div id="shutter-bar" class="absolute inset-x-0 bottom-4 flex items-center justify-center z-20">
                        <button type="button" id="btn-shutter" onclick="triggerNextCapture()" title="Ambil Foto"
                                class="w-14 h-14 rounded-full bg-[#FFFFFF] p-1 shadow-[0_14px_32px_rgba(20,27,52,0.18)] hover:scale-105 active:scale-95 transition cursor-pointer flex items-center justify-center">
                            <span class="w-full h-full rounded-full border-2 border-[#4E131D]/80 flex items-center justify-center text-[#4E131D]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            </span>
                        </button>
                    </div>

                    <!-- Panel Keputusan Setelah Tiap Snap -->
                    <div id="snap-decision-bar" class="hidden absolute inset-x-0 bottom-4 px-4 flex flex-col items-center z-30">
                        <div class="bg-[#FFFFFF]/95 backdrop-blur-md border border-[#E7E2DA] rounded-2xl px-4 py-3 shadow-[0_14px_32px_rgba(20,27,52,0.18)] flex flex-wrap items-center justify-center gap-3">
                            <span id="snap-decision-text" class="font-mono text-xs text-[#141B34]">
                                Foto #1 tersimpan!
                            </span>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="retakeLastSnap()"
                                        class="px-4 py-2 rounded-full bg-[#F7F3EC] border border-[#4E131D]/45 text-xs font-bold text-[#141B34] hover:bg-[#F7F3EC] hover:text-[#4E131D] transition cursor-pointer">
                                    Ulangi
                                </button>
                                <button type="button" id="btn-continue-snap" onclick="continueNextSnap()"
                                        class="px-5 py-2 rounded-full bg-[#4E131D] text-[#FFFFFF] text-xs font-bold shadow-lg  active:scale-95 transition cursor-pointer">
                                    Lanjutkan (3s)
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mode Upload Galeri -->
                <div id="upload-container" class="hidden w-full h-full flex flex-col items-center justify-center p-8 text-center bg-gradient-to-br from-[#F7F3EC] to-[#F7F3EC]">
                    <p class="font-serif text-lg text-[#141B34] font-semibold">Pilih foto dari perangkatmu untuk mengisi slot</p>
                    <p class="text-xs text-[#36454F] mt-1.5">Filter aktif tetap diterapkan otomatis ke foto yang diunggah</p>
                    <label class="mt-6 px-7 py-3 rounded-full bg-[#4E131D] text-[#FFFFFF] text-xs font-bold cursor-pointer shadow-lg  active:scale-95 transition">
                        Pilih File Foto
                        <input type="file" id="file-input" accept="image/*" multiple class="hidden">
                    </label>
                </div>
            </div>

            <!-- CAROUSEL FILTER REAL-TIME (Bawah Kamera) -->
            <div class="bg-[#FFFFFF] shadow-[0_10px_28px_-6px_rgba(20,27,52,0.09),0_2px_6px_rgba(78,19,29,0.04)] rounded-3xl px-4 py-3.5 border border-[#E7E2DA]">
                <div class="flex items-center justify-between gap-2">
                    <button type="button" onclick="scrollFilters(-1)" aria-label="Filter Sebelumnya"
                            class="w-8 h-8 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] text-[#4E131D] hover:border-[#4E131D] flex items-center justify-center shrink-0 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
                    </button>

                    <div id="filter-carousel" class="flex items-center gap-3 overflow-x-auto no-scrollbar py-1 px-1 scroll-smooth">
                        <!-- Diisi otomatis oleh JS -->
                    </div>

                    <button type="button" onclick="scrollFilters(1)" aria-label="Filter Berikutnya"
                            class="w-8 h-8 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] text-[#4E131D] hover:border-[#4E131D] flex items-center justify-center shrink-0 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                </div>

                <!-- Pagination Dots -->
                <div id="filter-dots" class="flex items-center justify-center gap-1.5 mt-2.5"></div>
            </div>
        </div>

        <!-- KOLOM 3 (KANAN): LIVE PREVIEW & PHOTOS -->
        <div class="lg:col-span-3 bg-[#FFFFFF] shadow-[0_10px_28px_-6px_rgba(20,27,52,0.09),0_2px_6px_rgba(78,19,29,0.04)] rounded-3xl p-5 border border-[#E7E2DA] flex flex-col items-center">
            <div class="w-full flex items-center justify-between border-b border-[#E7E2DA] pb-3 mb-4">
                <div>
                    <span class="font-mono text-[9px] uppercase tracking-[0.22em] text-[#4E131D]">Photos</span>
                    <h2 class="font-serif text-lg font-bold text-[#141B34]">Hasil Cetakan</h2>
                </div>
                <span id="slot-counter" class="font-mono text-xs font-bold text-[#4E131D]">
                    0/{{ $selectedFrame->slot_count }}
                </span>
            </div>

            <div class="w-full py-5 px-4 rounded-xl bg-[#F7F3EC] border border-[#E7E2DA]/80 flex items-center justify-center">@if($selectedFrame->overlay_image)
                <div id="strip-preview-box"
                     class="relative w-52 rounded-xl overflow-hidden border border-[#E7E2DA] shadow-[0_14px_32px_rgba(20,27,52,0.18)]"
                     style="aspect-ratio: {{ $selectedFrame->canvas_width }} / {{ $selectedFrame->canvas_height }}; background-color: {{ $selectedFrame->bg_color }};">

                    @foreach($selectedFrame->slots as $index => $slot)
                        @php
                            $leftPct   = ($slot->x / $selectedFrame->canvas_width) * 100;
                            $topPct    = ($slot->y / $selectedFrame->canvas_height) * 100;
                            $widthPct  = ($slot->width / $selectedFrame->canvas_width) * 100;
                            $heightPct = ($slot->height / $selectedFrame->canvas_height) * 100;
                        @endphp
                        <div id="slot-box-{{ $index }}"
                             onclick="previewSlotLive({{ $index }})"
                             title="Klik untuk putar Live Photo slot #{{ $slot->slot_number }}"
                             class="group absolute overflow-hidden flex items-center justify-center bg-[#FFFFFF] border border-dashed border-[#4E131D]/45 z-10 transition-all cursor-pointer"
                             style="left: {{ $leftPct }}%; top: {{ $topPct }}%; width: {{ $widthPct }}%; height: {{ $heightPct }}%;">
                            <img id="slot-img-{{ $index }}" src="" alt="" class="hidden w-full h-full object-cover">
                            <video id="slot-vid-{{ $index }}" muted loop playsinline class="hidden absolute inset-0 w-full h-full object-cover z-10"></video>
                            <span id="slot-live-tag-{{ $index }}" class="hidden absolute top-1 left-1 px-1.5 py-0.5 rounded bg-[#4E131D] text-[#FFFFFF] font-mono text-[8px] font-extrabold z-20">
                                LIVE
                            </span>
                            <span id="slot-label-{{ $index }}" class="font-mono text-[10px] font-bold text-[#4E131D]/80 z-30">
                                {{ $slot->slot_number }}
                            </span>
                        </div>
                    @endforeach

                    <img src="{{ asset('storage/' . $selectedFrame->overlay_image) }}?v={{ time() }}"
                         alt="{{ $selectedFrame->name }}"
                         class="absolute inset-0 w-full h-full object-cover pointer-events-none z-20">
                </div>
            @else
                <div id="strip-preview-box" class="p-3 rounded-xl shadow-[0_14px_32px_rgba(20,27,52,0.18)] transition-all"
                     style="background-color: {{ $selectedFrame->bg_color }};">
                    <div class="{{ $selectedFrame->layout_type === 'Grid 2x2' ? 'grid grid-cols-2 gap-2 w-52' : 'space-y-2 w-40' }}">
                        @foreach($selectedFrame->slots as $index => $slot)
                            <div id="slot-box-{{ $index }}"
                                 onclick="previewSlotLive({{ $index }})"
                                 class="relative aspect-[4/3] rounded overflow-hidden flex items-center justify-center border border-dashed border-[#4E131D]/45 bg-[#FFFFFF] cursor-pointer">
                                <img id="slot-img-{{ $index }}" src="" alt="" class="hidden w-full h-full object-cover">
                                <video id="slot-vid-{{ $index }}" muted loop playsinline class="hidden absolute inset-0 w-full h-full object-cover z-10"></video>
                                <span id="slot-live-tag-{{ $index }}" class="hidden absolute top-1 left-1 px-1.5 py-0.5 rounded bg-[#4E131D] text-[#FFFFFF] font-mono text-[8px] font-extrabold z-20">
                                    LIVE
                                </span>
                                <span id="slot-label-{{ $index }}" class="font-mono text-[11px] font-semibold text-[#4E131D]">
                                    Slot {{ $slot->slot_number }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <div class="text-center text-[9px] font-serif italic font-bold tracking-[0.25em] mt-2.5"
                         style="color: {{ $selectedFrame->text_color }};">
                        SNAPBOX
                    </div>
                </div>
            @endif

            </div><!-- Tombol Reset & Aksi -->
            <div class="w-full mt-4 space-y-2.5"><div class="flex items-center gap-2"><button type="button" id="btn-reset-all" onclick="resetAllPhotos()" class="flex-1 py-2.5 px-3 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] text-xs font-medium text-[#141B34] hover:bg-[#FFFFFF] hover:border-[#4E131D]/40 hover:text-[#4E131D] transition cursor-pointer">Reset</button><button type="button" id="btn-download-live" onclick="downloadLiveClip()" class="hidden flex-1 py-2.5 px-3 rounded-full bg-[#F7F3EC] border border-[#E7E2DA] text-xs font-medium text-[#141B34] hover:bg-[#FFFFFF] hover:border-[#4E131D]/40 hover:text-[#4E131D] transition cursor-pointer">Unduh Klip Live</button></div><button type="button" id="btn-save" onclick="savePhotostrip()" disabled class="w-full py-3 rounded-full bg-[#4E131D] hover:bg-[#3A0D15] text-[#FFFFFF] text-xs font-medium tracking-wide shadow-[0_6px_16px_rgba(78,19,29,0.22)] disabled:bg-[#F7F3EC] disabled:text-[#36454F]/60 disabled:border disabled:border-[#E7E2DA] disabled:shadow-none disabled:cursor-not-allowed transition cursor-pointer">Lengkapi Foto (0/{{ $selectedFrame->slot_count }})</button></div>
        </div>

    </div>
</div>

<!-- Hidden Canvas untuk Penggabungan Gambar Resolusi Penuh -->
<canvas id="capture-canvas" class="hidden"></canvas>
<canvas id="final-canvas" width="{{ $selectedFrame->canvas_width }}" height="{{ $selectedFrame->canvas_height }}" class="hidden"></canvas>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection

@push('scripts')
<script>
    const frameConfig = @json($selectedFrame);
    const totalSlots = frameConfig.slot_count;

    let timerSeconds = 3;
    let facingMode = 'user';
    let currentStream = null;
    let capturedPhotos = [];
    let capturedLiveClips = [];
    let isCapturing = false;
    let isMirrored = true;
    let isLivePhotoEnabled = true;
    let currentMode = 'webcam';

    // Preset Filter Profesional (CSS + Canvas Filter)
    const FILTERS = [{id:'none',name:'None',css:'none',swatch:'from-[#F7F3EC] to-[#E7E2DA] text-[#141B34]',overlay:''},{id:'vintage',name:'Vintage',css:'sepia(0.38) contrast(1.06) brightness(1.02) saturate(0.88)',swatch:'from-[#EFE5D1] to-[#C8B28E] text-[#3E2F1C]',overlay:'bg-amber-500/5'},{id:'neon',name:'Cinema',css:'contrast(1.18) saturate(1.15) hue-rotate(-10deg)',swatch:'from-[#DCE3E8] to-[#6E8294] text-[#141B34]',overlay:''},{id:'rainbow',name:'Velvet',css:'saturate(1.2) contrast(1.08) brightness(1.03)',swatch:'from-[#EAD6DA] to-[#7D3B47] text-[#FFFFFF]',overlay:'bg-rose-900/5'},{id:'noir',name:'Noir',css:'grayscale(1) contrast(1.28) brightness(0.98)',swatch:'from-[#4A505C] to-[#141B34] text-[#F7F3EC]',overlay:''},{id:'warm',name:'Warm',css:'sepia(0.2) saturate(1.25) brightness(1.05)',swatch:'from-[#EED9C8] to-[#B67E65] text-[#FFFFFF]',overlay:'bg-orange-400/5'},{id:'glow',name:'Glow',css:'brightness(1.1) contrast(0.96) saturate(1.12)',swatch:'from-[#FAF6EE] to-[#DFD3BF] text-[#4E131D]',overlay:'bg-white/5'},{id:'sepia',name:'Sepia',css:'sepia(0.7) contrast(1.05)',swatch:'from-[#DDD0BE] to-[#6F5846] text-[#FFFFFF]',overlay:''}];
    let activeFilter = FILTERS[0];

    const video = document.getElementById('video');
    const filterOverlayFx = document.getElementById('filter-overlay-fx');
    const statusBadge = document.getElementById('camera-status');
    const targetSlotBadge = document.getElementById('target-slot-badge');
    const countdownOverlay = document.getElementById('countdown-overlay');
    const countdownNumber = document.getElementById('countdown-number');
    const countdownLabel = document.getElementById('countdown-label');
    const flashOverlay = document.getElementById('flash-overlay');
    const decisionBar = document.getElementById('snap-decision-bar');
    const decisionText = document.getElementById('snap-decision-text');
    const btnContinueSnap = document.getElementById('btn-continue-snap');
    const btnStartSession = document.getElementById('btn-start-session');

    // Render Filter Carousel & Dots
    function initFilterCarousel() {
        const carousel = document.getElementById('filter-carousel');
        const dots = document.getElementById('filter-dots');
        carousel.innerHTML = '';
        dots.innerHTML = '';

        FILTERS.forEach((flt, idx) => {
            const isSelected = flt.id === activeFilter.id;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.onclick = () => selectFilter(idx);
            btn.className = `flex flex-col items-center gap-1.5 px-2.5 py-2 rounded-2xl border transition shrink-0 cursor-pointer ${
                isSelected
                    ? 'bg-[#FFFFFF] border-[#4E131D] shadow-[0_4px_14px_rgba(78,19,29,0.12)]'
                    : 'bg-[#F7F3EC]/80 border-[#E7E2DA] hover:border-[#4E131D]/40'
            }`;
            btn.innerHTML = `
                <span class="w-9 h-9 rounded-full bg-gradient-to-br ${flt.swatch} flex items-center justify-center ring-1 ring-inset ring-black/10 ${isSelected ? 'ring-2 ring-[#4E131D] ring-offset-2 ring-offset-[#FFFFFF]' : ''}">
                    <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 4l2.5 5.5M18.9 8l-6 1.5M18.9 16l-3.5-4.5M12 20l-2.5-5.5M5.1 16l6-1.5M5.1 8l3.5 4.5"/></svg>
                </span>
                <span class="font-mono text-[9px] uppercase tracking-[0.14em] ${isSelected ? 'text-[#4E131D]' : 'text-[#36454F]'}">${flt.name}</span>
            `;
            carousel.appendChild(btn);

            const dot = document.createElement('span');
            dot.className = `h-1.5 rounded-full transition-all ${isSelected ? 'w-4 bg-[#4E131D]' : 'w-1.5 bg-[#E7E2DA]'}`;
            dots.appendChild(dot);
        });
    }

    function selectFilter(index) {
        activeFilter = FILTERS[index] || FILTERS[0];
        video.style.filter = activeFilter.css;

        if (activeFilter.overlay) {
            filterOverlayFx.className = `pointer-events-none absolute inset-0 transition-opacity duration-300 opacity-100 ${activeFilter.overlay}`;
        } else {
            filterOverlayFx.className = 'pointer-events-none absolute inset-0 transition-opacity duration-300 opacity-0';
        }
        initFilterCarousel();
    }

    function scrollFilters(dir) {
        const carousel = document.getElementById('filter-carousel');
        carousel.scrollBy({ left: dir * 180, behavior: 'smooth' });
    }

    // Inisialisasi & Switch Kamera
    async function initCamera() {
        try {
            if (currentStream) {
                currentStream.getTracks().forEach(t => t.stop());
            }
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: facingMode, width: { ideal: 1280 }, height: { ideal: 960 } },
                audio: false
            });
            currentStream = stream;
            video.srcObject = stream;
            statusBadge.textContent = facingMode === 'user' ? 'Front Cam aktif' : 'Back Cam aktif';
        } catch (err) {
            statusBadge.textContent = 'Kamera tidak tersedia - mode Upload';
            console.error(err);
        }
    }

    async function switchCamera() {
        facingMode = facingMode === 'user' ? 'environment' : 'user';
        document.getElementById('camera-facing-label').textContent = facingMode === 'user' ? 'Front' : 'Back';
        // Matikan mirror otomatis saat kamera belakang aktif
        if (facingMode === 'environment' && isMirrored) {
            toggleMirror();
        } else if (facingMode === 'user' && !isMirrored) {
            toggleMirror();
        }
        await initCamera();
    }

    function setDelay(sec) {
        timerSeconds = sec;
        document.getElementById('btn-delay-text').textContent = `${sec}s`;
        document.querySelectorAll('.delay-btn').forEach(btn => {
            const val = parseInt(btn.dataset.delay, 10);
            if (val === sec) {
                btn.className = 'delay-btn py-2 rounded-xl text-xs font-bold bg-[#4E131D] text-[#FFFFFF] shadow transition cursor-pointer';
            } else {
                btn.className = 'delay-btn py-2 rounded-xl text-xs font-bold text-[#36454F] hover:text-[#141B34] transition cursor-pointer';
            }
        });
    }

    function toggleMirror() {
        isMirrored = !isMirrored;
        const btn = document.getElementById('toggle-mirror');
        const knob = document.getElementById('knob-mirror');
        btn.setAttribute('aria-checked', isMirrored);

        if (isMirrored) {
            video.classList.add('-scale-x-100');
            btn.classList.replace('bg-[#F7F3EC]', 'bg-[#4E131D]');
            knob.classList.replace('translate-x-1', 'translate-x-6');
            knob.classList.replace('bg-[#4E131D]', 'bg-[#FFFFFF]');
        } else {
            video.classList.remove('-scale-x-100');
            btn.classList.replace('bg-[#4E131D]', 'bg-[#F7F3EC]');
            knob.classList.replace('translate-x-6', 'translate-x-1');
            knob.classList.replace('bg-[#FFFFFF]', 'bg-[#4E131D]');
        }
    }

    function toggleLivePhoto() {
        isLivePhotoEnabled = !isLivePhotoEnabled;
        const btn = document.getElementById('toggle-live');
        const knob = document.getElementById('knob-live');
        const badge = document.getElementById('live-pill-badge');
        btn.setAttribute('aria-checked', isLivePhotoEnabled);

        if (isLivePhotoEnabled) {
            btn.classList.replace('bg-[#F7F3EC]', 'bg-[#4E131D]');
            knob.classList.replace('translate-x-1', 'translate-x-6');
            knob.classList.replace('bg-[#4E131D]', 'bg-[#FFFFFF]');
            badge.classList.remove('hidden');
        } else {
            btn.classList.replace('bg-[#4E131D]', 'bg-[#F7F3EC]');
            knob.classList.replace('translate-x-6', 'translate-x-1');
            knob.classList.replace('bg-[#FFFFFF]', 'bg-[#4E131D]');
            badge.classList.add('hidden');
        }
    }

    function setMode(mode) {
        currentMode = mode;
        const isCam = mode === 'webcam';
        document.getElementById('webcam-container').classList.toggle('hidden', !isCam);
        document.getElementById('upload-container').classList.toggle('hidden', isCam);

        document.getElementById('btn-mode-webcam').className = isCam
            ? 'px-5 py-1.5 rounded-full text-xs font-bold bg-[#4E131D] text-[#FFFFFF] shadow transition cursor-pointer'
            : 'px-5 py-1.5 rounded-full text-xs font-semibold text-[#36454F] hover:text-[#141B34] transition cursor-pointer';

        document.getElementById('btn-mode-upload').className = !isCam
            ? 'px-5 py-1.5 rounded-full text-xs font-bold bg-[#4E131D] text-[#FFFFFF] shadow transition cursor-pointer'
            : 'px-5 py-1.5 rounded-full text-xs font-semibold text-[#36454F] hover:text-[#141B34] transition cursor-pointer';
    }

    // Rekam Klip Gerak Live Photo selama countdown + momen snap
    function startLiveClipRecorder() {
        if (!isLivePhotoEnabled || !currentStream || typeof MediaRecorder === 'undefined') return null;
        try {
            const chunks = [];
            const recorder = new MediaRecorder(currentStream, { mimeType: 'video/webm' });
            recorder.ondataavailable = e => { if (e.data && e.data.size > 0) chunks.push(e.data); };
            recorder.start();
            return {
                stop: () => new Promise(resolve => {
                    recorder.onstop = () => {
                        const blob = new Blob(chunks, { type: 'video/webm' });
                        resolve(URL.createObjectURL(blob));
                    };
                    if (recorder.state !== 'inactive') recorder.stop();
                    else resolve(null);
                })
            };
        } catch (e) {
            return null;
        }
    }

    function runCountdown(seconds, nextNumber) {
        return new Promise(resolve => {
            decisionBar.classList.add('hidden');
            countdownOverlay.classList.remove('hidden');
            let left = seconds;
            countdownNumber.textContent = left;
            countdownLabel.textContent = `Bersiap Foto #${nextNumber}...`;

            const interval = setInterval(() => {
                left--;
                if (left > 0) {
                    countdownNumber.textContent = left;
                } else {
                    clearInterval(interval);
                    countdownOverlay.classList.add('hidden');
                    resolve();
                }
            }, 1000);
        });
    }

    function snapFromVideo(liveClipUrl = null) {
        const capCanvas = document.getElementById('capture-canvas');
        const rawW = video.videoWidth || 800;
        const rawH = video.videoHeight || 600;
        const scale = Math.min(1, 720 / Math.max(rawW, rawH));
        capCanvas.width = Math.round(rawW * scale);
        capCanvas.height = Math.round(rawH * scale);
        const ctx = capCanvas.getContext('2d');

        ctx.save();
        ctx.filter = activeFilter.css || 'none';
        if (isMirrored) {
            ctx.translate(capCanvas.width, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(video, 0, 0, capCanvas.width, capCanvas.height);
        ctx.restore();

        flashOverlay.classList.remove('hidden');
        setTimeout(() => flashOverlay.classList.add('hidden'), 180);

        addPhotoToSlot(capCanvas.toDataURL('image/jpeg', 0.82), liveClipUrl);
    }

    async function triggerNextCapture() {
        if (isCapturing || capturedPhotos.length >= totalSlots) return;
        isCapturing = true;
        document.getElementById('shutter-bar').classList.add('hidden');

        const nextSlotNum = frameConfig.slots[capturedPhotos.length]?.slot_number ?? (capturedPhotos.length + 1);
        const recorder = startLiveClipRecorder();

        await runCountdown(timerSeconds, nextSlotNum);

        // Beri jeda 350ms setelah hitungan 0 agar gerakan ekspresi akhir ikut terekam di Live Photo
        let liveUrl = null;
        if (recorder) {
            await new Promise(r => setTimeout(r, 350));
            liveUrl = await recorder.stop();
        }

        snapFromVideo(liveUrl);

        isCapturing = false;
        showSnapDecisionBar();
    }

    function showSnapDecisionBar() {
        const latestIndex = capturedPhotos.length - 1;
        if (latestIndex < 0) return;

        const latestSlotNum = frameConfig.slots[latestIndex]?.slot_number ?? (latestIndex + 1);
        const isAllDone = capturedPhotos.length >= totalSlots;

        decisionText.textContent = isAllDone
            ? `Foto #${latestSlotNum} selesai (Lengkap!)`
            : `Foto #${latestSlotNum} dari ${totalSlots} selesai`;

        if (isAllDone) {
            btnContinueSnap.textContent = 'Selesai';
            btnContinueSnap.onclick = () => {
                decisionBar.classList.add('hidden');
                document.getElementById('shutter-bar').classList.remove('hidden');
            };
        } else {
            btnContinueSnap.textContent = 'Lanjutkan';
            btnContinueSnap.onclick = () => continueNextSnap();
        }

        decisionBar.classList.remove('hidden');
    }

    async function retakeLastSnap() {
        if (isCapturing || capturedPhotos.length === 0) return;
        const removeIdx = capturedPhotos.length - 1;
        capturedPhotos.pop();
        capturedLiveClips.pop();
        renderSlot(removeIdx);
        updateUIState();
        await triggerNextCapture();
    }

    async function continueNextSnap() {
        if (isCapturing || capturedPhotos.length >= totalSlots) return;
        await triggerNextCapture();
    }

    function resetAllPhotos() {
        if (isCapturing) return;
        capturedPhotos = [];
        capturedLiveClips = [];
        for (let i = 0; i < totalSlots; i++) renderSlot(i);
        decisionBar.classList.add('hidden');
        document.getElementById('shutter-bar').classList.remove('hidden');
        updateUIState();
    }

    document.getElementById('file-input').addEventListener('change', function (e) {
        const files = Array.from(e.target.files);
        files.forEach(file => {
            if (capturedPhotos.length >= totalSlots) return;
            const reader = new FileReader();
            reader.onload = ev => {
                const img = new Image();
                img.onload = () => {
                    const capCanvas = document.getElementById('capture-canvas');
                    capCanvas.width = img.width;
                    capCanvas.height = img.height;
                    const ctx = capCanvas.getContext('2d');
                    ctx.filter = activeFilter.css || 'none';
                    ctx.drawImage(img, 0, 0);
                    addPhotoToSlot(capCanvas.toDataURL('image/jpeg', 0.85), null);
                };
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
        e.target.value = '';
    });

    function addPhotoToSlot(dataUrl, liveClipUrl = null) {
        if (capturedPhotos.length >= totalSlots) return;
        const idx = capturedPhotos.length;
        capturedPhotos.push(dataUrl);
        capturedLiveClips.push(liveClipUrl);
        renderSlot(idx);
        updateUIState();
    }

    function renderSlot(idx) {
        const imgEl = document.getElementById(`slot-img-${idx}`);
        const vidEl = document.getElementById(`slot-vid-${idx}`);
        const liveTag = document.getElementById(`slot-live-tag-${idx}`);
        const labelEl = document.getElementById(`slot-label-${idx}`);
        const boxEl = document.getElementById(`slot-box-${idx}`);
        const photo = capturedPhotos[idx];
        const liveUrl = capturedLiveClips[idx];

        if (!imgEl || !labelEl || !boxEl) return;

        if (photo) {
            imgEl.src = photo;
            imgEl.classList.remove('hidden');
            labelEl.classList.add('hidden');
            boxEl.classList.remove('border-dashed', 'ring-2', 'ring-[#4E131D]');
            boxEl.classList.add('border-transparent');

            if (liveUrl && vidEl && liveTag) {
                vidEl.src = liveUrl;
                vidEl.style.filter = activeFilter.css || 'none';
                if (isMirrored) vidEl.classList.add('-scale-x-100');
                vidEl.classList.remove('hidden');
                vidEl.play().catch(() => {});
                liveTag.classList.remove('hidden');
            }
        } else {
            imgEl.src = '';
            imgEl.classList.add('hidden');
            if (vidEl) { vidEl.pause(); vidEl.src = ''; vidEl.classList.add('hidden'); }
            if (liveTag) liveTag.classList.add('hidden');
            labelEl.classList.remove('hidden');
            boxEl.classList.add('border-dashed');
            boxEl.classList.remove('border-transparent');
        }
    }

    function previewSlotLive(idx) {
        const vidEl = document.getElementById(`slot-vid-${idx}`);
        if (vidEl && vidEl.src) {
            vidEl.currentTime = 0;
            vidEl.play().catch(() => {});
        }
    }

    function downloadLiveClip() {
        const latestClip = [...capturedLiveClips].reverse().find(Boolean);
        if (!latestClip) return;
        const a = document.createElement('a');
        a.href = latestClip;
        a.download = `snapbox-live-${Date.now()}.webm`;
        document.body.appendChild(a);a.click();a.remove();
    }

    function updateUIState() {
        const filledCount = capturedPhotos.length;
        document.getElementById('slot-counter').textContent = `${filledCount}/${totalSlots}`;
        const saveBtn = document.getElementById('btn-save');
        saveBtn.disabled = filledCount < totalSlots;
        saveBtn.textContent = filledCount < totalSlots
            ? `Lengkapi Foto (${filledCount}/${totalSlots})`
            : 'Simpan ke Galeri';

        const hasLive = capturedLiveClips.some(Boolean);
        document.getElementById('btn-download-live').classList.toggle('hidden', !hasLive);

        for (let i = 0; i < totalSlots; i++) {
            const boxEl = document.getElementById(`slot-box-${i}`);
            if (!boxEl) continue;
            if (i === filledCount) boxEl.classList.add('ring-2', 'ring-[#4E131D]');
            else boxEl.classList.remove('ring-2', 'ring-[#4E131D]');
        }

        if (targetSlotBadge) {
            targetSlotBadge.textContent = filledCount < totalSlots
                ? `${filledCount} / ${totalSlots} Foto`
                : 'Lengkap!';
        }
    }

    function drawImageCover(ctx, img, x, y, w, h) {
        const imgRatio = img.width / img.height;
        const slotRatio = w / h;
        let sx = 0, sy = 0, sw = img.width, sh = img.height;

        if (imgRatio > slotRatio) {
            sw = img.height * slotRatio;
            sx = (img.width - sw) / 2;
        } else {
            sh = img.width / slotRatio;
            sy = (img.height - sh) / 2;
        }
        ctx.drawImage(img, sx, sy, sw, sh, x, y, w, h);
    }

    function loadImage(src) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = src;
        });
    }

    async function savePhotostrip() {
        if (capturedPhotos.length < totalSlots) return;
        const saveBtn = document.getElementById('btn-save');
        saveBtn.disabled = true;
        saveBtn.textContent = 'Menyimpan...';

        try {
            const canvas = document.getElementById('final-canvas');
            const ctx = canvas.getContext('2d');

            ctx.fillStyle = frameConfig.bg_color;
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            for (let i = 0; i < frameConfig.slots.length; i++) {
                const slot = frameConfig.slots[i];
                const photoImg = await loadImage(capturedPhotos[i]);
                drawImageCover(ctx, photoImg, slot.x, slot.y, slot.width, slot.height);
            }

            if (frameConfig.overlay_image) {
                const overlayImg = await loadImage(`/storage/${frameConfig.overlay_image}?v={{ time() }}`);
                ctx.drawImage(overlayImg, 0, 0, canvas.width, canvas.height);
            } else {
                ctx.fillStyle = frameConfig.text_color;
                ctx.font = 'bold 22px "Plus Jakarta Sans", sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText('S N A P B O X', canvas.width / 2, canvas.height - 28);
            }

            const finalDataUrl = canvas.toDataURL('image/jpeg', 0.88);

            const response = await fetch('{{ route("photobooth.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    frame_id: frameConfig.id,
                    image_data: finalDataUrl,
                    raw_photos: capturedPhotos
                })
            });

            const result = await response.json();
            if (response.ok && result.redirect_url) {
                window.location.href = result.redirect_url;
            } else {
                alert(result.message || 'Gagal menyimpan foto.');
                saveBtn.disabled = false;
                saveBtn.textContent = 'Simpan ke Galeri';
            }
        } catch (err) {
            console.error(err);
            alert('Terjadi kesalahan saat memproses foto.');
            saveBtn.disabled = false;
            saveBtn.textContent = 'Simpan ke Galeri';
        }
    }

    initFilterCarousel();
    initCamera();
    updateUIState();

    function syncStartSessionButton() {
        const startBtn = document.getElementById('btn-start-session');
        if (!startBtn) return;
        const shouldHide = isCapturing || (Array.isArray(capturedPhotos) && capturedPhotos.length > 0);
        startBtn.classList.toggle('hidden', shouldHide);
    }

    // Bungkus triggerNextCapture & resetAllPhotos agar tombol otomatis sinkron
    if (typeof triggerNextCapture === 'function') {
        const _origTrigger = triggerNextCapture;
        triggerNextCapture = function (...args) {
            const startBtn = document.getElementById('btn-start-session');
            if (startBtn) startBtn.classList.add('hidden');
            return _origTrigger.apply(this, args);
        };
    }

    if (typeof resetAllPhotos === 'function') {
        const _origReset = resetAllPhotos;
        resetAllPhotos = function (...args) {
            const res = _origReset.apply(this, args);
            setTimeout(syncStartSessionButton, 0);
            return res;
        };
    }

    // Sinkronkan juga setiap kali status slot berubah
    setInterval(syncStartSessionButton, 300);
    document.addEventListener('DOMContentLoaded', syncStartSessionButton);
</script>
@endpush