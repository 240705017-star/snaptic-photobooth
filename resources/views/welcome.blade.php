@extends('layouts.snapbox')

@section('title', 'Snaptic — Maison de Photographie')

@section('content')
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