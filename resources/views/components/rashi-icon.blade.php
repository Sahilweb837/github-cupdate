@props(['slug' => 'aries', 'class' => 'rashi-svg-icon'])

@switch($slug)
    @case('aries')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 21V9c0-3.5-2.5-6-5.5-6C4 3 2.5 5 3.5 7.5"/><path d="M12 9c0-3.5 2.5-6 5.5-6C20 3 21.5 5 20.5 7.5"/>
        </svg>
        @break
    @case('taurus')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="14" r="6"/><path d="M6 4c0 3.5 2.5 5 6 5s6-1.5 6-5"/>
        </svg>
        @break
    @case('gemini')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 4c4.5 2 9.5 2 14 0"/><path d="M5 20c4.5-2 9.5-2 14 0"/><path d="M9 5v14"/><path d="M15 5v14"/>
        </svg>
        @break
    @case('cancer')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="7" cy="9" r="3"/><path d="M9.5 7.5C13 5 18 6 20 9"/><circle cx="17" cy="15" r="3"/><path d="M14.5 16.5C11 19 6 18 4 15"/>
        </svg>
        @break
    @case('leo')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="7.5" cy="14.5" r="3.5"/><path d="M10.5 12.5C11.5 7 15 4 18 6c2 1.3 1.5 5-.5 8.5-1.2 2.1-1.5 4.5.5 5.5 1.5.7 3-.3 3-2"/>
        </svg>
        @break
    @case('virgo')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 5v12"/><path d="M5 9c0-2.5 4-2.5 4 0v8"/><path d="M9 9c0-2.5 4-2.5 4 0v8"/><path d="M13 10c2-2 5-1 5 2 0 4-3 7-7 9"/><path d="M15 15l4 4"/>
        </svg>
        @break
    @case('libra')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 19h18"/><path d="M3 15h5a4 4 0 0 1 8 0h5"/>
        </svg>
        @break
    @case('scorpio')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 5v11"/><path d="M4 9c0-2.5 4-2.5 4 0v7"/><path d="M8 9c0-2.5 4-2.5 4 0v8c0 2 1.5 3 3.5 3H19l-2.5-2.5M19 20l-2.5 2.5"/>
        </svg>
        @break
    @case('sagittarius')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 19L19 5"/><path d="M11 5h8v8"/><path d="M7 11l6 6"/>
        </svg>
        @break
    @case('capricorn')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 5l4 10 4-10"/><path d="M12 10c0-3 4-3 4 0v7c0 2.5-2.5 4-4.5 3"/><circle cx="17.5" cy="16.5" r="2.5"/>
        </svg>
        @break
    @case('aquarius')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 9l3-3 3 3 3-3 3 3 3-3 3 3"/><path d="M3 16l3-3 3 3 3-3 3 3 3-3 3 3"/>
        </svg>
        @break
    @case('pisces')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 4c3 4 3 12 0 16"/><path d="M18 4c-3 4-3 12 0 16"/><path d="M4 12h16"/>
        </svg>
        @break
    @default
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M4.93 4.93l2.12 2.12M16.95 16.95l2.12 2.12M2 12h3M19 12h3M4.93 19.07l2.12-2.12M16.95 7.05l2.12-2.12"/>
        </svg>
@endswitch
