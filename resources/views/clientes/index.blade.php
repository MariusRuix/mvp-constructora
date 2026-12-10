<x-layouts.app titulo="Clientes">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <h1 class="text-2xl font-semibold tracking-tight">Clientes</h1>
        <p class="text-sm text-stone-600">Montos con IVA · saldos al {{ $corte->format('d/m/Y') }}</p>
    </div>

    @if ($clientes->isEmpty())
        <p class="mt-6 text-stone-600">
            Todavía no hay clientes cargados.
            <a href="{{ route('importar') }}" class="font-medium text-stone-900 underline underline-offset-4">Importa el Excel</a> para verlos aquí.
        </p>
    @else
        <div tabindex="0" role="region" aria-labelledby="tabla-clientes" class="mt-6 overflow-x-auto rounded-lg border border-stone-200 bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            <table class="w-full text-sm">
                <caption id="tabla-clientes" class="sr-only">Saldos por cliente</caption>
                <thead class="bg-stone-100 text-left text-xs font-medium uppercase tracking-wide text-stone-600">
                    <tr>
                        <th scope="col" class="sticky left-0 bg-stone-100 px-4 py-3">Cliente</th>
                        <th scope="col" class="px-4 py-3 text-right">Facturado</th>
                        <th scope="col" class="px-4 py-3 text-right">Cobrado</th>
                        <th scope="col" class="px-4 py-3 text-right">Saldo insoluto</th>
                        <th scope="col" class="px-4 py-3 text-right">% cobrado</th>
                        <th scope="col" class="px-4 py-3 text-right">Factura pendiente más antigua</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 tabular-nums">
                    @foreach ($clientes as ['cliente' => $cliente, 'r' => $r])
                        <tr>
                            <th scope="row" class="sticky left-0 min-w-56 bg-white px-4 py-3 text-left font-normal">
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
                                    {{ $r['dias_pendiente'] }} {{ $r['dias_pendiente'] === 1 ? 'día' : 'días' }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.app>
