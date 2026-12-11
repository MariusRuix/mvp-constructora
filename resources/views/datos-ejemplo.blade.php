@php
    // Versión para usuarios de datos-ejemplo/Origen de los datos de ejemplo.md. Si uno cambia, actualizar el otro.
    $etiquetas = [
        'flujorama' => ['Plantilla Flujorama', 'bg-sky-50 text-sky-900 ring-sky-700/30'],
        'edocta' => ['Plantilla Estado de cuenta', 'bg-sky-50 text-sky-900 ring-sky-700/30'],
        'agregado' => ['Agregado para la demo', 'bg-amber-50 text-amber-950 ring-amber-700/40'],
        'calculado' => ['Calculado por la app', 'bg-stone-100 text-stone-800 ring-stone-500/40'],
        'ley' => ['Tasa de ley', 'bg-stone-100 text-stone-800 ring-stone-500/40'],
    ];

    // [campo, etiquetas, nota]
    $secciones = [
        'empresas' => ['Empresas', 'Resumen por empresa y membrete del estado de cuenta.', [
            ['Nombre de cada empresa', ['agregado'], 'Distribuidora Castelli y Notabilia, mencionadas en la reunión del 1/12. Forma Industrial y Macforza entran cuando haya obras de ejemplo.'],
            ['Razón social, RFC y domicilio de Distribuidora Castelli', ['edocta'], 'Del encabezado de la plantilla. Notabilia va sin estos datos porque no los tenemos.'],
            ['Empresa de cada obra y cliente', ['agregado'], 'Asignación de ejemplo: OB-01 a Distribuidora Castelli; OB-02 y OB-03 a Notabilia.'],
            ['Facturado, cobrado y por cobrar de cada empresa', ['calculado'], 'Sin IVA. Cada movimiento cuenta para la empresa de su obra.'],
        ]],
        'obras' => ['Obras', 'Resumen de cada obra y total del grupo.', [
            ['Clave, nombre de la obra y cliente', ['agregado'], null],
            ['Inicio, fin estimado y avance físico', ['agregado'], null],
            ['Contrato del cliente', ['flujorama'], 'En la plantilla se llama «Total contrato».'],
            ['ODCs del cliente autorizadas', ['flujorama', 'calculado'], 'En la plantilla se llama «ODCS».'],
            ['Contrato total', ['calculado'], 'Contrato del cliente más sus ODCs autorizadas.'],
            ['Presupuesto, contratado, pagado y saldo por pagar', ['flujorama', 'calculado'], 'Suma de las partidas del Flujorama.'],
            ['Costo proyectado', ['agregado', 'calculado'], 'En cada partida, el mayor entre presupuesto y contratado.'],
            ['Indirecto', ['flujorama', 'calculado'], 'En la plantilla se llama «3% indirecto».'],
            ['Costo total proyectado', ['flujorama', 'calculado'], 'En la plantilla se llama «Total gasto».'],
            ['Utilidad proyectada y su porcentaje', ['flujorama', 'calculado'], 'En la plantilla se llama «Utilidad».'],
            ['Diferencia contra la meta y semáforo', ['agregado', 'calculado'], null],
            ['ODCs pendientes', ['agregado', 'calculado'], null],
            ['Facturado, cobrado y por cobrar del grupo', ['calculado'], 'Sin IVA, a la fecha de corte. No se resta del resultado de las obras.'],
        ]],
        'flujorama' => ['Flujorama de cada obra', 'Partidas por proveedor, gráfica y totales.', [
            ['Proveedor o razón social', ['flujorama'], 'Nombres reales tomados de la plantilla.'],
            ['Concepto', ['flujorama'], null],
            ['Tipo y categoría', ['agregado'], 'Sirven para agrupar las partidas y armar la gráfica.'],
            ['Presupuesto, contratado y pagado', ['flujorama'], null],
            ['Saldo por pagar', ['flujorama', 'calculado'], null],
            ['Variación contra presupuesto y porcentaje pagado', ['agregado', 'calculado'], null],
            ['Costo proyectado', ['agregado', 'calculado'], 'El mayor entre presupuesto y contratado.'],
            ['Estatus de la partida', ['agregado', 'calculado'], 'Sobre presupuesto, en curso, liquidado o sin contratar.'],
        ]],
        'odcs' => ['Órdenes de cambio', 'Detalle de cada ODC dentro del Flujorama.', [
            ['Folio, fecha, solicitante, concepto, origen, monto y estatus', ['agregado'], 'La plantilla solo trae el total «ODCS»; el detalle se agregó para la demo.'],
        ]],
        'clientes' => ['Clientes y estado de cuenta', 'Saldos por cliente y movimientos de cada cuenta.', [
            ['Cliente, RFC y obra', ['edocta'], 'La plantilla trae estos campos vacíos; los nombres y RFC son ficticios.'],
            ['Facturado, cobrado y saldo insoluto', ['edocta', 'calculado'], null],
            ['Porcentaje cobrado y factura pendiente más antigua', ['agregado', 'calculado'], null],
            ['Fecha, tipo, folio y descripción de cada movimiento', ['edocta'], null],
            ['Importe, IVA y total', ['edocta', 'calculado'], 'El IVA y el total se calculan a partir del importe.'],
            ['Fecha de pago y pago', ['edocta'], null],
            ['Pendiente', ['edocta', 'calculado'], null],
            ['Días desde la factura', ['agregado', 'calculado'], 'Solo cuando la factura tiene saldo.'],
        ]],
        'parametros' => ['Parámetros', 'Valores fijos que usan los cálculos.', [
            ['IVA (16%)', ['ley'], 'Tasa general del IVA.'],
            ['Indirecto (3%)', ['flujorama'], null],
            ['Utilidad meta (7.01%)', ['flujorama'], null],
            ['Fecha de corte', ['agregado'], 'Fecha a la que se calculan saldos y días.'],
        ]],
    ];

    $sinUsar = [
        ['Presupuesto base tope', 'flujorama'],
        ['Presupuesto subcontrato + IVA', 'flujorama'],
        ['Presupuesto mes a mes con IVA', 'flujorama'],
        ['PP Contratistas', 'flujorama'],
        ['Balance forward (saldo inicial)', 'edocta'],
    ];
@endphp
<x-layouts.app titulo="Origen de los datos">
    <x-slot:banda>
        <x-banda-resumen titulo="Origen de los datos de ejemplo">
            <p class="w-full text-sm text-stone-300">Qué viene de sus plantillas, qué se agregó para la demo y qué calcula la app.</p>
        </x-banda-resumen>
    </x-slot:banda>

    <p class="flex max-w-3xl items-start gap-2 rounded-lg border border-amber-600/40 bg-amber-50 p-4 text-amber-950">
        <x-icono nombre="alerta" class="mt-1 size-4" />
        <span><strong>Todos los montos y fechas son inventados</strong>, incluso en los campos que vienen de sus plantillas. Sirven para mostrar cómo funciona la app, no describen obras reales.</span>
    </p>

    <section aria-labelledby="titulo-etiquetas" class="mt-8">
        <h2 id="titulo-etiquetas" class="text-lg font-semibold">Cómo leer esta página</h2>
        <dl class="mt-3 grid max-w-3xl gap-3 text-sm sm:grid-cols-3">
            @foreach ([['flujorama', 'El campo existe en su plantilla del Flujorama de obra o del Estado de cuenta.'], ['agregado', 'No viene en sus plantillas; lo definimos para que la demo esté completa.'], ['calculado', 'La app lo obtiene a partir de otros campos; no se captura.']] as [$clave, $texto])
                <div class="rounded-lg border border-stone-200 bg-white p-4">
                    <dt><span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $etiquetas[$clave][1] }}">{{ $clave === 'flujorama' ? 'De su plantilla' : $etiquetas[$clave][0] }}</span></dt>
                    <dd class="mt-2 text-stone-700">{{ $texto }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <nav aria-label="Secciones" class="mt-8">
        <ul class="flex flex-wrap gap-2 text-sm">
            @foreach ($secciones + ['sin-usar' => ['Campos sin usar']] as $id => $s)
                <li><a href="#{{ $id }}" class="inline-block rounded-full border border-stone-300 bg-white px-3 py-1.5 text-stone-700 hover:border-castelli-carbon">{{ $s[0] }}</a></li>
            @endforeach
        </ul>
    </nav>

    @foreach ($secciones as $id => [$titulo, $descripcion, $campos])
        <section id="{{ $id }}" aria-labelledby="titulo-{{ $id }}" class="mt-10 scroll-mt-4">
            <h2 id="titulo-{{ $id }}" class="text-lg font-semibold">{{ $titulo }}</h2>
            <p class="text-sm text-stone-600">{{ $descripcion }}</p>
            <dl class="mt-4 divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white">
                @foreach ($campos as [$campo, $origen, $nota])
                    <div class="grid gap-x-6 gap-y-1.5 px-4 py-3 sm:grid-cols-[minmax(0,18rem)_minmax(0,1fr)]">
                        <dt class="font-medium">{{ $campo }}</dt>
                        <dd>
                            <span class="flex flex-wrap gap-1.5">
                                @foreach ($origen as $clave)
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $etiquetas[$clave][1] }}">{{ $etiquetas[$clave][0] }}</span>
                                @endforeach
                            </span>
                            @if ($nota)<span class="mt-1 block text-sm text-stone-600">{{ $nota }}</span>@endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>
    @endforeach

    <section id="sin-usar" aria-labelledby="titulo-sin-usar" class="mt-10 scroll-mt-4">
        <h2 id="titulo-sin-usar" class="text-lg font-semibold">Campos de sus plantillas que no usamos</h2>
        <p class="max-w-3xl text-sm text-stone-600">No tenemos claro qué significan o la demo no los necesita. Si nos explican para qué sirven, los podemos incluir.</p>
        <ul class="mt-4 max-w-3xl divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white">
            @foreach ($sinUsar as [$campo, $clave])
                <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <span class="font-medium">{{ $campo }}</span>
                    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $etiquetas[$clave][1] }}">{{ $etiquetas[$clave][0] }}</span>
                </li>
            @endforeach
        </ul>
    </section>
</x-layouts.app>
