@props(['variant' => 'ledger'])
{{-- Ilustrasi kosong bermerek: lembar manifes + kotak paket berlakban kuning. Warna mengikuti tema lewat CSS. --}}
<svg class="ar-empty" viewBox="0 0 200 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    {{-- lembar kertas --}}
    <rect class="ar-empty-sheet" x="34" y="14" width="132" height="108" rx="10" />
    {{-- baris manifes --}}
    <g class="ar-empty-lines" stroke-width="1">
        <line x1="46" y1="38" x2="154" y2="38" />
        <line x1="46" y1="52" x2="154" y2="52" />
        <line x1="46" y1="66" x2="154" y2="66" />
        <line x1="46" y1="80" x2="154" y2="80" />
        <line x1="46" y1="94" x2="154" y2="94" />
        <line x1="46" y1="108" x2="154" y2="108" />
        <line class="ar-empty-margin" x1="62" y1="24" x2="62" y2="114" />
    </g>
    {{-- kotak paket --}}
    <g class="ar-empty-pillars" stroke-width="3.5" stroke-linejoin="round">
        <path d="M76 64l24-12 24 12v34l-24 12-24-12z" />
        <path d="M76 64l24 12 24-12M100 76v34" />
    </g>
    <path class="ar-empty-tape" d="M86 59l24 12v8l-24-12z" />
    @switch($variant)
        @case('inbox')
            <g class="ar-empty-accent">
                <path d="M136 104h26l-5 16h-16z" />
                <circle cx="149" cy="96" r="4" />
            </g>
            @break
        @case('media')
            <g class="ar-empty-accent">
                <rect x="132" y="88" width="34" height="26" rx="4" />
                <path d="M136 110l8-9 6 6 4-4 8 7z" class="ar-empty-accent-inner" />
            </g>
            @break
        @case('search')
            <g class="ar-empty-accent">
                <circle cx="148" cy="98" r="11" stroke-width="4" class="ar-empty-accent-ring" />
                <line x1="156" y1="106" x2="166" y2="116" stroke-width="5" stroke-linecap="round" class="ar-empty-accent-ring" />
            </g>
            @break
        @default
            <g class="ar-empty-accent">
                <circle cx="154" cy="24" r="7" />
            </g>
    @endswitch
</svg>
