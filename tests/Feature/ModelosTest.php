<?php

use App\Models\Cliente;

it('relaciona cliente, obra, partidas, órdenes de cambio y movimientos', function () {
    $cliente = Cliente::create(['nombre' => 'Cliente Uno']);
    $obra = $cliente->obras()->create([
        'clave' => 'OB-99', 'nombre' => 'Obra prueba', 'inicio' => '2026-01-05', 'contrato_cliente' => 1000,
    ]);
    $obra->partidas()->create([
        'proveedor' => 'Prov', 'tipo' => 'Subcontratista', 'categoria' => 'Obra negra', 'concepto' => 'CIMENTACION',
        'presupuesto' => 500, 'contratado' => 520, 'pagado' => 100,
    ]);
    $obra->ordenesCambio()->create([
        'folio' => 'ODC-1', 'fecha' => '2026-02-01', 'solicitante' => 'Comercial', 'concepto' => 'Cambio',
        'tipo' => 'Cliente', 'monto' => 50, 'estatus' => 'Autorizada',
    ]);
    $cliente->movimientos()->create([
        'obra_id' => $obra->id, 'fecha' => '2026-01-10', 'tipo' => 'Factura', 'folio' => 'F-1',
        'descripcion' => 'Anticipo', 'importe' => 300, 'iva' => 48,
    ]);

    $obra->refresh();
    expect($obra->cliente->nombre)->toBe('Cliente Uno')
        ->and($obra->partidas->first()->contratado)->toBe(520.0)
        ->and($obra->ordenesCambio)->toHaveCount(1)
        ->and($cliente->movimientos->first()->obra->clave)->toBe('OB-99')
        ->and($obra->inicio->format('d/m/Y'))->toBe('05/01/2026');
});
