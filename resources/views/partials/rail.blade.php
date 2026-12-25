{{-- resources/views/partials/rail.blade.php --}}
@php
    $shapes = [
        'M30 12 L10 28 L20 44 L30 38 L30 118 L70 118 L70 38 L80 44 L90 28 L70 12 Q50 28 30 12 Z',            // kaos
        'M32 12 L8 40 L8 108 L22 108 L26 56 L30 60 L30 118 L70 118 L70 60 L74 56 L78 108 L92 108 L92 40 L68 12 Q50 28 32 12 Z', // lengan panjang
        'M34 12 L30 40 L18 118 L82 118 L70 40 L66 12 Q50 26 34 12 Z',                                         // gaun
    ];
    $colors = ['#f3e8c8', '#374151', '#a5c4f0', '#84a05a', '#cbd5e1', '#d8b4fe', '#3f8f5a', '#e2725b', '#fbbf24'];
    $n = count($menu);
    $gap = $n > 1 ? 880 / ($n - 1) : 0;
@endphp
<div class="rail-wrap">
<svg viewBox="0 0 1000 215" class="rail-svg" role="navigation" aria-label="Menu halaman">
    <rect x="0" y="10" width="1000" height="8" rx="4" fill="#64748b"/>
    @foreach($menu as $i => [$href, $label])
        @php $x = 60 + $i * $gap; @endphp
        <a href="{{ $href }}">
            <g transform="translate({{ $x }},18)">
                <path d="M0 0 V14" stroke="#94a3b8" stroke-width="3" fill="none"/>
                <g transform="translate(-50,14)">
                    <path d="{{ $shapes[$i % 3] }}" fill="{{ $colors[$i % count($colors)] }}" stroke="rgba(0,0,0,.15)"/>
                </g>
                <g transform="translate(0,150) rotate(-7)">
                    <rect x="-56" y="-13" width="112" height="26" rx="6" fill="#fff" stroke="#e2e8f0"/>
                    <text text-anchor="middle" y="4" font-size="11.5" font-weight="700" fill="#111a3a">{{ $label }}</text>
                </g>
            </g>
        </a>
    @endforeach
</svg>
</div>