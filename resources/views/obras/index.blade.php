@use('App\Support\Formato')
<x-layouts.app titulo="Obras">
    <x-slot:banda>
        <x-banda-resumen :titulo="$actual ? $actual->nombre : 'Resumen del grupo'" :grupos="$obras->isEmpty() ? [] : [
            [
                'titulo' => 'Cobranza',
                'nota' => 'Dinero que entra de los clientes, al '.$corte->format('d/m/Y').'.',
                'enlace' => ['Ver clientes', route('clientes.index', $actual ? ['empresa' => $actual->id] : [])],
                'cifras' => [
                    ['Facturado', Formato::dinero($cobranza['facturado'])],
                    ['Cobrado', Formato::dinero($cobranza['cobrado']), Formato::pct($cobranza['facturado'] > 0 ? $cobranza['cobrado'] / $cobranza['facturado'] : 0, 0).' de lo facturado'],
                    ['Por cobrar', Formato::dinero($cobranza['por_cobrar'])],
                ],
            ],
            [
                'titulo' => 'Obras',
                'nota' => 'Resultado proyectado de los contratos. No se resta de la cobranza.',
                'cifras' => [
                    ['Contrato total', Formato::dinero($total['contrato_total']), 'Incluye ODCs autorizadas'],
                    ['Pagado a proveedores', Formato::dinero($total['pagado']), 'Por pagar '.Formato::dinero($total['saldo'])],
                    ['Utilidad proyectada', Formato::pct($total['utilidad_pct']), Formato::puntos($total['vs_meta']).' vs meta · '.$obras->where('r.semaforo', 'rojo')->count().' de '.$obras->count().' obras abajo de la meta'],
                ],
            ],
        ]">
            @if ($actual)
                <x-slot:antes>
                    <a href="{{ route('obras.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-sm text-stone-300 underline-offset-4 hover:text-white hover:underline"><x-icono nombre="atras" />Todo el grupo</a>
                </x-slot:antes>
            @endif
            <p class="text-sm text-stone-300">Montos sin IVA · utilidad meta @pct(config('castelli.utilidad_meta'), 2)</p>
        </x-banda-resumen>
    </x-slot:banda>

    @if ($obras->isEmpty())
        <p class="text-stone-600">
            Todavía no hay obras cargadas.
            @if (Route::has('importar'))
                <a href="{{ route('importar') }}" class="font-medium text-stone-900 underline underline-offset-4">Importa el Excel</a> para verlas aquí.
            @endif
        </p>
    @else
        @if ($empresas->count() > 1)
            <x-por-empresa :empresas="$empresas" :grupo="$grupo" :actual="$actual" />
        @endif

        <h2 class="mb-3 text-lg font-semibold">Detalle por obra{{ $actual ? ' · '.$actual->nombre : '' }}</h2>
        <div tabindex="0" role="region" aria-labelledby="tabla-obras" class="overflow-x-auto rounded-lg border border-stone-200 bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            <table class="w-full text-sm">
                <caption id="tabla-obras" class="sr-only">Resumen de obras: contrato, pagos y utilidad proyectada</caption>
                <thead class="border-b-2 border-castelli-rojo bg-white text-left text-xs font-semibold uppercase tracking-wider text-castelli-carbon">
                    <tr>
                        <th scope="col" class="sticky left-0 bg-white px-4 py-3">Obra</th>
                        <th scope="col" class="px-4 py-3 text-right">Avance</th>
                        <th scope="col" class="px-4 py-3 text-right">Contrato total</th>
                        <th scope="col" class="px-4 py-3 text-right">Pagado</th>
                        <th scope="col" class="px-4 py-3 text-right">Saldo por pagar</th>
                        <th scope="col" class="px-4 py-3 text-right">Utilidad proyectada</th>
                        <th scope="col" class="px-4 py-3">Meta de utilidad</th>
                        <th scope="col" class="px-4 py-3 text-right">ODCs pendientes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 tabular-nums">
                    @foreach ($obras as ['obra' => $obra, 'r' => $r])
                        <tr class="group hover:bg-stone-50">
                            <th scope="row" class="sticky left-0 min-w-56 bg-white group-hover:bg-stone-50 px-4 py-3 text-left font-normal">
                                <a href="{{ route('obras.show', $actual ? [$obra, 'empresa' => $actual->id] : $obra) }}" class="font-medium text-stone-900 underline-offset-4 hover:underline">
                                    {{ $obra->clave }} · {{ $obra->nombre }}
                                </a>
                                <span class="block text-xs text-stone-500">{{ $obra->cliente->nombre }}</span>
                            </th>
                            <td class="px-4 py-3 text-right">
                                @pct($obra->avance_fisico, 0)
                                <span class="mt-1.5 ml-auto block h-1 w-16 overflow-hidden rounded-full bg-blue-100" aria-hidden="true">
                                    <span class="block h-full bg-blue-700" style="width: {{ min(100, max(0, $obra->avance_fisico * 100)) }}%"></span>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">@dinero($r['contrato_total'])</td>
                            <td class="px-4 py-3 text-right">@dinero($r['pagado'])</td>
                            <td class="px-4 py-3 text-right">@dinero($r['saldo'])</td>
                            <td class="px-4 py-3 text-right">
                                @dinero($r['utilidad'])
                                <span class="block whitespace-nowrap text-xs text-stone-600">@pct($r['utilidad_pct']) · @puntos($r['vs_meta']) vs meta</span>
                            </td>
                            <td class="px-4 py-3"><x-semaforo :estado="$r['semaforo']" /></td>
                            <td class="px-4 py-3 text-right">@dinero($r['odcs_pendientes'])</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t-2 border-stone-300 bg-stone-50 font-medium tabular-nums">
                    <tr>
                        <th scope="row" class="sticky left-0 bg-stone-50 px-4 py-3 text-left">{{ $actual ? 'Total '.$actual->nombre : 'Total del grupo' }}</th>
                        <td class="px-4 py-3"></td>
                        <td class="px-4 py-3 text-right">@dinero($total['contrato_total'])</td>
                        <td class="px-4 py-3 text-right">@dinero($total['pagado'])</td>
                        <td class="px-4 py-3 text-right">@dinero($total['saldo'])</td>
                        <td class="px-4 py-3 text-right">
                            @dinero($total['utilidad'])
                            <span class="block whitespace-nowrap text-xs font-normal text-stone-600">@pct($total['utilidad_pct']) · @puntos($total['vs_meta']) vs meta</span>
                        </td>
                        <td class="px-4 py-3"><x-semaforo :estado="$total['semaforo']" /></td>
                        <td class="px-4 py-3 text-right">@dinero($total['odcs_pendientes'])</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
</x-layouts.app>
