@props(['class' => 'w-10 h-10'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Logo SIM">
    <rect width="48" height="48" rx="14" fill="#17263F"/>
    <rect x="2" y="2" width="44" height="44" rx="12" stroke="#B99A62" stroke-opacity="0.45" stroke-width="1.5"/>
    <path d="M24 11L37 17.5L24 24L11 17.5L24 11Z" fill="#B99A62"/>
    <path d="M15 21.5V29.5C15 32.5 19 35.5 24 35.5C29 35.5 33 32.5 33 29.5V21.5L24 26L15 21.5Z" fill="#E9E1D2"/>
    <path d="M35 19V28" stroke="#B99A62" stroke-width="2" stroke-linecap="round"/>
    <circle cx="35" cy="29.5" r="1.5" fill="#B99A62"/>
</svg>
