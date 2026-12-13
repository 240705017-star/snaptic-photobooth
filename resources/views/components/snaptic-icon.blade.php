@props(['name' => 'camera', 'class' => 'w-4 h-4'])

@switch($name)
    @case('camera')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="5" width="18" height="14" rx="3"/>
            <circle cx="12" cy="12" r="3.2"/>
            <circle cx="17.5" cy="8.5" r="0.7" fill="currentColor" stroke="none"/>
        </svg>
        @break

    @case('frames')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="3" width="6.5" height="18" rx="1.5"/>
            <rect x="13.5" y="3" width="6.5" height="8" rx="1.5"/>
            <rect x="13.5" y="13" width="6.5" height="8" rx="1.5"/>
        </svg>
        @break

    @case('arrow-right')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14"/>
            <path d="m13 6 6 6-6 6"/>
        </svg>
        @break
@endswitch