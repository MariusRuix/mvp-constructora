<?php

use App\Models\Obra;
use App\Services\CalculosObra;
use App\Services\ImportadorExcel;

beforeEach(fn () => app(ImportadorExcel::class)->importar(base_path('datos-ejemplo/Datos de ejemplo Flujorama.xlsx')));

function resumen(string $clave): array
{
    return app(CalculosObra::class)->resumen(Obra::with('partidas', 'ordenesCambio')->firstWhere('clave', $clave));
}

it('calcula la utilidad igual que la hoja Obras del Excel', function (string $clave, float $pct, float $utilidad, string $semaforo) {
    $r = resumen($clave);

    expect(round($r['utilidad_pct'], 4))->toBe($pct)
        ->and(abs($r['utilidad'] - $utilidad))->toBeLessThan(1)
        ->and($r['semaforo'])->toBe($semaforo);
})->with([
    'OB-01' => ['OB-01', 0.0295, 886_992, 'rojo'],
    'OB-02' => ['OB-02', 0.0575, 2_551_673, 'amarillo'],
    'OB-03' => ['OB-03', 0.0668, 1_122_164, 'amarillo'],
]);

it('suma contrato, ODCs y pagos como el Excel', function () {
    $r = resumen('OB-01');

    expect($r['odcs_cliente'])->toBe(1_550_000.0)
        ->and($r['contrato_total'])->toBe(30_050_000.0)
        ->and($r['odcs_pendientes'])->toBe(172_000.0)
        ->and($r['pagado'])->toBe(24_044_000.0)
        ->and($r['contratado'])->toBe(28_177_300.0);
});

it('clasifica las partidas por estatus como el Excel', function () {
    $calc = app(CalculosObra::class);
    $conteo = Obra::with('partidas')->get()->flatMap->partidas->countBy(fn ($p) => $calc->estatus($p));

    expect($conteo[CalculosObra::SOBRE_PRESUPUESTO])->toBe(6)
        ->and($conteo[CalculosObra::SIN_CONTRATAR])->toBe(25)
        ->and($conteo[CalculosObra::LIQUIDADO])->toBe(17);
});

it('totaliza por categoría y por grupo', function () {
    $calc = app(CalculosObra::class);
    $obras = Obra::with('partidas', 'ordenesCambio')->get();

    $categorias = $calc->porCategoria($obras->first()->partidas);
    expect($categorias)->toHaveCount(6)
        ->and($categorias->sum('pagado'))->toBe(24_044_000.0);

    $grupo = $calc->totalGrupo($obras->map(fn ($o) => $calc->resumen($o)));
    expect($grupo['contrato_total'])->toBe(91_200_000.0)
        ->and(round($grupo['utilidad_pct'], 4))->toBe(0.0500);
});

it('pone el semáforo en verde cuando se cumple la meta', function () {
    expect(app(CalculosObra::class)->semaforo(0.0701))->toBe('verde');
});
