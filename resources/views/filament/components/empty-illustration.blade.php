@props(['variant' => 'ledger'])
{{-- Ilustrasi kosong bermerek: kertas buku besar + tiang saka. Warna mengikuti tema lewat CSS. --}}
<svg class="saka-empty" viewBox="0 0 200 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    {{-- lembar kertas --}}
    <rect class="saka-empty-sheet" x="34" y="14" width="132" height="108" rx="10" />
    {{-- garis buku besar --}}
    <g class="saka-empty-lines" stroke-width="1">
        <line x1="46" y1="38" x2="154" y2="38" />
        <line x1="46" y1="52" x2="154" y2="52" />
        <line x1="46" y1="66" x2="154" y2="66" />
        <line x1="46" y1="80" x2="154" y2="80" />
        <line x1="46" y1="94" x2="154" y2="94" />
        <line x1="46" y1="108" x2="154" y2="108" />
        <line class="saka-empty-margin" x1="62" y1="24" x2="62" y2="114" />
    </g>
    {{-- tiang saka --}}
    <g class="saka-empty-pillars">
        <rect x="84" y="50" width="9" height="58" rx="2" />
        <rect x="107" y="62" width="9" height="46" rx="2" />
        <rect x="78" y="44" width="44" height="6" rx="2" />
    </g>
    @switch($variant)
        @case('inbox')
            <g class="saka-empty-accent">
                <path d="M136 104h26l-5 16h-16z" />
                <circle cx="149" cy="96" r="4" />
            </g>
            @break
        @case('media')
            <g class="saka-empty-accent">
                <rect x="132" y="88" width="34" height="26" rx="4" />
                <path d="M136 110l8-9 6 6 4-4 8 7z" class="saka-empty-accent-inner" />
            </g>
            @break
        @case('search')
            <g class="saka-empty-accent">
                <circle cx="148" cy="98" r="11" stroke-width="4" class="saka-empty-accent-ring" />
                <line x1="156" y1="106" x2="166" y2="116" stroke-width="5" stroke-linecap="round" class="saka-empty-accent-ring" />
            </g>
            @break
        @default
            <g class="saka-empty-accent">
                <circle cx="154" cy="24" r="7" />
            </g>
    @endswitch
</svg>
