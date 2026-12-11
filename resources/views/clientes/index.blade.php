@use('App\Support\Formato')
<x-layouts.app titulo="Clientes">
    @php $facturado = $clientes->sum('r.facturado'); $cobrado = $clientes->sum('r.pagado'); @endphp
    <x-slot:banda>
        <x-banda-resumen :titulo="$empresa ? 'Clientes · '.$empresa->nombre : 'Clientes'" :cifras="$clientes->isEmpty() ? [] : [
            ['Facturado', Formato::dinero($facturado)],
            ['Cobrado', Formato::dinero($cobrado), Formato::pct($facturado > 0 ? $cobrado / $facturado : 0, 0).' de lo facturado'],
            ['Saldo insoluto', Formato::dinero($clientes->sum('r.saldo'))],
        ]">
            @if ($empresa)
                <x-slot:antes>
                    <a href="{{ route('clientes.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-sm text-stone-300 underline-offset-4 hover:text-white hover:underline"><x-icono nombre="atras" />Todos los clientes</a>
                </x-slot:antes>
            @endif
            <p class="text-sm text-stone-300">Montos con IVA · saldos al {{ $corte->format('d/m/Y') }}</p>
        </x-banda-resumen>
    </x-slot:banda>

    @if ($clientes->isEmpty())
        <p class="text-stone-600">
            Todavía no hay clientes cargados.
            <a href="{{ route('importar') }}" class="font-medium text-stone-900 underline underline-offset-4">Importa el Excel</a> para verlos aquí.
        </p>
    @else
        <div tabindex="0" role="region" aria-labelledby="tabla-clientes" class="overflow-x-auto rounded-lg border border-stone-200 bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            <table class="w-full text-sm">
                <caption id="tabla-clientes" class="sr-only">Saldos por cliente</caption>
                <thead class="border-b-2 border-castelli-rojo bg-white text-left text-xs font-semibold uppercase tracking-wider text-castelli-carbon">
                    <tr>
                        <th scope="col" class="sticky left-0 bg-white px-4 py-3">Cliente</th>
                        <th scope="col" class="px-4 py-3 text-right">Facturado</th>
                        <th scope="col" class="px-4 py-3 text-right">Cobrado</th>
                        <th scope="col" class="px-4 py-3 text-right">Saldo insoluto</th>
                        <th scope="col" class="px-4 py-3 text-right">% cobrado</th>
                        <th scope="col" class="px-4 py-3 text-right">Factura pendiente más antigua</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 tabular-nums">
                    @foreach ($clientes as ['cliente' => $cliente, 'r' => $r])
                        <tr class="group hover:bg-stone-50">
                            <th scope="row" class="sticky left-0 min-w-56 bg-white group-hover:bg-stone-50 px-4 py-3 text-left font-normal">
                                <a href="{{ route('clientes.show', $cliente) }}" class="font-medium text-stone-900 underline-offset-4 hover:underline">{{ $cliente->nombre }}</a>
                                <span class="block text-xs text-stone-500">{{ $cliente->obras->map(fn ($o) => $o->clave.' · '.$o->nombre)->join(', ') }}</span>
                            </th>
                            <td class="px-4 py-3 text-right">@dinero($r['facturado'])</td>
                            <td class="px-4 py-3 text-right">@dinero($r['pagado'])</td>
                            <td class="px-4 py-3 text-right font-medium">@dinero($r['saldo'])</td>
                            <td class="px-4 py-3 text-right">@pct($r['cobrado_pct'], 0)</td>
                            <td class="px-4 py-3 text-right">
                                @if ($r['dias_pendiente'] === null)
                                    Sin pendientes
                                @else
                                    {{ $r['dias_pendiente'] }} {{ $r['dias_pendiente'] === 1 ? 'día' : 'días' }} desde factura
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.app>
