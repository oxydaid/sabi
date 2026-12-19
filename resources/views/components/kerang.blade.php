@props(['terisi' => false])

<svg viewBox="0 0 48 44" aria-hidden="true" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" {{ $attributes }}
     @if ($terisi) fill="#D3C4E3" stroke="#6B4F8A" @else fill="#F3E3C6" stroke="#C79A66" stroke-dasharray="4 4" @endif>
    <path d="M17 36C8 32 2 24 3 16c3-2 5-2 7-1 0-5 3-9 7-9 1-3 4-4 7-4s6 1 7 4c4 0 7 4 7 9 2-1 4-1 7 1 1 8-5 16-14 20l3 6H14z" />
    @if ($terisi)
        <path d="M20 34 11 17M23 34 18 9M25 34 30 9M28 34 37 17" fill="none" />
    @endif
</svg>
