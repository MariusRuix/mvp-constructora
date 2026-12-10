<x-layouts.app titulo="Obras">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <h1 class="text-2xl font-semibold tracking-tight">Obras</h1>
        <p class="text-sm text-stone-600">Montos sin IVA · utilidad meta @pct(config('castelli.utilidad_meta'), 2)</p>
    </div>

    @if ($obras->isEmpty())
        <p class="mt-6 text-stone-600">
            Todavía no hay obras cargadas.
            @if (Route::has('importar'))
                <a href="{{ route('importar') }}" class="font-medium text-stone-900 underline underline-offset-4">Importa el Excel</a> para verlas aquí.
            @endif
        </p>
    @else
        <div tabindex="0" role="region" aria-labelledby="tabla-obras" class="mt-6 overflow-x-auto rounded-lg border border-stone-200 bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            <table class="w-full text-sm">
                <caption id="tabla-obras" class="sr-only">Resumen de obras: contrato, pagos y utilidad proyectada</caption>
                <thead class="bg-stone-100 text-left text-xs font-medium uppercase tracking-wide text-stone-600">
                    <tr>
                        <th scope="col" class="sticky left-0 bg-stone-100 px-4 py-3">Obra</th>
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
                        <tr>
                            <th scope="row" class="sticky left-0 min-w-56 bg-white px-4 py-3 text-left font-normal">
                                <a href="{{ route('obras.show', $obra) }}" class="font-medium text-stone-900 underline-offset-4 hover:underline">
                                    {{ $obra->clave }} · {{ $obra->nombre }}
                                </a>
                                <span class="block text-xs text-stone-500">{{ $obra->cliente->nombre }}</span>
                            </th>
                            <td class="px-4 py-3 text-right">@pct($obra->avance_fisico, 0)</td>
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
                        <th scope="row" class="sticky left-0 bg-stone-50 px-4 py-3 text-left">Total del grupo</th>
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
