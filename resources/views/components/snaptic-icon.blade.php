@props(['name' => 'aperture', 'class' => 'w-4 h-4'])

@switch($name)
    @case('aperture')
        {{-- Crisp Precision Aperture Shutter Icon (Medium-Bold 2.2px Stroke) --}}
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9.5"/>
            <line x1="14.31" y1="8" x2="20.05" y2="17.94"/>
            <line x1="9.69" y1="8" x2="21.17" y2="8"/>
            <line x1="7.38" y1="12" x2="13.12" y2="2.06"/>
            <line x1="9.69" y1="16" x2="3.95" y2="6.06"/>
            <line x1="14.31" y1="16" x2="2.83" y2="16"/>
            <line x1="16.62" y1="12" x2="10.88" y2="21.94"/>
        </svg>
        @break

    @case('frames')
        {{-- Crisp Photo Strip Layout Icon --}}
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3.5" y="3" width="7" height="18" rx="1.75"/>
            <rect x="13.5" y="3" width="7" height="8" rx="1.75"/>
            <rect x="13.5" y="13" width="7" height="8" rx="1.75"/>
        </svg>
        @break

    @case('sparkle')
        {{-- Clean Geometric Cross-Star Accent --}}
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3v18M3 12h18M6.5 6.5l11 11M17.5 6.5l-11 11"/>
        </svg>
        @break

    @case('arrow-right')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14"/>
            <path d="m13 6 6 6-6 6"/>
        </svg>
        @break
@endswitch