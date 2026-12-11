@props(['empresas', 'grupo', 'actual' => null])
@use('App\Support\Formato')
{{-- Una fila por empresa con los mismos dos bloques del resumen: cobranza y obras, separados por una línea. --}}
<section aria-labelledby="titulo-por-empresa" class="mb-10">
    <h2 id="titulo-por-empresa" class="mb-3 text-lg font-semibold">Por empresa</h2>
    <div tabindex="0" role="region" aria-labelledby="caption-por-empresa" class="overflow-x-auto rounded-lg border border-stone-200 bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
        <table class="w-full text-sm">
            <caption id="caption-por-empresa" class="sr-only">Tabla de cobranza y resultado de obras por empresa. Montos sin IVA.</caption>
            <thead class="bg-white text-left text-xs font-semibold uppercase tracking-wider text-castelli-carbon">
                <tr>
                    <td class="sticky left-0 bg-white"></td>
                    <th scope="colgroup" colspan="3" class="px-4 pt-3 text-center text-stone-600">Cobranza</th>
                    <th scope="colgroup" colspan="4" class="border-l border-stone-200 px-4 pt-3 text-center text-stone-600">Obras</th>
                </tr>
                <tr class="border-b-2 border-castelli-rojo">
                    <th scope="col" class="sticky left-0 bg-white px-4 py-3">Empresa</th>
                    <th scope="col" class="px-4 py-3 text-right">Facturado</th>
                    <th scope="col" class="px-4 py-3 text-right">Cobrado</th>
                    <th scope="col" class="px-4 py-3 text-right">Por cobrar</th>
                    <th scope="col" class="border-l border-stone-200 px-4 py-3 text-right">Contrato total</th>
                    <th scope="col" class="px-4 py-3 text-right">Pagado</th>
                    <th scope="col" class="px-4 py-3 text-right">Utilidad proyectada</th>
                    <th scope="col" class="px-4 py-3">Meta de utilidad</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200 tabular-nums">
                @foreach ($empresas as $e)
                    @php $elegida = $actual?->is($e['empresa']); @endphp
                    <tr @class(['group', 'bg-castelli-gris' => $elegida, 'hover:bg-stone-50' => ! $elegida])>
                        <th scope="row" @class(['sticky left-0 min-w-48 px-4 py-3 text-left font-normal', 'bg-castelli-gris' => $elegida, 'bg-white group-hover:bg-stone-50' => ! $elegida])>
                            <a href="{{ route('obras.index', ['empresa' => $e['empresa']->id]) }}" @if ($elegida) aria-current="page" @endif
                               class="font-medium text-stone-900 underline-offset-4 hover:underline aria-[current=page]:underline">{{ $e['empresa']->nombre }}</a>
                            <span class="block text-xs text-stone-600">{{ $e['obras'] }} {{ $e['obras'] === 1 ? 'obra' : 'obras' }}</span>
                        </th>
                        <td class="px-4 py-3 text-right">@dinero($e['cobranza']['facturado'])</td>
                        <td class="px-4 py-3 text-right">@dinero($e['cobranza']['cobrado'])</td>
                        <td class="px-4 py-3 text-right">@dinero($e['cobranza']['por_cobrar'])</td>
                        <td class="border-l border-stone-200 px-4 py-3 text-right">@dinero($e['total']['contrato_total'])</td>
                        <td class="px-4 py-3 text-right">@dinero($e['total']['pagado'])</td>
                        @if ($e['obras'] > 0)
                            <td class="px-4 py-3 text-right">
                                @pct($e['total']['utilidad_pct'])
                                <span class="block whitespace-nowrap text-xs text-stone-600">@puntos($e['total']['vs_meta']) vs meta</span>
                            </td>
                            <td class="px-4 py-3"><x-semaforo :estado="$e['total']['semaforo']" /></td>
                        @else
                            <td class="px-4 py-3 text-right text-stone-500">—</td>
                            <td class="px-4 py-3 text-stone-500">Sin obras</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="border-t-2 border-stone-300 bg-stone-50 font-medium tabular-nums">
                <tr>
                    <th scope="row" class="sticky left-0 bg-stone-50 px-4 py-3 text-left">
                        @if ($actual)
                            <a href="{{ route('obras.index') }}" class="underline-offset-4 hover:underline">Total del grupo</a>
                        @else
                            Total del grupo
                        @endif
                    </th>
                    <td class="px-4 py-3 text-right">@dinero($grupo['cobranza']['facturado'])</td>
                    <td class="px-4 py-3 text-right">@dinero($grupo['cobranza']['cobrado'])</td>
                    <td class="px-4 py-3 text-right">@dinero($grupo['cobranza']['por_cobrar'])</td>
                    <td class="border-l border-stone-200 px-4 py-3 text-right">@dinero($grupo['total']['contrato_total'])</td>
                    <td class="px-4 py-3 text-right">@dinero($grupo['total']['pagado'])</td>
                    <td class="px-4 py-3 text-right">
                        @pct($grupo['total']['utilidad_pct'])
                        <span class="block whitespace-nowrap text-xs font-normal text-stone-600">@puntos($grupo['total']['vs_meta']) vs meta</span>
                    </td>
                    <td class="px-4 py-3"><x-semaforo :estado="$grupo['total']['semaforo']" /></td>
                </tr>
            </tfoot>
        </table>
    </div>
</section>
