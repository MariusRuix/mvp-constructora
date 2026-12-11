@props(['titulo', 'cifras' => [], 'grupos' => []])
{{-- Banda carbón con el título de la pantalla y sus cifras clave. Cada cifra: [etiqueta, valor, nota opcional].
     Con `grupos`, las cifras van en bloques rotulados: [titulo, nota, enlace => [texto, url], cifras]. --}}
@php $grupos = $grupos ?: ($cifras ? [['cifras' => $cifras]] : []); @endphp
<section aria-labelledby="titulo-pagina" class="superficie-oscura bg-castelli-carbon text-white">
    <div class="mx-auto max-w-7xl px-6 pt-6 pb-8">
        {{ $antes ?? '' }}
        <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
            <h1 id="titulo-pagina" class="text-3xl font-semibold tracking-tight text-balance sm:text-4xl">{{ $titulo }}</h1>
            {{ $slot }}
        </div>
        @if ($grupos)
            <div @class(['mt-6 grid gap-y-8 border-t border-white/15 pt-6', 'lg:grid-cols-2' => count($grupos) > 1])>
                @foreach ($grupos as $i => $grupo)
                    {{-- En escritorio, una línea vertical separa los bloques para que no se lean como una sola cuenta. --}}
                    <div @class(['lg:pr-12' => ! $loop->last, 'lg:border-l lg:border-white/15 lg:pl-12' => ! $loop->first])
                         @if (isset($grupo['titulo'])) role="group" aria-labelledby="grupo-{{ $i }}" @endif>
                        @isset($grupo['titulo'])
                            <div class="mb-4 flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                                <h2 id="grupo-{{ $i }}" class="text-sm font-semibold uppercase tracking-wider">{{ $grupo['titulo'] }}</h2>
                                @isset($grupo['enlace'])
                                    <a href="{{ $grupo['enlace'][1] }}" class="text-sm text-stone-300 underline underline-offset-4 hover:text-white">{{ $grupo['enlace'][0] }}</a>
                                @endisset
                                @isset($grupo['nota'])<p class="basis-full text-xs text-stone-300">{{ $grupo['nota'] }}</p>@endisset
                            </div>
                        @endisset
                        <dl @class([
                            'grid grid-cols-2 gap-x-6 gap-y-5',
                            'sm:grid-cols-3' => isset($grupo['titulo']),
                            'lg:grid-cols-3' => ! isset($grupo['titulo']) && count($grupo['cifras']) === 3,
                            'lg:grid-cols-4' => ! isset($grupo['titulo']) && count($grupo['cifras']) !== 3,
                        ])>
                            @foreach ($grupo['cifras'] as $cifra)
                                <div class="flex flex-col">
                                    <dt class="text-sm text-pretty text-stone-300">{{ $cifra[0] }}</dt>
                                    <dd @class([
                                        'order-first mb-1 font-display text-2xl font-semibold tabular-nums font-stretch-semi-condensed',
                                        'sm:text-3xl' => ! isset($grupo['titulo']),
                                    ])>{{ $cifra[1] }}</dd>
                                    @isset($cifra[2])<dd class="mt-0.5 text-xs text-stone-300">{{ $cifra[2] }}</dd>@endisset
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
