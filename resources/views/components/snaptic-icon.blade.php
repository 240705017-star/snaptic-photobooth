@props(['name' => 'aperture', 'class' => 'w-4 h-4'])

@switch($name)
    @case('aperture')
        {{-- Crisp Solid-Cut Precision Camera Lens Emblem --}}
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="currentColor">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.2 3.5a2 2 0 0 0-1.66.89L6.47 6H4.5A2.5 2.5 0 0 0 2 8.5v9A2.5 2.5 0 0 0 4.5 20h15a2.5 2.5 0 0 0 2.5-2.5v-9A2.5 2.5 0 0 0 19.5 6h-1.97l-1.07-1.61a2 2 0 0 0-1.66-.89H9.2ZM12 16.5a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Zm6-7.75a.85.85 0 1 1-1.7 0 .85.85 0 0 1 1.7 0Z"/>
            <circle cx="12" cy="12.75" r="1.65" fill="currentColor"/>
        </svg>
        @break

    @case('frames')
        {{-- Crisp Photo Strip Layout Emblem --}}
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="currentColor">
            <rect x="3" y="3" width="8" height="18" rx="2"/>
            <rect x="13" y="3" width="8" height="8" rx="2"/>
            <rect x="13" y="13" width="8" height="8" rx="2"/>
        </svg>
        @break

    @case('sparkle')
        {{-- Crisp 4-Point Studio Flash Sparkle --}}
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2c.4 4.8 1.6 6 6.4 6.4-4.8.4-6 1.6-6.4 6.4-.4-4.8-1.6-6-6.4-6.4C10.4 8 11.6 6.8 12 2Zm6.5 12.5c.25 2.5.9 3.15 3.4 3.4-2.5.25-3.15.9-3.4 3.4-.25-2.5-.9-3.15-3.4-3.4 2.5-.25 3.15-.9 3.4-3.4Z"/>
        </svg>
        @break

    @case('arrow-right')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14"/>
            <path d="m13 6 6 6-6 6"/>
        </svg>
        @break
@endswitch