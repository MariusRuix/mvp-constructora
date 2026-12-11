<x-layouts.app titulo="Importar datos">
    <h1 class="text-3xl font-semibold tracking-tight">Importar datos</h1>
    <p class="mt-2 max-w-2xl text-stone-600">
        Sube un Excel con el formato de <span class="font-medium">Datos de ejemplo Flujorama.xlsx</span>.
        Se reemplazan todas las obras, partidas, órdenes de cambio, clientes y movimientos. Si el archivo tiene un error, no se cambia nada.
    </p>
    <a href="{{ route('importar.ejemplo') }}" download
       class="mt-4 inline-flex items-center gap-2 rounded-md border border-castelli-carbon bg-white px-4 py-2 text-sm font-medium text-castelli-carbon hover:bg-castelli-gris">
        <x-icono nombre="descargar" class="size-4" />Descargar el Excel de ejemplo
    </a>
    <a href="{{ route('datos-ejemplo') }}" class="mt-4 ml-4 inline-block text-sm font-medium text-stone-900 underline underline-offset-4">De dónde sale cada columna</a>

    @if (session('conteo'))
        <div role="status" class="mt-6 max-w-2xl rounded-lg border border-emerald-600/30 bg-emerald-50 p-4 text-emerald-950">
            <p class="flex items-center gap-2 font-semibold"><x-icono nombre="ok" class="size-4" />Datos importados. Las pantallas ya muestran la información nueva.</p>
            <ul class="mt-2 grid grid-cols-2 gap-x-6 text-sm tabular-nums sm:grid-cols-3">
                @foreach (session('conteo') as $hoja => $filas)
                    <li>{{ $hoja }}: {{ $filas }}</li>
                @endforeach
            </ul>
            <a href="{{ route('obras.index') }}" class="mt-3 inline-block text-sm font-medium underline underline-offset-4">Ver obras</a>
        </div>
    @endif

    <form action="{{ route('importar.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 max-w-2xl rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        <div class="flex flex-col gap-1">
            <label for="archivo" class="font-medium">Archivo de Excel (.xlsx) <span class="text-stone-600">(obligatorio)</span></label>
            <span id="archivo-ayuda" class="text-sm text-stone-600">Debe tener las hojas Clientes, Obras, Flujorama, Ordenes de cambio y Movimientos clientes. La hoja Empresas es opcional: sin ella, todo se asigna a Distribuidora Castelli. Máximo 10 MB.</span>
            <input type="file" id="archivo" name="archivo" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required
                   aria-describedby="archivo-ayuda @error('archivo') archivo-error @enderror"
                   @error('archivo') aria-invalid="true" autofocus @enderror
                   class="mt-2 block w-full rounded-md border border-stone-500 p-2 text-base file:mr-4 file:rounded file:border-0 file:bg-castelli-carbon file:px-4 file:py-2 file:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            @error('archivo')
                <p id="archivo-error" role="alert" class="mt-2 flex items-start gap-1.5 text-sm font-medium text-red-800"><x-icono nombre="error" class="mt-0.5" />{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="mt-6 rounded-md bg-castelli-rojo px-5 py-3 font-medium text-white hover:bg-castelli-rojo-oscuro focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            Importar y reemplazar datos
        </button>
    </form>
</x-layouts.app>
