@extends('layouts.snapbox')

@section('title', 'Snaptic — Maison de Photographie')

@section('content')
<!-- Lightweight Editorial Splash Curtain (GPU-accelerated, zero dependencies) -->
<style>
    #snaptic-splash {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        background:
            radial-gradient(circle at 22% 20%, rgba(254, 215, 184, 0.22) 0%, transparent 48%),
            radial-gradient(circle at 80% 82%, rgba(78, 19, 29, 0.55) 0%, transparent 55%),
            linear-gradient(135deg, #4E131D 0%, #83342F 52%, #E2A287 86%, #FED7B8 100%);
        transition: transform 0.72s cubic-bezier(0.76, 0, 0.24, 1), opacity 0.55s ease;
        will-change: transform, opacity;
        pointer-events: auto;
    }
    #snaptic-splash.is-leaving {
        transform: translateY(-100%);
        pointer-events: none;
    }
    .splash-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.9rem;
        animation: splashReveal 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .splash-emblem {
        width: 54px;
        height: 54px;
        border-radius: 9999px;
        background: rgba(25, 4, 10, 0.32);
        border: 1px solid rgba(200, 164, 93, 0.55);
        box-shadow: 0 14px 34px rgba(25, 2, 8, 0.28);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .splash-emblem svg {
        animation: splashSpin 1.2s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .splash-line {
        width: 112px;
        height: 1.5px;
        background: rgba(255, 253, 249, 0.18);
        border-radius: 9999px;
        overflow: hidden;
    }
    .splash-line::after {
        content: '';
        display: block;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, #C8A45D, #FED7B8);
        transform-origin: left center;
        animation: splashProgress 0.78s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }
    @keyframes splashReveal {
        from { opacity: 0; transform: translateY(12px) scale(0.96); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes splashSpin {
        from { transform: rotate(-45deg) scale(0.88); }
        to   { transform: rotate(0deg) scale(1); }
    }
    @keyframes splashProgress {
        from { transform: scaleX(0); }
        to   { transform: scaleX(1); }
    }
    @media (prefers-reduced-motion: reduce) {
        #snaptic-splash { display: none !important; }
    }
</style>

<div id="snaptic-splash" aria-hidden="true">
    <div class="splash-inner text-center px-6">
        <div class="splash-emblem">
            <svg class="w-6 h-6 text-[#C8A45D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="14.31" y1="8" x2="20.05" y2="17.94"/><line x1="9.69" y1="8" x2="21.17" y2="8"/><line x1="7.38" y1="12" x2="13.12" y2="2.06"/><line x1="9.69" y1="16" x2="3.95" y2="6.06"/><line x1="14.31" y1="16" x2="2.83" y2="16"/><line x1="16.62" y1="12" x2="10.88" y2="21.94"/>
            </svg>
        </div>
        <div class="flex items-baseline gap-2">
            <span class="font-serif italic text-3xl sm:text-4xl font-medium tracking-tight text-[#FFFDF9] drop-shadow-sm">Snaptic</span>
            <span class="font-mono text-[10px] uppercase tracking-[0.32em] text-[#FED7B8] font-semibold">Studio</span>
        </div>
        <div class="splash-line"></div>
    </div>
</div>

<script>
    (function () {
        const splash = document.getElementById('snaptic-splash');
        if (!splash) return;
        try {
            if (sessionStorage.getItem('snaptic_splash_shown') === '1') {
                splash.remove();
                return;
            }
            sessionStorage.setItem('snaptic_splash_shown', '1');
        } catch (e) {}

        requestAnimationFrame(() => {
            setTimeout(() => {
                splash.classList.add('is-leaving');
                setTimeout(() => splash.remove(), 760);
            }, 680);
        });
    })();
</script>

@php
    $samplePortraits = [
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=75',
        'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=500&q=75',
        'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=75',
    ];
@endphp

@include('partials.landing.hero')
@include('partials.landing.features')
@include('partials.landing.showcase')
@include('partials.landing.catalog')
@include('partials.landing.faq')
@endsection

@push('scripts')
<script>
    function triggerMiniSnap() {
        const flash = document.getElementById('demo-flash');
        const mascot = document.getElementById('snaptic-mascot');
        const badge = document.getElementById('demo-pose-badge');
        if (flash) { flash.style.opacity = '0.9'; setTimeout(() => flash.style.opacity = '0', 140); }
        if (mascot) { mascot.classList.add('rotate-90'); setTimeout(() => mascot.classList.remove('rotate-90'), 350); }
        if (badge) {
            const next = (parseInt(badge.dataset.count || '1', 10) % 4) + 1;
            badge.dataset.count = next;
            badge.textContent = `Pose #${next}/4`;
        }
    }
    function setDemoPaper(bg, txt) {
        const strip = document.getElementById('demo-strip');
        const label = document.getElementById('demo-strip-label');
        if (strip) strip.style.backgroundColor = bg;
        if (label) label.style.color = txt;
    }
    function setDemoFilter(css) {
        document.querySelectorAll('.demo-photo').forEach(el => el.style.filter = css);
    }
</script>
@endpush