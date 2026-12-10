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
    <a href="{{ route('obras.index') }}" class="inline-flex items-center gap-1.5 text-sm text-stone-600 underline-offset-4 hover:text-stone-900 hover:underline"><x-icono nombre="atras" />Obras</a>

    <div class="mt-2 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">{{ $obra->clave }} · {{ $obra->nombre }}</h1>
            <p class="mt-1 text-sm text-stone-600">
                {{ $obra->cliente->nombre }} · {{ $obra->inicio->format('d/m/Y') }} a {{ $obra->fin_estimado?->format('d/m/Y') ?? 'sin fecha' }}
                · avance físico @pct($obra->avance_fisico, 0)
            </p>
        </div>
        <x-semaforo :estado="$r['semaforo']" class="mt-1" />
    </div>

    <dl class="mt-6 grid divide-y divide-stone-200 rounded-lg border border-stone-200 bg-white sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
        <div class="p-5">
            <dt class="text-sm text-stone-600">Contrato total</dt>
            <dd class="mt-1 text-2xl font-semibold tabular-nums">@dinero($r['contrato_total'])</dd>
            <dd class="text-xs text-stone-600">incluye @dinero($r['odcs_cliente']) en ODCs del cliente</dd>
        </div>
        <div class="p-5">
            <dt class="text-sm text-stone-600">Pagado</dt>
            <dd class="mt-1 text-2xl font-semibold tabular-nums">@dinero($r['pagado'])</dd>
            <dd class="text-xs text-stone-600">@pct($r['contratado'] > 0 ? $r['pagado'] / $r['contratado'] : 0, 0) de lo contratado</dd>
        </div>
        <div class="p-5">
            <dt class="text-sm text-stone-600">Saldo por pagar</dt>
            <dd class="mt-1 text-2xl font-semibold tabular-nums">@dinero($r['saldo'])</dd>
            <dd class="text-xs text-stone-600">ODCs pendientes: @dinero($r['odcs_pendientes'])</dd>
        </div>
        <div class="p-5">
            <dt class="text-sm text-stone-600">Utilidad proyectada</dt>
            <dd class="mt-1 text-2xl font-semibold tabular-nums">@pct($r['utilidad_pct'])</dd>
            <dd class="text-xs text-stone-600">@dinero($r['utilidad']) · <span class="whitespace-nowrap">@puntos($r['vs_meta']) vs meta</span></dd>
        </div>
    </dl>

    <section class="mt-10" aria-labelledby="titulo-grafica">
        <h2 id="titulo-grafica" class="text-lg font-semibold">Presupuesto, contratado y pagado por categoría</h2>
        <p class="text-sm text-stone-600">Montos sin IVA. Las cifras exactas están en la tabla del Flujorama.</p>
        <div class="mt-4 rounded-lg border border-stone-200 bg-white p-4">
            <div class="relative h-[26rem]">
                <canvas role="img" aria-label="Gráfica de barras con presupuesto, contratado y pagado de cada categoría. Los mismos datos están en la tabla del Flujorama."
                        data-grafica-categorias='@json($categorias)'></canvas>
            </div>
        </div>
    </section>

    <section id="flujorama" class="mt-10 scroll-mt-4" aria-labelledby="tabla-flujorama">
        <h2 id="tabla-flujorama" class="text-lg font-semibold">Flujorama</h2>

        <nav aria-label="Filtrar partidas por estatus" class="mt-3">
            <ul class="flex flex-wrap gap-2 text-sm">
                @foreach ([null => 'Todas'] + array_combine(CalculosObra::ESTATUS, CalculosObra::ESTATUS) as $valor => $etiqueta)
                    @php $valor = $valor ?: null; $n = $valor ? ($conteo[$valor] ?? 0) : $obra->partidas->count(); @endphp
                    <li>
                        <a href="{{ route('obras.show', $valor ? [$obra, 'estatus' => $valor] : $obra) }}#flujorama"
                           @if ($filtro === $valor) aria-current="page" @endif
                           class="inline-block rounded-full border border-stone-300 bg-white px-3 py-1.5 text-stone-700 hover:border-stone-500 aria-[current=page]:border-stone-900 aria-[current=page]:bg-stone-900 aria-[current=page]:text-white">
                            {{ $etiqueta }} <span class="tabular-nums opacity-75">({{ $n }})</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div tabindex="0" role="region" aria-labelledby="caption-flujorama" class="mt-4 max-h-[70vh] overflow-auto rounded-lg border border-stone-200 bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            <table class="w-full border-separate border-spacing-0 text-sm">
                <caption id="caption-flujorama" class="sr-only">Tabla del Flujorama de {{ $obra->clave }}{{ $filtro ? ", partidas con estatus $filtro" : '' }}, agrupado por categoría</caption>
                <thead class="sticky top-0 z-10 bg-stone-100 text-left text-xs font-medium uppercase tracking-wide text-stone-600">
                    <tr>
                        <th scope="col" class="sticky left-0 border-b border-stone-200 bg-stone-100 px-4 py-3">Proveedor / razón social</th>
                        <th scope="col" class="border-b border-stone-200 px-4 py-3">Concepto</th>
                        <th scope="col" class="border-b border-stone-200 px-4 py-3 text-right">Presupuesto</th>
                        <th scope="col" class="border-b border-stone-200 px-4 py-3 text-right">Contratado</th>
                        <th scope="col" class="border-b border-stone-200 px-4 py-3 text-right">Pagado</th>
                        <th scope="col" class="border-b border-stone-200 px-4 py-3 text-right">Saldo</th>
                        <th scope="col" class="border-b border-stone-200 px-4 py-3">Estatus</th>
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
                    <thead class="bg-stone-100 text-left text-xs font-medium uppercase tracking-wide text-stone-600">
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
