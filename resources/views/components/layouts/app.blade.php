<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($titulo) ? $titulo.' · ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#0a0a0a">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-castelli-gris text-stone-900 antialiased">
    <header class="superficie-oscura bg-castelli-negro text-white print:hidden">
        {{-- Franja con el degradado del cubo del logotipo. --}}
        <div class="h-1 bg-linear-to-r from-castelli-naranja to-castelli-rojo" aria-hidden="true"></div>
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-8 gap-y-1 px-6 py-1.5">
            <a href="{{ url('/') }}" class="shrink-0 py-1">
                <img src="{{ asset('img/logo-castelli-blanco.png') }}" alt="Grupo Castelli, ir al inicio" width="489" height="126" class="h-10 w-auto">
            </a>

            <nav aria-label="Principal">
                <ul class="flex gap-6 text-sm">
                    @foreach (['obras.index' => 'Obras', 'clientes.index' => 'Clientes', 'importar' => 'Importar datos'] + (config('castelli.mostrar_plan') ? ['plan' => 'Plan', 'alcance' => 'Alcance'] : []) as $ruta => $etiqueta)
                        @if (Route::has($ruta))
                            <li>
                                <a href="{{ route($ruta) }}"
                                   @if (request()->routeIs(Str::before($ruta, '.').'*')) aria-current="page" @endif
                                   class="inline-block py-3 text-stone-300 underline-offset-8 hover:text-white aria-[current=page]:font-medium aria-[current=page]:text-white aria-[current=page]:underline aria-[current=page]:decoration-castelli-naranja aria-[current=page]:decoration-2">
                                    {{ $etiqueta }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </nav>
        </div>
        {{-- /plan y /alcance pasan :aviso-datos="false": no muestran cifras de demo. --}}
        @if (config('castelli.datos_ejemplo') && ($avisoDatos ?? true))
            <p class="bg-amber-100 px-4 py-2 text-center text-sm text-amber-950">
                <strong>Datos de ejemplo.</strong> Las cifras son ilustrativas y no corresponden a obras reales.
                <a href="{{ route('datos-ejemplo') }}" class="font-medium whitespace-nowrap underline underline-offset-4">Ver de dónde salen</a>
            </p>
        @endif
    </header>

    <main>
        {{ $banda ?? '' }}
        <div class="mx-auto max-w-7xl px-6 py-8">
            {{ $slot }}
        </div>
    </main>
</body>
</html>
