@props(['titulo', 'cifras' => []])
{{-- Banda carbón con el título de la pantalla y sus cifras clave. Cada cifra: [etiqueta, valor, nota opcional]. --}}
<section aria-labelledby="titulo-pagina" class="superficie-oscura bg-castelli-carbon text-white">
    <div class="mx-auto max-w-7xl px-6 pt-6 pb-8">
        {{ $antes ?? '' }}
        <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
            <h1 id="titulo-pagina" class="text-3xl font-semibold tracking-tight text-balance sm:text-4xl">{{ $titulo }}</h1>
            {{ $slot }}
        </div>
        @if ($cifras)
            <dl @class([
                'mt-6 grid grid-cols-2 gap-x-6 gap-y-5 border-t border-white/15 pt-6',
                'lg:grid-cols-3' => count($cifras) === 3,
                'lg:grid-cols-4' => count($cifras) !== 3,
            ])>
                @foreach ($cifras as $cifra)
                    <div class="flex flex-col">
                        <dt class="text-sm text-stone-300">{{ $cifra[0] }}</dt>
                        <dd class="order-first mb-1 font-display text-2xl font-semibold tabular-nums font-stretch-semi-condensed sm:text-3xl">{{ $cifra[1] }}</dd>
                        @isset($cifra[2])<dd class="mt-0.5 text-xs text-stone-300">{{ $cifra[2] }}</dd>@endisset
                    </div>
                @endforeach
            </dl>
        @endif
    </div>
</section>
