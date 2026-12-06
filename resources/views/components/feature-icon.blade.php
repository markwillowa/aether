@props(['name'])

@switch($name)
    @case('terminal')
        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 17l6-5-6-5m8 10h8" />
        </svg>
        @break
    @case('palette')
        <svg class="h-5 w-5 text-violet-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 00-9 9c0 4.97 4.03 9 9 9a2.5 2.5 0 002.5-2.5c0-.62-.24-1.18-.63-1.6-.38-.4-.59-.93-.59-1.48A2.42 2.42 0 0115.7 13H18a3 3 0 003-3c0-3.87-4.03-7-9-7z" />
            <circle cx="8" cy="10" r="1" fill="currentColor" />
            <circle cx="11.5" cy="7.5" r="1" fill="currentColor" />
            <circle cx="15.5" cy="8.5" r="1" fill="currentColor" />
        </svg>
        @break
    @case('devices')
        <svg class="h-5 w-5 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <rect x="3" y="4" width="14" height="11" rx="2" />
            <path stroke-linecap="round" d="M7 19h6M10 15v4" />
            <rect x="16" y="10" width="5" height="9" rx="1" />
        </svg>
        @break
    @case('sliders')
        <svg class="h-5 w-5 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
            <circle cx="9" cy="7" r="2" fill="#0F1117" stroke="currentColor" />
            <circle cx="15" cy="12" r="2" fill="#0F1117" stroke="currentColor" />
            <circle cx="11" cy="17" r="2" fill="#0F1117" stroke="currentColor" />
        </svg>
        @break
    @case('layers')
        <svg class="h-5 w-5 text-violet-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l9 4.5-9 4.5-9-4.5L12 3z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9 4.5 9-4.5M3 16.5L12 21l9-4.5" />
        </svg>
        @break
    @default
        <svg class="h-5 w-5 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 12v3m9-9h-3M6 12H3m15.36-6.36l-2.12 2.12M7.76 16.24l-2.12 2.12m0-12.72l2.12 2.12m8.48 8.48l2.12 2.12" />
        </svg>
@endswitch
