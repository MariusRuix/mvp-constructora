<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\MovimientoCliente;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class ClientesController extends Controller
{
    public function index()
    {
        $corte = $this->fechaCorte();
        $clientes = Cliente::with('obras', 'movimientos')->orderBy('nombre')->get()
            ->map(fn (Cliente $c) => ['cliente' => $c, 'r' => $this->resumen($c, $corte)]);

        return view('clientes.index', ['clientes' => $clientes, 'corte' => $corte]);
    }

    public function show(Cliente $cliente)
    {
        $corte = $this->fechaCorte();
        $cliente->load('obras', 'movimientos.obra');

        return view('clientes.show', [
            'cliente' => $cliente,
            'r' => $this->resumen($cliente, $corte),
            'corte' => $corte,
        ]);
    }

    /** Totales con IVA, como el estado de cuenta actual. */
    private function resumen(Cliente $cliente, Carbon $corte): array
    {
        $m = $cliente->movimientos;
        $facturado = $m->sum(fn ($x) => $x->importe + $x->iva);
        $pagado = $m->sum('pago');

        return [
            'facturado' => $facturado,
            'pagado' => $pagado,
            'saldo' => $facturado - $pagado,
            'cobrado_pct' => $facturado > 0 ? $pagado / $facturado : 0,
            'dias_pendiente' => $m->filter(fn ($x) => $this->pendiente($x) > 0.5)
                ->map(fn ($x) => (int) $x->fecha->diffInDays($corte))->max(),
        ];
    }

    public static function pendiente(MovimientoCliente $m): float
    {
        return $m->importe + $m->iva - $m->pago;
    }

    // La antigüedad se mide a la fecha de corte del Excel importado, no a hoy.
    private function fechaCorte(): Carbon
    {
        return Carbon::parse(Cache::get('castelli.fecha_corte') ?? today());
    }
}
