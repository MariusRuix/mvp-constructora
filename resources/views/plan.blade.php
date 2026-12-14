@php
    abort_unless(config('castelli.mostrar_plan'), 404);

    // Contenido tomado del prompt "pantalla /plan (v2)". Presupuesto: 25 palabras por tarjeta, 40 por detalle de etapa.
    $fuentes = [
        ['Contalink', 'Contabilidad, bancos y timbrado', null],
        ['Neodata', 'Precios unitarios y presupuesto base', null],
        ['SICAR', 'Salidas de ferretería a obra', null],
        ['IMSS / SUA', 'Nómina por registro patronal de obra', null],
        ['AddControl', 'Fuente temporal de obra', 'GoHighLevel, CRM en Etapa 3'],
    ];
    $torre = [
        'Ingesta exportaciones y archivos',
        'Cruza pagos contra presupuesto',
        'Marca operaciones intercompañía',
        'Separa por empresa',
    ];
    $empresas = ['Distribuidora Castelli', 'Notabilia', 'Forma Industrial', 'Macforza'];
    $vistas = [
        [url('/'), '/', 'Resumen por empresa y del grupo'],
        [url('/obras/OB-01'), '/obras/OB-01', 'Flujorama y desviaciones'],
        [url('/clientes'), '/clientes', 'Estado de cuenta'],
    ];
    $pilares = [
        ['Información', 'Consolidado a mano, con días de retraso', 'Consulta inmediata desde el celular o la computadora'],
        ['Operación', 'Autorizaciones que frenan la obra', 'Operación ágil y alertas por excepción'],
        ['Plataforma', 'Dependencia de un ERP rígido y su costo', 'Plataforma y datos propios de Grupo Castelli'],
    ];
    // Etapas 2A/2B y semanas: ver «Alcance por area - Grupo Castelli.md».
    // [id, pestaña, título, duración, alcance (incluida|previa|opcional|null), nota de alcance, detalle, entregable]
    $etapas = [
        ['hoy', 'Hoy', 'Hoy · Demo MVP', null, null, null,
            'Tablero funcional con datos de ejemplo: /, /obras/OB-01 y /clientes.', null],
        ['etapa-0', 'Etapa 0', 'Etapa 0 · Diagnóstico en sitio', '1–2 semanas', 'previa', null,
            'NDA, muestras reales de exportaciones y PDFs, reglas del Flujorama (3 %, 7.01 %, intercompañía).', 'Cotización cerrada de la Etapa 1'],
        ['etapa-1a', 'Etapa 1A', 'Etapa 1A · Datos reales y vista ejecutiva', 'Semanas 1–4', 'incluida', null,
            'Multi-empresa con datos reales (hoy ya existe con datos de ejemplo); importadores de Contalink, Neodata y AddControl.', '1–2 obras piloto validadas contra los reportes hechos a mano'],
        ['etapa-1b', 'Etapa 1B', 'Etapa 1B · Costos completos y conciliación', 'Semanas 5–8', 'incluida', null,
            'Salidas de SICAR, nómina IMSS/SUA por obra, intercompañía y alertas por excepción.', 'Todas las obras activas, meta ≥ 95 %'],
        ['etapa-2a', 'Etapa 2A', 'Etapa 2A · Control de obra', '6–9 semanas', 'opcional', 'Según la decisión sobre AddControl',
            'Presupuesto, órdenes de cambio, contratos y estimaciones, facturas y solicitudes de pago, sin bloqueos.', null],
        ['etapa-2b', 'Etapa 2B', 'Etapa 2B · Compras y campo', '6–11 semanas', 'opcional', 'Según la decisión sobre AddControl',
            'Requisiciones y compras, almacén de obra, gastos por comprobar, sindicatos, presupuesto de oficina, horas y KPIs.', null],
        ['etapa-3', 'Etapa 3', 'Etapa 3 · Expansión', '3–6 semanas', 'opcional', 'Se cotiza aparte',
            'GoHighLevel, maquinaria de Macforza, tareas de jefes de área y Parques Industriales.', null],
    ];
    $insignias = [
        'incluida' => ['Incluida en el plan de 2 meses', 'bg-castelli-rojo text-white'],
        'previa' => ['Previa', 'bg-white text-stone-800 ring-1 ring-inset ring-stone-400'],
        'opcional' => ['Opcional / siguiente fase', 'bg-white text-stone-800 ring-1 ring-inset ring-stone-400'],
    ];
    $checklist = [
        'insumos' => ['Insumos del cliente', [
            'NDA firmado',
            'Exportaciones de Contalink por empresa',
            'Archivo de Neodata',
            'Salidas de SICAR',
            'Emisión IMSS/SUA y recibos de nómina (con datos ocultos)',
            'Revisión del contrato de AddControl (propiedad y exportación de datos)',
        ], null],
        'reglas' => ['Reglas y decisiones para la visita', [
            '3 % de indirecto y meta de 7.01 % por empresa',
            'Si el 7.01 % es la meta o un valor fijo de la plantilla',
            'Sobre qué va el 3 % y si «Indirectos D.M.» ya lo incluye',
            'Utilidad contra costo proyectado o contra lo pagado',
            'Tratamiento intercompañía (Macforza y ferretería)',
            'Si SICAR indica la obra en cada salida',
            'Si el registro patronal identifica la obra',
            'Si AddControl se queda en la Etapa 1 o se arranca la Etapa 2',
        ], 'La demo supone 3 % de indirecto sobre el costo proyectado y 7.01 % como meta del semáforo. Si cambian, se ajustan en minutos.'],
    ];
@endphp
<x-layouts.app titulo="Plan" :aviso-datos="false">
    <x-slot:banda>
        <x-banda-resumen titulo="Plan de implementación · Torre de Control Grupo Castelli" :cifras="[
            ['Etapa 1: fuentes reales en este tablero', '8 semanas', 'Tras 1–2 semanas de diagnóstico en sitio'],
            ['Conectadas sin apagar ninguna en la Etapa 1', '5 fuentes', 'Contalink, Neodata, SICAR, IMSS/SUA, AddControl'],
            ['Meta de certeza', '≥ 95 %', 'Hoy: 60–70 % AddControl · 90–95 % manual'],
            ['Principio de diseño', '0 bloqueos', 'Alertas por excepción; la obra no se detiene'],
        ]">
            <p class="w-full max-w-3xl text-stone-300">Cada sistema sigue haciendo lo suyo; Castelli gana un tablero propio que los consolida sin detener la operación.</p>
        </x-banda-resumen>
    </x-slot:banda>

    <div class="space-y-14">
        {{-- 1. Diagrama de arquitectura: columnas con conectores propios; nada cruza el grid. --}}
        <section aria-labelledby="titulo-torre">
            <h2 id="titulo-torre" class="text-2xl font-semibold">Cómo encaja la Torre de Control</h2>
            <div class="mt-6 grid gap-3 lg:grid-cols-[1fr_auto_1.15fr_auto_1fr] lg:items-center lg:gap-4">
                <div class="rounded-lg border border-stone-200 bg-white p-5">
                    <h3 class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wider text-castelli-carbon">
                        <x-icono nombre="archivo" class="size-4" />Fuentes que se conservan
                    </h3>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($fuentes as [$nombre, $rol, $nota])
                            <li class="rounded-md border border-stone-200 px-3 py-2.5">
                                <p class="font-display font-semibold">{{ $nombre }}</p>
                                <p class="mt-1"><span class="inline-block rounded-full bg-stone-100 px-2 py-0.5 text-xs text-stone-700">{{ $rol }}</span></p>
                                @if ($nota)<p class="mt-1.5 text-xs text-stone-600">{{ $nota }}</p>@endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex items-center justify-center text-castelli-rojo" aria-hidden="true">
                    <x-icono nombre="flecha-abajo" class="size-6 lg:hidden" />
                    <x-icono nombre="flecha" class="hidden size-6 lg:block" />
                </div>

                <div class="superficie-oscura flex flex-col rounded-lg bg-castelli-carbon p-6 text-white print:border print:border-stone-400">
                    <div class="h-1 -mx-6 -mt-6 mb-5 rounded-t-lg bg-linear-to-r from-castelli-naranja to-castelli-rojo" aria-hidden="true"></div>
                    <h3 class="flex items-center gap-2 font-display text-2xl font-semibold">
                        <x-icono nombre="torre" class="size-6" />Torre de Control Castelli
                    </h3>
                    <p class="mt-1 text-sm text-stone-300">Código y base de datos propios</p>
                    <ul class="mt-5 space-y-3">
                        @foreach ($torre as $accion)
                            <li class="flex items-start gap-2.5"><x-icono nombre="ok" class="mt-0.5 size-4 shrink-0 text-stone-300" />{{ $accion }}</li>
                        @endforeach
                    </ul>
                    <ul class="mt-4 flex flex-wrap gap-2" aria-label="Empresas del grupo">
                        @foreach ($empresas as $empresa)
                            <li class="rounded-full border border-white/25 px-2.5 py-1 text-xs">{{ $empresa }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex items-center justify-center text-castelli-rojo" aria-hidden="true">
                    <x-icono nombre="flecha-abajo" class="size-6 lg:hidden" />
                    <x-icono nombre="flecha" class="hidden size-6 lg:block" />
                </div>

                <div class="rounded-lg border border-stone-200 bg-white p-5">
                    <h3 class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wider text-castelli-carbon">
                        <x-icono nombre="pantalla" class="size-4" />Lo que ve Dirección
                    </h3>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($vistas as [$href, $ruta, $texto])
                            <li>
                                <a href="{{ $href }}" class="group flex items-center justify-between gap-3 rounded-md border border-stone-200 px-3 py-3 hover:border-castelli-carbon">
                                    <span>
                                        <span class="block font-medium text-stone-900 group-hover:underline underline-offset-4">{{ $texto }}</span>
                                        <span class="block font-mono text-xs text-stone-600">{{ $ruta }}</span>
                                    </span>
                                    <x-icono nombre="flecha" class="size-4 shrink-0 text-stone-600 print:hidden" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-xs text-stone-600">Ya funciona en esta demo, con datos de ejemplo.</p>
                </div>
            </div>
        </section>

        {{-- 2. Hoy vs. Torre de Control --}}
        <section aria-labelledby="titulo-pilares">
            <h2 id="titulo-pilares" class="text-2xl font-semibold">Hoy vs. Torre de Control</h2>
            <ul class="mt-6 grid gap-4 md:grid-cols-3">
                @foreach ($pilares as [$pilar, $hoy, $despues])
                    <li class="rounded-lg border border-stone-200 bg-white p-5">
                        <h3 class="font-display text-lg font-semibold">{{ $pilar }}</h3>
                        <div class="mt-3 space-y-3 text-sm">
                            <div class="flex items-start gap-2.5 text-stone-700">
                                <x-icono nombre="error" class="mt-0.5 size-4 shrink-0 text-stone-500" />
                                <p><span class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Hoy</span>{{ $hoy }}</p>
                            </div>
                            <div class="flex items-start gap-2.5 border-t border-stone-200 pt-3">
                                <x-icono nombre="ok" class="mt-0.5 size-4 shrink-0 text-castelli-rojo" />
                                <p class="font-medium text-stone-900"><span class="block text-xs font-semibold uppercase tracking-wider text-castelli-carbon">Con la Torre de Control</span>{{ $despues }}</p>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- 3. Hoja de ruta: todas las etapas en el HTML; plan.js la convierte en pestañas. --}}
        <section aria-labelledby="titulo-ruta">
            <h2 id="titulo-ruta" class="text-2xl font-semibold">Hoja de ruta</h2>

            <div class="mt-4 flex max-w-3xl items-start gap-3.5 rounded-lg border border-stone-300 bg-white p-4">
                <span class="grid size-7 shrink-0 place-items-center rounded-full bg-castelli-rojo text-white print:border print:border-castelli-rojo print:bg-white print:text-castelli-rojo">
                    <x-icono nombre="alerta" class="size-4" />
                </span>
                <p class="pt-0.5"><strong>Qué cubre el plan de 2 meses:</strong> completar las Etapas 1A y 1B sobre este mismo tablero. No incluye rehacer AddControl ni Parques Industriales.</p>
            </div>

            <div class="hoja-de-ruta mt-6" data-hoja-de-ruta>
                <ol class="etapas space-y-4">
                    @foreach ($etapas as [$id, $pestana, $titulo, $duracion, $alcance, $notaAlcance, $detalle, $entregable])
                        <li id="{{ $id }}" data-etapa="{{ $pestana }}" @class(['etapa relative pl-8', 'etapa-incluida' => $alcance === 'incluida'])>
                            <div id="{{ $id }}-panel" class="rounded-lg border border-stone-200 bg-white p-5 print:break-inside-avoid">
                                <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2">
                                    <div>
                                        <h3 class="font-display text-xl font-semibold">{{ $titulo }}</h3>
                                        @if ($duracion)<p class="text-sm text-stone-600">{{ $duracion }}</p>@endif
                                    </div>
                                    @if ($alcance)
                                        <p class="flex flex-col items-start gap-1 sm:items-end">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $insignias[$alcance][1] }}">{{ $insignias[$alcance][0] }}</span>
                                            @if ($notaAlcance)<span class="text-xs text-stone-600">{{ $notaAlcance }}</span>@endif
                                        </p>
                                    @endif
                                </div>
                                <p class="mt-3 max-w-2xl text-stone-800">{{ $detalle }}</p>
                                @if ($entregable)
                                    <p class="mt-3 flex items-start gap-2 text-sm"><x-icono nombre="ok" class="mt-0.5 size-4 shrink-0 text-castelli-rojo" /><span><strong>Entregable:</strong> {{ $entregable }}</span></p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
            @if (Route::has('alcance'))
                <p class="mt-6"><a href="{{ route('alcance') }}" class="inline-flex items-center gap-2 font-medium text-stone-900 underline underline-offset-4 hover:text-castelli-rojo">Ver el alcance completo por área<x-icono nombre="flecha" class="size-4 print:hidden" /></a></p>
            @endif
        </section>

        {{-- 4. Checklist de la junta: casillas nativas, sin guardar estado. --}}
        <section aria-labelledby="titulo-checklist" class="print:break-before-page">
            <h2 id="titulo-checklist" class="text-2xl font-semibold">Qué necesitamos para cotizar y arrancar la Etapa 1</h2>
            <p class="mt-1 text-sm text-stone-600 print:hidden">Para marcar durante la junta; no se guarda.</p>
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($checklist as $grupo => [$titulo, $puntos, $nota])
                    <fieldset class="rounded-lg border border-stone-200 bg-white p-5">
                        <legend class="float-left mb-2 w-full font-display text-lg font-semibold">{{ $titulo }}</legend>
                        <ul class="clear-both">
                            @foreach ($puntos as $i => $punto)
                                <li>
                                    <label class="casilla flex min-h-11 cursor-pointer items-start gap-3 py-2 has-checked:text-stone-500 has-checked:line-through">
                                        <input type="checkbox" class="mt-0.5 size-5 shrink-0 accent-castelli-rojo" name="{{ $grupo }}[]" value="{{ $i }}">
                                        <span>{{ $punto }}</span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                        @if ($nota)
                            <p class="mt-3 flex items-start gap-2.5 border-t border-stone-200 pt-3 text-sm text-stone-700">
                                <x-icono nombre="alerta" class="mt-0.5 size-4 shrink-0 text-castelli-rojo" />
                                <span><strong class="text-stone-900">Supuesto por confirmar:</strong> {{ $nota }}</span>
                            </p>
                        @endif
                    </fieldset>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
