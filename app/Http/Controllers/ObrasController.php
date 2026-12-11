<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\MovimientoCliente;
use App\Models\Obra;
use App\Services\CalculosObra;
use Illuminate\Http\Request;

class ObrasController extends Controller
{
    public function __construct(private CalculosObra $calculos) {}

    public function index(Request $request)
    {
        $obras = Obra::with('cliente', 'partidas', 'ordenesCambio')->orderBy('clave')->get()
            ->map(fn (Obra $o) => ['obra' => $o, 'r' => $this->calculos->resumen($o)]);
        $movimientos = MovimientoCliente::with('obra', 'cliente')->get();

        $grupo = ['total' => $this->calculos->totalGrupo($obras->pluck('r')), 'cobranza' => $this->calculos->cobranza($movimientos)];
        $empresas = Empresa::orderBy('nombre')->get()
            ->map(function (Empresa $e) use ($obras, $movimientos) {
                $suyas = $obras->where('obra.empresa_id', $e->id);

                return [
                    'empresa' => $e,
                    'obras' => $suyas->count(),
                    'abajo' => $suyas->where('r.semaforo', 'rojo')->count(),
                    'total' => $this->calculos->totalGrupo($suyas->pluck('r')),
                    'cobranza' => $this->calculos->cobranza($movimientos->filter(fn ($m) => $m->empresaId() === $e->id)),
                ];
            })
            ->filter(fn ($e) => $e['obras'] > 0 || $e['cobranza']['facturado'] != 0)
            ->values();

        $actual = $empresas->firstWhere('empresa.id', (int) $request->query('empresa'));

        return view('obras.index', [
            'obras' => $actual ? $obras->where('obra.empresa_id', $actual['empresa']->id)->values() : $obras,
            'total' => ($actual ?? $grupo)['total'],
            'cobranza' => ($actual ?? $grupo)['cobranza'],
            'grupo' => $grupo,
            'empresas' => $empresas,
            'actual' => $actual['empresa'] ?? null,
            'corte' => ClientesController::fechaCorte(),
        ]);
    }

    public function show(Obra $obra, Request $request)
    {
        $obra->load('cliente', 'empresa', 'partidas', 'ordenesCambio');
        // Si se llegó desde una empresa filtrada, el regreso y los filtros la conservan.
        $empresa = (int) $request->query('empresa') === $obra->empresa_id ? $obra->empresa : null;
        $estatus = $obra->partidas->mapWithKeys(fn ($p) => [$p->id => $this->calculos->estatus($p)]);
        $filtro = in_array($request->query('estatus'), CalculosObra::ESTATUS, true) ? $request->query('estatus') : null;
        $visibles = $filtro ? $obra->partidas->filter(fn ($p) => $estatus[$p->id] === $filtro) : $obra->partidas;

        return view('obras.show', [
            'obra' => $obra,
            'empresa' => $empresa,
            'r' => $this->calculos->resumen($obra),
            'estatus' => $estatus,
            'conteo' => $estatus->countBy(),
            'filtro' => $filtro,
            'grupos' => $visibles->groupBy('categoria'),
            'categorias' => $this->calculos->porCategoria($obra->partidas),
        ]);
    }
}
