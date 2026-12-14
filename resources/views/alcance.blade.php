@php
    abort_unless(config('castelli.mostrar_plan'), 404);

    // Contenido tomado de "Alcance por area - Grupo Castelli.md". El cliente ve semanas por etapa, no por proceso.
    $decisiones = [
        'conserva' => ['Se conserva', 'ok', 'Sigue en la herramienta que ya usan y funciona.', 'bg-white text-stone-800 ring-1 ring-inset ring-stone-400'],
        'integra' => ['Se integra', 'flecha', 'La plataforma lee sus datos; nadie captura dos veces.', 'bg-stone-200 text-stone-900'],
        'construye' => ['Se construye', 'mas', 'Módulo propio de Grupo Castelli, sin autorizaciones que frenen la obra.', 'bg-castelli-carbon text-white'],
    ];
    // [proceso, herramienta de hoy, decisión, etapa (null = sin cambios), nota]
    $areas = [
        'comercial' => ['Comercial', null, [
            ['Prospectos, citas y seguimiento', 'GoHighLevel', 'conserva', 'Etapa 3', 'La plataforma lee las ventas cerradas'],
            ['Cotización y presupuesto de venta', 'Neodata', 'conserva', 'Etapa 1A', 'Se importa su archivo de intercambio'],
            ['Cierre de venta y alta de la obra', 'AddControl o manual', 'construye', 'Etapa 3', null],
            ['Tareas y recordatorios de jefes de área', 'libretas', 'construye', 'Etapa 3', null],
        ]],
        'operativa' => ['Operativa (obra)', null, [
            ['Presupuesto de obra', 'Neodata y AddControl', 'construye', 'Etapa 2A', null],
            ['Órdenes de cambio', 'AddControl', 'construye', 'Etapa 2A', null],
            ['Contratos, destajos y estimaciones', 'AddControl', 'construye', 'Etapa 2A', null],
            ['Requisiciones y órdenes de compra', 'AddControl', 'construye', 'Etapa 2B', null],
            ['Almacén central (ferretería)', 'SICAR', 'conserva', 'Etapa 1B', 'La plataforma lee las salidas a obra'],
            ['Almacén de obra', 'AddControl', 'construye', 'Etapa 2B', 'Solo si SICAR no lo cubre'],
            ['Gastos por comprobar y caja chica', 'AddControl', 'construye', 'Etapa 2B', null],
            ['Sindicatos y acarreos', 'AddControl', 'construye', 'Etapa 2B', null],
            ['Nómina por obra', 'IMSS/SUA y Contalink', 'integra', 'Etapa 1B', null],
            ['Horas por colaborador y KPIs', 'no existe', 'construye', 'Etapa 2B', null],
            ['Maquinaria de Macforza', 'manual', 'construye', 'Etapa 3', null],
        ]],
        'soporte' => ['Soporte: cobranza y pagos', null, [
            ['Facturación a clientes y timbrado', 'Contalink', 'conserva', null, null],
            ['Cobranza y estado de cuenta', 'Contalink y Excel', 'integra', 'Etapa 1A', 'Ya se ve en esta demo, con datos de ejemplo'],
            ['Recepción de facturas de proveedores', 'Contalink', 'conserva', 'Etapa 2A', 'Cada factura se liga a su compra o contrato'],
            ['Solicitudes de pago', 'AddControl', 'construye', 'Etapa 2A', 'El pago en banco sigue en Contalink'],
            ['Conciliación bancaria', 'Contalink', 'conserva', null, null],
            ['Conciliación de obra contra Contalink', 'no existe', 'integra', 'Etapa 1B', 'Alertas de pagos sin partida'],
            ['Presupuesto de oficina', 'AddControl', 'construye', 'Etapa 2B', null],
            ['Nómina: recibos y timbrado', 'Contalink', 'conserva', null, null],
        ]],
        'parques' => ['Parques Industriales', 'Otra línea de negocio: cruza las tres áreas y se cotiza aparte.', [
            ['Unidades, apartado y cierre de venta o renta', 'AddControl o manual', 'construye', 'Se cotiza aparte', null],
            ['Portal de cliente, depósitos y cuotas', 'manual', 'construye', 'Se cotiza aparte', 'La factura sigue en Contalink'],
            ['Garantías y adecuaciones', 'manual', 'construye', 'Se cotiza aparte', null],
        ]],
    ];
    $todos = collect($areas)->flatMap(fn ($area) => $area[2]);
    $porDecision = $todos->countBy(fn ($p) => $p[2]);
    $verbos = ['conserva' => ['se conserva', 'se conservan'], 'integra' => ['se integra', 'se integran'], 'construye' => ['se construye', 'se construyen']];
    $resumen = fn ($procesos) => collect($verbos)
        ->map(fn ($v, $clave) => ($n = collect($procesos)->where(2, $clave)->count()).' '.$v[$n === 1 ? 0 : 1])
        ->join(' · ');

    // [etapa, qué resuelve, áreas, semanas de calendario, alcance]
    $etapas = [
        ['Etapa 0 · Diagnóstico en sitio', 'NDA, muestras reales y reglas del Flujorama.', 'Todas', '1–2', 'previa'],
        ['Etapas 1A + 1B · Reportes reales', 'Cobrado, gastado y utilidad reales por empresa y obra.', 'Soporte y Operativa (lectura)', '8', 'incluida'],
        ['Etapa 2A · Control de obra', 'Presupuesto, órdenes de cambio, contratos y estimaciones, facturas y solicitudes de pago.', 'Operativa y Soporte', '6–9', 'opcional'],
        ['Etapa 2B · Compras y campo', 'Requisiciones y compras, almacén de obra, gastos por comprobar, sindicatos, presupuesto de oficina, horas y KPIs.', 'Operativa y Soporte', '6–11', 'opcional'],
        ['Etapa 3 · Comercial y expansión', 'GoHighLevel, alta de obra desde la venta, maquinaria de Macforza y tareas de jefes de área.', 'Comercial y Operativa', '3–6', 'opcional'],
        ['Parques Industriales', 'Unidades, portal de cliente y cuotas, garantías y adecuaciones.', 'Las tres', '5–7', 'aparte'],
    ];
    $insignias = [
        'incluida' => ['Incluida en el plan de 2 meses', 'bg-castelli-rojo text-white'],
        'previa' => ['Previa', 'bg-white text-stone-800 ring-1 ring-inset ring-stone-400'],
        'opcional' => ['Opcional / siguiente fase', 'bg-white text-stone-800 ring-1 ring-inset ring-stone-400'],
        'aparte' => ['Se cotiza aparte', 'bg-white text-stone-800 ring-1 ring-inset ring-stone-400'],
    ];
    $escenarios = [
        ['A · Sale AddControl', '29–43 semanas', 'Se construyen las Etapas 2A y 2B completas. Sin licencia ni escritorio remoto de AddControl.'],
        ['B · AddControl se queda en obra', '21–30 semanas', 'Se leen sus exportaciones y solo se construye lo que no resuelve: solicitudes de pago, horas y KPIs, presupuesto de oficina.'],
    ];
@endphp
<x-layouts.app titulo="Alcance" :aviso-datos="false">
    <x-slot:banda>
        <x-banda-resumen titulo="Alcance del sistema por área · Grupo Castelli" :cifras="[
            ['Comercial, operativa y soporte', '3 áreas', 'Más Parques Industriales, como línea aparte'],
            ['De los diagramas de AddControl y la reunión del 1/12', $todos->count().' procesos', null],
            ['Sin desarrollo nuevo', ($porDecision['conserva'] + $porDecision['integra']).' procesos', $porDecision['conserva'].' se conservan y '.$porDecision['integra'].' solo se leen'],
            ['Sistema completo', '29–43 semanas', 'Con 1 desarrollador front, 1 back y QA'],
        ]">
            <p class="w-full max-w-3xl text-stone-300">Estimación preliminar; se confirma tras el diagnóstico en sitio.</p>
        </x-banda-resumen>
    </x-slot:banda>

    <div class="space-y-14">
        {{-- Leyenda: la decisión se lee por ícono y texto, no solo por color. --}}
        <section aria-labelledby="titulo-leyenda">
            <h2 id="titulo-leyenda" class="text-2xl font-semibold">Qué pasa con cada proceso</h2>
            <ul class="mt-6 grid gap-4 md:grid-cols-3">
                @foreach ($decisiones as $clave => [$nombre, $icono, $explica, $clases])
                    <li class="rounded-lg border border-stone-200 bg-white p-5">
                        <p class="flex items-center justify-between gap-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $clases }}"><x-icono :nombre="$icono" class="size-3.5" />{{ $nombre }}</span>
                            <span class="font-display text-2xl font-semibold tabular-nums">{{ $porDecision[$clave] }}</span>
                        </p>
                        <p class="mt-3 text-sm text-stone-700">{{ $explica }}</p>
                    </li>
                @endforeach
            </ul>
        </section>

        @foreach ($areas as $id => [$nombre, $nota, $procesos])
            <section aria-labelledby="area-{{ $id }}" class="print:break-inside-auto">
                <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1">
                    <h2 id="area-{{ $id }}" class="text-2xl font-semibold">{{ $nombre }}</h2>
                    <p class="text-sm text-stone-600">{{ $resumen($procesos) }}</p>
                </div>
                @if ($nota)<p class="mt-1 text-sm text-stone-600">{{ $nota }}</p>@endif
                <ul class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($procesos as [$proceso, $hoy, $decision, $etapa, $notaProceso])
                        <li class="flex flex-col rounded-lg border border-stone-200 bg-white p-4 print:break-inside-avoid">
                            <h3 class="font-medium text-stone-900">{{ $proceso }}</h3>
                            <p class="mt-0.5 text-sm text-stone-600">Hoy: {{ $hoy }}</p>
                            <p class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $decisiones[$decision][3] }}"><x-icono :nombre="$decisiones[$decision][1]" class="size-3.5" />{{ $decisiones[$decision][0] }}</span>
                                <span class="text-xs font-medium text-stone-700">{{ $etapa ?? 'Sin cambios' }}</span>
                            </p>
                            @if ($notaProceso)<p class="mt-2 text-xs text-stone-600">{{ $notaProceso }}</p>@endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        {{-- Etapas: lista en lugar de tabla para que se lea en el celular sin desplazamiento horizontal. --}}
        <section aria-labelledby="titulo-etapas" class="print:break-before-page">
            <h2 id="titulo-etapas" class="text-2xl font-semibold">Etapas y semanas</h2>
            <p class="mt-1 text-sm text-stone-600">Semanas de calendario con 1 desarrollador front, 1 back y QA. La IA se usa como herramienta del equipo.</p>
            <ol class="mt-6 divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white">
                @foreach ($etapas as [$etapa, $resuelve, $toca, $semanas, $alcance])
                    <li class="grid gap-x-6 gap-y-2 p-4 md:grid-cols-[17rem_1fr_9rem] md:items-center print:break-inside-avoid">
                        <div>
                            <h3 class="font-display text-lg font-semibold">{{ $etapa }}</h3>
                            <span class="mt-1 inline-block rounded-full px-2.5 py-1 text-xs font-semibold {{ $insignias[$alcance][1] }}">{{ $insignias[$alcance][0] }}</span>
                        </div>
                        <div class="text-sm">
                            <p class="text-stone-800">{{ $resuelve }}</p>
                            <p class="mt-1 text-stone-600">Áreas: {{ $toca }}</p>
                        </div>
                        <p class="font-display text-2xl font-semibold tabular-nums md:text-right">{{ $semanas }} <span class="text-sm font-normal text-stone-600">semanas</span></p>
                    </li>
                @endforeach
            </ol>
        </section>

        <section aria-labelledby="titulo-escenarios">
            <h2 id="titulo-escenarios" class="text-2xl font-semibold">Dos escenarios, según la decisión sobre AddControl</h2>
            <ul class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($escenarios as [$escenario, $total, $explica])
                    <li class="rounded-lg border border-stone-200 bg-white p-5 print:break-inside-avoid">
                        <h3 class="font-display text-lg font-semibold">{{ $escenario }}</h3>
                        <p class="mt-1 font-display text-3xl font-semibold tabular-nums">{{ $total }}</p>
                        <p class="mt-2 text-sm text-stone-700">{{ $explica }}</p>
                    </li>
                @endforeach
            </ul>
            <ul class="mt-6 max-w-3xl list-disc space-y-1 pl-5 text-sm text-stone-700">
                <li>Capacitación y acompañamiento suman 10–15 % a cada etapa.</li>
                <li>La migración de datos de AddControl, la infraestructura y los usuarios y permisos por área se definen en la Etapa 0.</li>
            </ul>
        </section>
    </div>
</x-layouts.app>
