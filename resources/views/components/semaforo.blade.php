@props(['estado'])
@php
    [$etiqueta, $clases, $icono] = match ($estado) {
        'verde' => ['En meta', 'bg-emerald-50 text-emerald-900 ring-emerald-600/30', 'ok'],
        'amarillo' => ['Cerca de la meta', 'bg-amber-50 text-amber-950 ring-amber-600/40', 'alerta'],
        default => ['Abajo de la meta', 'bg-red-50 text-red-900 ring-red-600/30', 'error'],
    };
@endphp
<span {{ $attributes->class("inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset $clases") }}>
    <x-icono :nombre="$icono" class="size-3" />{{ $etiqueta }}
</span>
