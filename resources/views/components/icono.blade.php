@props(['nombre'])
{{-- Íconos de línea propios: trazo 2, caja 16×16, heredan el color del texto. --}}
<svg {{ $attributes->merge(['class' => 'size-3.5 shrink-0']) }} viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($nombre)
        @case('ok') <path d="M3 8.5l3.2 3L13 4.5"/> @break
        @case('alerta') <path d="M8 3.5v5.5"/><path d="M8 12.5v.01"/> @break
        @case('error') <path d="M4 4l8 8M12 4l-8 8"/> @break
        @case('pendiente') <circle cx="8" cy="8" r="5"/><path d="M8 5.5V8l1.8 1.2"/> @break
        @case('descargar') <path d="M8 2.5v8M4.5 7L8 10.5 11.5 7M3 13.5h10"/> @break
        @case('atras') <path d="M13 8H3.5M7.5 4L3.5 8l4 4"/> @break
        @case('flecha') <path d="M3 8h9.5M8.5 4l4 4-4 4"/> @break
        @case('flecha-abajo') <path d="M8 3v9.5M4 8.5l4 4 4-4"/> @break
        @case('torre') <path d="M5 14V3h6v11M3 14h10M7 6h2M7 9h2"/> @break
        @case('pantalla') <rect x="2" y="3" width="12" height="8" rx="1"/><path d="M6 14h4M8 11v3"/> @break
        @case('mas') <path d="M8 3v10M3 8h10"/> @break
        @case('archivo') <path d="M4 2.5h5l3 3v8H4z"/><path d="M9 2.5v3h3"/> @break
    @endswitch
</svg>
