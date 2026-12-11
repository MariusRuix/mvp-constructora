<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\MovimientoCliente;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ClientesController extends Controller
{
    public function index(Request $request)
    {
        $corte = self::fechaCorte();
        $empresa = Empresa::find($request->query('empresa'));
        $clientes = Cliente::with('obras', 'movimientos.obra', 'movimientos.cliente')->orderBy('nombre')->get()
            ->map(function (Cliente $c) use ($corte, $empresa) {
                $movimientos = $empresa ? $c->movimientos->filter(fn ($m) => $m->empresaId() === $empresa->id) : $c->movimientos;

                return ['cliente' => $c, 'r' => $this->resumen($movimientos, $corte), 'n' => $movimientos->count()];
            })
            ->when($empresa, fn ($c) => $c->where('n', '>', 0)->values());

        return view('clientes.index', ['clientes' => $clientes, 'corte' => $corte, 'empresa' => $empresa]);
    }

    public function show(Cliente $cliente)
    {
        $corte = self::fechaCorte();
        $cliente->load('obras', 'movimientos.obra', 'empresa');

        return view('clientes.show', [
            'cliente' => $cliente,
            'r' => $this->resumen($cliente->movimientos, $corte),
            'corte' => $corte,
        ]);
    }

    /** Totales con IVA, como el estado de cuenta actual. */
    private function resumen(Collection $m, Carbon $corte): array
    {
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

    // La antigüedad y los saldos se miden a la fecha de corte del Excel importado, no a hoy.
    public static function fechaCorte(): Carbon
    {
        return Carbon::parse(Cache::get('castelli.fecha_corte') ?? today());
    }
}
