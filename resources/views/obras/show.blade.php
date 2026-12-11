@use('App\Support\Formato')
@php
    use App\Services\CalculosObra;
    $estiloEstatus = [
        CalculosObra::SOBRE_PRESUPUESTO => 'bg-red-50 text-red-900 ring-red-600/30',
        CalculosObra::EN_CURSO => 'bg-sky-50 text-sky-900 ring-sky-600/30',
        CalculosObra::LIQUIDADO => 'bg-emerald-50 text-emerald-900 ring-emerald-600/30',
        CalculosObra::SIN_CONTRATAR => 'bg-stone-100 text-stone-700 ring-stone-500/30',
    ];
@endphp
<x-layouts.app :titulo="$obra->clave.' · Flujorama'">
    <x-slot:banda>
        <x-banda-resumen :titulo="$obra->clave.' · '.$obra->nombre" :cifras="[
            ['Contrato total', Formato::dinero($r['contrato_total']), 'incluye '.Formato::dinero($r['odcs_cliente']).' en ODCs del cliente'],
            ['Pagado', Formato::dinero($r['pagado']), Formato::pct($r['contratado'] > 0 ? $r['pagado'] / $r['contratado'] : 0, 0).' de lo contratado'],
            ['Saldo por pagar', Formato::dinero($r['saldo']), 'ODCs pendientes: '.Formato::dinero($r['odcs_pendientes'])],
            ['Utilidad proyectada', Formato::pct($r['utilidad_pct']), Formato::dinero($r['utilidad']).' · '.Formato::puntos($r['vs_meta']).' vs meta'],
        ]">
            <x-slot:antes>
                <a href="{{ route('obras.index', $empresa ? ['empresa' => $empresa->id] : []) }}" class="mb-2 inline-flex items-center gap-1.5 text-sm text-stone-300 underline-offset-4 hover:text-white hover:underline"><x-icono nombre="atras" />{{ $empresa ? 'Obras de '.$empresa->nombre : 'Obras' }}</a>
            </x-slot:antes>
            <x-semaforo :estado="$r['semaforo']" class="mb-1.5" />
            <p class="w-full text-sm text-stone-300">
                {{ $obra->cliente->nombre }} · {{ $obra->inicio->format('d/m/Y') }} a {{ $obra->fin_estimado?->format('d/m/Y') ?? 'sin fecha' }}
                · avance físico @pct($obra->avance_fisico, 0)
            </p>
        </x-banda-resumen>
    </x-slot:banda>

    @php
        // Cada categoría contra su propio presupuesto (1 = 100 %), de mayor a menor desviación.
        $filas = collect($categorias)
            ->map(fn ($v, $nombre) => $v + [
                'nombre' => $nombre,
                'contratado_pct' => $v['presupuesto'] > 0 ? $v['contratado'] / $v['presupuesto'] : null,
                'pagado_pct' => $v['presupuesto'] > 0 ? $v['pagado'] / $v['presupuesto'] : null,
            ])
            ->sortByDesc(fn ($f) => $f['contratado_pct'] ?? INF)->values();
        // Escala de 110 % a 150 %; lo que pase de ahí se recorta en la barra, la cifra sigue completa.
        $tope = max(1.1, min(1.5, $filas->max('contratado_pct') + 0.05));
        $ancho = fn (float $pct) => round(min($pct, $tope) / $tope * 100, 2).'%';
    @endphp
    <section aria-labelledby="titulo-grafica">
        <h2 id="titulo-grafica" class="text-lg font-semibold">Contratado y pagado contra el presupuesto, por categoría</h2>
        <p class="text-sm text-stone-600">Montos sin IVA. Cada categoría se mide contra su propio presupuesto (100%). Las cifras exactas están en la tabla del Flujorama.</p>
        <div class="mt-4 rounded-lg border border-stone-200 bg-white p-4 sm:p-6">
            <ul aria-hidden="true" class="flex flex-wrap gap-x-5 gap-y-2 text-xs text-stone-600">
                <li class="flex items-center gap-1.5"><span class="h-3 w-3 rounded-sm bg-blue-300"></span>Contratado</li>
                <li class="flex items-center gap-1.5"><span class="h-1.5 w-3 rounded-sm bg-blue-700"></span>Pagado</li>
                <li class="flex items-center gap-1.5"><span class="h-2.5 w-3 rounded-sm bg-red-600"></span><x-icono nombre="alerta" class="size-3 text-red-700" />Sobre presupuesto</li>
                <li class="flex items-center gap-1.5"><x-icono nombre="ok" class="size-3 text-emerald-700" />Dentro del presupuesto</li>
                <li class="flex items-center gap-1.5"><span class="w-3.5 border-t-[1.5px] border-dashed border-stone-700"></span>Presupuesto (100%)</li>
            </ul>
            <ul class="mt-4 text-sm">
                @foreach ($filas as $f)
                    @php $sobre = $f['contratado_pct'] !== null && $f['contratado_pct'] > 1.0005; $diferencia = $f['contratado'] - $f['presupuesto']; @endphp
                    <li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-1.5 py-2 sm:grid-cols-[13rem_minmax(0,1fr)_12rem]"
                        title="{{ $f['nombre'] }}: presupuesto {{ Formato::dinero($f['presupuesto']) }} · contratado {{ Formato::dinero($f['contratado']) }} · pagado {{ Formato::dinero($f['pagado']) }}">
                        <span class="sm:truncate sm:text-right">{{ $f['nombre'] }}</span>
                        <span class="relative col-span-2 h-6 sm:order-none sm:col-span-1 order-last" aria-hidden="true">
                            @if ($f['contratado_pct'] !== null)
                                <span class="absolute inset-y-0 left-0 rounded-e bg-blue-300 {{ $sobre ? 'rounded-e-none' : '' }}" style="width: {{ $ancho(min($f['contratado_pct'], 1)) }}"></span>
                                @if ($sobre)
                                    <span class="absolute inset-y-0 rounded-e bg-red-600" style="left: calc({{ $ancho(1) }} + 2px); width: calc({{ $ancho($f['contratado_pct']) }} - {{ $ancho(1) }} - 2px)"></span>
                                @endif
                                <span class="absolute top-2 left-0 h-2 rounded-e bg-blue-700" style="width: {{ $ancho($f['pagado_pct']) }}"></span>
                                <span class="absolute -inset-y-2 border-l-[1.5px] border-dashed border-stone-700" style="left: {{ $ancho(1) }}"></span>
                            @endif
                        </span>
                        <span class="text-right tabular-nums whitespace-nowrap">
                            @if ($f['contratado_pct'] === null)
                                <span class="text-stone-600">Sin presupuesto · @dinero($f['contratado'])</span>
                            @else
                                @if ($sobre)<x-icono nombre="alerta" class="mr-0.5 inline size-3.5 align-[-2px] text-red-700" /><span class="sr-only">Sobre presupuesto: </span>@else<x-icono nombre="ok" class="mr-0.5 inline size-3.5 align-[-2px] text-emerald-700" /><span class="sr-only">Dentro del presupuesto: </span>@endif
                                <span class="font-medium">@pct($f['contratado_pct'])</span>
                                <span class="sr-only">contratado,</span>
                                <span class="text-stone-600">{{ $diferencia > 0.5 ? '+' : '' }}@dinero($diferencia)</span>
                                <span class="block text-xs text-stone-600">pagado @pct($f['pagado_pct'], 0)</span>
                            @endif
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="flujorama" class="mt-10 scroll-mt-4" aria-labelledby="tabla-flujorama">
        <h2 id="tabla-flujorama" class="text-lg font-semibold">Flujorama</h2>

        <nav aria-label="Filtrar partidas por estatus" class="mt-3">
            <ul class="flex flex-wrap gap-2 text-sm">
                @foreach ([null => 'Todas'] + array_combine(CalculosObra::ESTATUS, CalculosObra::ESTATUS) as $valor => $etiqueta)
                    @php $valor = $valor ?: null; $n = $valor ? ($conteo[$valor] ?? 0) : $obra->partidas->count(); @endphp
                    <li>
                        <a href="{{ route('obras.show', array_filter([$obra, 'estatus' => $valor, 'empresa' => $empresa?->id])) }}#flujorama"
                           @if ($filtro === $valor) aria-current="page" @endif
                           class="inline-block rounded-full border border-stone-300 bg-white px-3 py-1.5 text-stone-700 hover:border-stone-500 aria-[current=page]:border-castelli-carbon aria-[current=page]:bg-castelli-carbon aria-[current=page]:text-white">
                            {{ $etiqueta }} <span class="tabular-nums opacity-75">({{ $n }})</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div tabindex="0" role="region" aria-labelledby="caption-flujorama" class="mt-4 max-h-[70vh] overflow-auto rounded-lg border border-stone-200 bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            <table class="w-full border-separate border-spacing-0 text-sm">
                <caption id="caption-flujorama" class="sr-only">Tabla del Flujorama de {{ $obra->clave }}{{ $filtro ? ", partidas con estatus $filtro" : '' }}, agrupado por categoría</caption>
                <thead class="sticky top-0 z-10 bg-white text-left text-xs font-semibold uppercase tracking-wider text-castelli-carbon">
                    <tr>
                        <th scope="col" class="sticky left-0 border-b-2 border-castelli-rojo bg-white px-4 py-3">Proveedor / razón social</th>
                        <th scope="col" class="border-b-2 border-castelli-rojo px-4 py-3">Concepto</th>
                        <th scope="col" class="border-b-2 border-castelli-rojo px-4 py-3 text-right">Presupuesto</th>
                        <th scope="col" class="border-b-2 border-castelli-rojo px-4 py-3 text-right">Contratado</th>
                        <th scope="col" class="border-b-2 border-castelli-rojo px-4 py-3 text-right">Pagado</th>
                        <th scope="col" class="border-b-2 border-castelli-rojo px-4 py-3 text-right">Saldo</th>
                        <th scope="col" class="border-b-2 border-castelli-rojo px-4 py-3">Estatus</th>
                    </tr>
                </thead>
                @forelse ($grupos as $categoria => $partidas)
                    <tbody class="tabular-nums">
                        <tr>
                            <th scope="rowgroup" colspan="7" class="border-b border-stone-200 bg-stone-50 px-4 py-2 text-left text-sm font-semibold">{{ $categoria }}</th>
                        </tr>
                        @foreach ($partidas as $p)
                            <tr>
                                <th scope="row" class="sticky left-0 min-w-56 border-b border-stone-100 bg-white px-4 py-2 text-left font-normal">{{ $p->proveedor }}</th>
                                <td class="border-b border-stone-100 px-4 py-2">{{ $p->concepto }}</td>
                                <td class="border-b border-stone-100 px-4 py-2 text-right">@dinero($p->presupuesto)</td>
                                <td class="border-b border-stone-100 px-4 py-2 text-right">@dinero($p->contratado)</td>
                                <td class="border-b border-stone-100 px-4 py-2 text-right">@dinero($p->pagado)</td>
                                <td class="border-b border-stone-100 px-4 py-2 text-right">@dinero($p->contratado - $p->pagado)</td>
                                <td class="border-b border-stone-100 px-4 py-2">
                                    <span class="inline-block whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $estiloEstatus[$estatus[$p->id]] }}">{{ $estatus[$p->id] }}</span>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="font-medium">
                            <th scope="row" colspan="2" class="border-b border-stone-200 px-4 py-2 text-left">Subtotal {{ $categoria }}</th>
                            <td class="border-b border-stone-200 px-4 py-2 text-right">@dinero($partidas->sum('presupuesto'))</td>
                            <td class="border-b border-stone-200 px-4 py-2 text-right">@dinero($partidas->sum('contratado'))</td>
                            <td class="border-b border-stone-200 px-4 py-2 text-right">@dinero($partidas->sum('pagado'))</td>
                            <td class="border-b border-stone-200 px-4 py-2 text-right">@dinero($partidas->sum('contratado') - $partidas->sum('pagado'))</td>
                            <td class="border-b border-stone-200"></td>
                        </tr>
                    </tbody>
                @empty
                    <tbody><tr><td colspan="7" class="px-4 py-6 text-center text-stone-600">No hay partidas con este estatus. Elige «Todas» para ver el Flujorama completo.</td></tr></tbody>
                @endforelse
            </table>
        </div>

        <dl class="ml-auto mt-6 max-w-md divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white text-sm tabular-nums">
            @foreach ([
                ['Subtotal (costo proyectado)', $r['costo']],
                ['Indirecto '.\App\Support\Formato::pct(config('castelli.indirecto'), 0), $r['indirecto']],
                ['Total gasto', $r['costo_total']],
                ['Contrato del cliente', $r['contrato_cliente']],
                ['ODCs del cliente autorizadas', $r['odcs_cliente']],
                ['Contrato total', $r['contrato_total']],
            ] as [$concepto, $monto])
                <div class="flex justify-between gap-4 px-4 py-2">
                    <dt class="text-stone-600">{{ $concepto }}</dt>
                    <dd>@dinero($monto)</dd>
                </div>
            @endforeach
            <div class="flex justify-between gap-4 bg-stone-50 px-4 py-3 font-semibold">
                <dt>Utilidad proyectada</dt>
                <dd>@dinero($r['utilidad']) · @pct($r['utilidad_pct'])</dd>
            </div>
        </dl>
        <p class="mt-2 text-right text-xs text-stone-600">El costo proyectado de cada partida es el mayor entre su presupuesto y lo contratado.</p>
    </section>

    <section class="mt-10" aria-labelledby="titulo-odcs">
        <h2 id="titulo-odcs" class="text-lg font-semibold">Órdenes de cambio</h2>
        @if ($obra->ordenesCambio->isEmpty())
            <p class="mt-2 text-stone-600">Esta obra no tiene órdenes de cambio.</p>
        @else
            <div tabindex="0" role="region" aria-labelledby="caption-odcs" class="mt-4 overflow-x-auto rounded-lg border border-stone-200 bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
                <table class="w-full text-sm">
                    <caption id="caption-odcs" class="sr-only">Tabla de órdenes de cambio de {{ $obra->clave }}</caption>
                    <thead class="border-b-2 border-castelli-rojo bg-white text-left text-xs font-semibold uppercase tracking-wider text-castelli-carbon">
                        <tr>
                            <th scope="col" class="px-4 py-3">Folio</th>
                            <th scope="col" class="px-4 py-3">Fecha</th>
                            <th scope="col" class="px-4 py-3">Concepto</th>
                            <th scope="col" class="px-4 py-3">Origen</th>
                            <th scope="col" class="px-4 py-3 text-right">Monto</th>
                            <th scope="col" class="px-4 py-3">Estatus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 tabular-nums">
                        @foreach ($obra->ordenesCambio as $odc)
                            <tr @class(['bg-amber-50' => $odc->estatus === 'Pendiente'])>
                                <th scope="row" class="px-4 py-2 text-left font-medium">{{ $odc->folio }}</th>
                                <td class="px-4 py-2">{{ $odc->fecha->format('d/m/Y') }}</td>
                                <td class="px-4 py-2">{{ $odc->concepto }} <span class="block text-xs text-stone-600">Solicita: {{ $odc->solicitante }}</span></td>
                                <td class="px-4 py-2">{{ $odc->tipo === 'Cliente' ? 'Cliente' : 'Operativa' }}</td>
                                <td class="px-4 py-2 text-right">@dinero($odc->monto)</td>
                                <td class="px-4 py-2">
                                    @if ($odc->estatus === 'Pendiente')
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-amber-950"><x-icono nombre="pendiente" />Pendiente</span>
                                    @else
                                        {{ $odc->estatus }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-layouts.app>
