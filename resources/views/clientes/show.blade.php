@php
    use App\Http\Controllers\ClientesController;
    // Membrete de la empresa del cliente; sin empresa, el de config. Lo que falte se omite: nunca se toma de otra empresa.
    $empresa = $cliente->empresa
        ? ['nombre' => $cliente->empresa->razon_social ?: $cliente->empresa->nombre, 'rfc' => $cliente->empresa->rfc, 'domicilio' => $cliente->empresa->domicilio]
        : config('castelli.empresa');
@endphp
<x-layouts.app :titulo="'Estado de cuenta · '.$cliente->nombre">
    <a href="{{ route('clientes.index') }}" class="inline-flex items-center gap-1.5 text-sm text-stone-600 underline-offset-4 hover:text-stone-900 hover:underline print:hidden"><x-icono nombre="atras" />Clientes</a>

    <article class="mt-4 overflow-hidden rounded-lg border border-stone-200 bg-white p-6 pt-0 print:border-0 print:p-0">
        <div class="-mx-6 mb-6 h-1.5 bg-linear-to-r from-castelli-naranja to-castelli-rojo print:mx-0" aria-hidden="true"></div>
        <header class="flex flex-wrap items-start justify-between gap-6 border-b border-stone-200 pb-6">
            <div>
                <img src="{{ asset('img/logo-castelli.png') }}" alt="" width="489" height="126" class="mb-3 h-10 w-auto">
                <p class="text-sm font-semibold">{{ $empresa['nombre'] }}</p>
                @if ($empresa['rfc'])<p class="text-xs text-stone-600">RFC {{ $empresa['rfc'] }}</p>@endif
                @if ($empresa['domicilio'])<p class="max-w-md text-xs text-stone-600">{{ $empresa['domicilio'] }}</p>@endif
            </div>
            <div class="text-right">
                <h1 class="text-xl font-semibold tracking-tight">Estado de cuenta</h1>
                <p class="text-sm text-stone-600">Al {{ $corte->format('d/m/Y') }}</p>
            </div>
        </header>

        <div class="mt-6 grid gap-6 sm:grid-cols-[1fr_auto]">
            <div>
                <h2 class="text-xs font-medium uppercase tracking-wide text-stone-600">Cliente</h2>
                <p class="mt-1 font-medium">{{ $cliente->nombre }}</p>
                @if ($cliente->rfc)<p class="text-sm text-stone-600">RFC {{ $cliente->rfc }}</p>@endif
                <p class="text-sm text-stone-600">
                    Contrato: {{ $cliente->obras->map(fn ($o) => $o->clave.' · '.$o->nombre)->join(', ') ?: 'sin obra asignada' }}
                </p>
            </div>
            <dl class="grid grid-cols-2 gap-x-6 gap-y-1 text-sm tabular-nums sm:text-right">
                <dt class="text-stone-600">Facturado</dt><dd>@dinero($r['facturado'])</dd>
                <dt class="text-stone-600">Cobrado</dt><dd>@dinero($r['pagado'])</dd>
                <dt class="font-semibold">Saldo insoluto</dt><dd class="font-semibold">@dinero($r['saldo'])</dd>
            </dl>
        </div>

        <h2 id="titulo-movimientos" class="mt-8 text-base font-semibold">Actividad de la cuenta</h2>
        <div tabindex="0" role="region" aria-labelledby="titulo-movimientos" class="mt-3 overflow-x-auto rounded-lg border border-stone-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">
            <table class="w-full text-sm">
                <thead class="border-b-2 border-castelli-rojo bg-white text-left text-xs font-semibold uppercase tracking-wider text-castelli-carbon">
                    <tr>
                        <th scope="col" class="px-3 py-3">Fecha</th>
                        <th scope="col" class="px-3 py-3">Tipo</th>
                        <th scope="col" class="px-3 py-3">Folio</th>
                        <th scope="col" class="px-3 py-3">Descripción</th>
                        <th scope="col" class="px-3 py-3 text-right">Importe</th>
                        <th scope="col" class="px-3 py-3 text-right">IVA</th>
                        <th scope="col" class="px-3 py-3 text-right">Total</th>
                        <th scope="col" class="px-3 py-3">Fecha de pago</th>
                        <th scope="col" class="px-3 py-3 text-right">Pago</th>
                        <th scope="col" class="px-3 py-3 text-right">Pendiente</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 tabular-nums">
                    @foreach ($cliente->movimientos as $m)
                        @php $pendiente = ClientesController::pendiente($m); @endphp
                        <tr @class(['bg-amber-50' => $pendiente > 0.5])>
                            <td class="whitespace-nowrap px-3 py-2">{{ $m->fecha->format('d/m/Y') }}</td>
                            <td class="px-3 py-2">{{ $m->tipo }}</td>
                            <th scope="row" class="whitespace-nowrap px-3 py-2 text-left font-medium">{{ $m->folio }}</th>
                            <td class="px-3 py-2">{{ $m->descripcion }}</td>
                            <td class="px-3 py-2 text-right">@dinero($m->importe)</td>
                            <td class="px-3 py-2 text-right">@dinero($m->iva)</td>
                            <td class="px-3 py-2 text-right">@dinero($m->importe + $m->iva)</td>
                            <td class="whitespace-nowrap px-3 py-2">{{ $m->fecha_pago?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-3 py-2 text-right">@dinero($m->pago)</td>
                            <td class="px-3 py-2 text-right {{ $pendiente > 0.5 ? 'font-semibold' : '' }}">
                                @dinero($pendiente)
                                @if ($pendiente > 0.5)
                                    <span class="block text-xs font-normal text-stone-600">{{ $dias = (int) $m->fecha->diffInDays($corte) }} {{ $dias === 1 ? 'día' : 'días' }} desde factura</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t-2 border-stone-300 bg-stone-50 font-semibold tabular-nums">
                    <tr>
                        <th scope="row" colspan="4" class="px-3 py-3 text-left">Totales</th>
                        <td class="px-3 py-3 text-right">@dinero($cliente->movimientos->sum('importe'))</td>
                        <td class="px-3 py-3 text-right">@dinero($cliente->movimientos->sum('iva'))</td>
                        <td class="px-3 py-3 text-right">@dinero($r['facturado'])</td>
                        <td></td>
                        <td class="px-3 py-3 text-right">@dinero($r['pagado'])</td>
                        <td class="px-3 py-3 text-right">@dinero($r['saldo'])</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </article>
</x-layouts.app>
