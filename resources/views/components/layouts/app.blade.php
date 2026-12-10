<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($titulo) ? $titulo.' · ' : '' }}{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#3c3c3c">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-stone-50 text-stone-900 antialiased">
    <header class="border-b border-stone-200 bg-white">
        {{-- Franja con el degradado del cubo del logotipo. --}}
        <div class="h-1 bg-linear-to-r from-castelli-naranja to-castelli-rojo" aria-hidden="true"></div>
        @if (config('castelli.datos_ejemplo'))
            <p class="bg-amber-100 px-4 py-2 text-center text-sm text-amber-950">
                <strong>Datos de ejemplo.</strong> Las cifras son ilustrativas y no corresponden a obras reales.
            </p>
        @endif
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-8 gap-y-2 px-6 py-4">
            <a href="{{ url('/') }}" class="-my-1 shrink-0">
                <img src="{{ asset('img/logo-castelli.png') }}" alt="Grupo Castelli, ir al inicio" width="489" height="126" class="h-10 w-auto">
            </a>

            <nav aria-label="Principal">
                <ul class="flex gap-6 text-sm">
                    @foreach (['obras.index' => 'Obras', 'clientes.index' => 'Clientes', 'importar' => 'Importar datos'] as $ruta => $etiqueta)
                        @if (Route::has($ruta))
                            <li>
                                <a href="{{ route($ruta) }}"
                                   @if (request()->routeIs(Str::before($ruta, '.').'*')) aria-current="page" @endif
                                   class="py-1 text-stone-600 underline-offset-8 hover:text-stone-900 aria-[current=page]:font-medium aria-[current=page]:text-stone-900 aria-[current=page]:underline aria-[current=page]:decoration-castelli-rojo aria-[current=page]:decoration-2">
                                    {{ $etiqueta }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-8">
        {{ $slot }}
    </main>
</body>
</html>
