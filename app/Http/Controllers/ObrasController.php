<?php

namespace App\Http\Controllers;

use App\Models\MovimientoCliente;
use App\Models\Obra;
use App\Services\CalculosObra;
use Illuminate\Http\Request;

class ObrasController extends Controller
{
    public function __construct(private CalculosObra $calculos) {}

    public function index()
    {
        $obras = Obra::with('cliente', 'partidas', 'ordenesCambio')->orderBy('clave')->get()
            ->map(fn (Obra $o) => ['obra' => $o, 'r' => $this->calculos->resumen($o)]);

        // Cobranza sin IVA, en la misma base que las obras.
        // shortcut: lo cobrado se desglosa con la tasa general; cambiar si hay facturas con otra tasa de IVA.
        $facturado = (float) MovimientoCliente::sum('importe');
        $cobrado = MovimientoCliente::sum('pago') / (1 + config('castelli.iva'));

        return view('obras.index', [
            'obras' => $obras,
            'total' => $this->calculos->totalGrupo($obras->pluck('r')),
            'cobranza' => ['facturado' => $facturado, 'cobrado' => $cobrado, 'por_cobrar' => $facturado - $cobrado],
            'corte' => ClientesController::fechaCorte(),
        ]);
    }

    public function show(Obra $obra, Request $request)
    {
        $obra->load('cliente', 'partidas', 'ordenesCambio');
        $estatus = $obra->partidas->mapWithKeys(fn ($p) => [$p->id => $this->calculos->estatus($p)]);
        $filtro = in_array($request->query('estatus'), CalculosObra::ESTATUS, true) ? $request->query('estatus') : null;
        $visibles = $filtro ? $obra->partidas->filter(fn ($p) => $estatus[$p->id] === $filtro) : $obra->partidas;

        return view('obras.show', [
            'obra' => $obra,
            'r' => $this->calculos->resumen($obra),
            'estatus' => $estatus,
            'conteo' => $estatus->countBy(),
            'filtro' => $filtro,
            'grupos' => $visibles->groupBy('categoria'),
            'categorias' => $this->calculos->porCategoria($obra->partidas),
        ]);
    }
}
