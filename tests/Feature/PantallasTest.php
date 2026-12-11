<?php

use App\Models\Cliente;
use App\Services\ImportadorExcel;

function cargarEjemplo(): void
{
    app(ImportadorExcel::class)->importar(base_path('datos-ejemplo/Datos de ejemplo Flujorama.xlsx'));
}

it('muestra un aviso en Obras cuando no hay datos', function () {
    $this->get('/')->assertOk()->assertSee('Todavía no hay obras cargadas.');
});

it('lista las obras con sus totales y semáforo', function () {
    cargarEjemplo();

    $this->get('/')->assertOk()
        ->assertSeeInOrder(['OB-01 · Residencial Los Remedios', '$30,050,000', '$24,044,000', '$886,992', '3.0%', 'Abajo de la meta'])
        ->assertSee(route('obras.show', 'OB-01'))
        ->assertSeeInOrder(['Total del grupo', '$91,200,000', '$4,560,829', '5.0%']);
});

it('resume el grupo con la cobranza sin IVA separada del resultado de las obras', function () {
    cargarEjemplo();

    $this->get('/')->assertOk()
        ->assertSeeInOrder(['Resumen del grupo', 'Montos sin IVA'])
        ->assertSeeInOrder(['Cobranza', route('clientes.index'), 'al 30/11/2026',
            'Facturado', '$57,198,700', 'Cobrado', '$50,413,500', '88% de lo facturado', 'Por cobrar', '$6,785,200'])
        ->assertSeeInOrder(['Obras', 'No se resta de la cobranza',
            'Contrato total', '$91,200,000', 'Pagado a proveedores', '$45,980,900', 'Por pagar $27,508,400',
            'Utilidad proyectada', '5.0%', '1 de 3 obras abajo de la meta'])
        ->assertSee('Detalle por obra');
});

it('muestra el Flujorama de una obra con el bloque de totales de la plantilla', function () {
    cargarEjemplo();

    $this->get(route('obras.show', 'OB-01'))->assertOk()
        ->assertSeeInOrder(['Obra negra', 'JOSÉ MANUEL GARCÍA MONDRAGÓN', 'EXCAVACIONES', 'Subtotal Obra negra'])
        ->assertSeeInOrder(['Subtotal (costo proyectado)', 'Indirecto 3%', 'Total gasto', 'Contrato total', '$30,050,000', 'Utilidad proyectada', '$886,992'])
        ->assertSeeInOrder(['ODC-01-004', 'Pendiente'])
        ->assertSeeInOrder(['Indirectos de obra', '104.4%', '+$119,900', 'pagado 85%', 'Acabados']);
});

it('filtra las partidas sobre presupuesto (2 clics desde inicio)', function () {
    cargarEjemplo();

    $respuesta = $this->get(route('obras.show', ['OB-01', 'estatus' => 'Sobre presupuesto']))->assertOk()
        ->assertSee('Sobre presupuesto <span class="tabular-nums opacity-75">(4)</span>', false)
        ->assertSee('OBRA CIVIL ESTRUCTURA')
        ->assertSee('INSTALACIONES ELECTRICAS')
        ->assertDontSee('CANDIANI COUSINE');

    expect(substr_count($respuesta->getContent(), '>Sobre presupuesto</span>'))->toBe(4);
});

it('ignora un filtro de estatus desconocido y responde 404 si la obra no existe', function () {
    cargarEjemplo();

    $this->get(route('obras.show', ['OB-01', 'estatus' => 'otra cosa']))->assertOk()->assertSee('CANDIANI COUSINE');
    $this->get('/obras/OB-99')->assertNotFound();
});

it('lista los clientes con saldos como la hoja Clientes del Excel', function () {
    cargarEjemplo();

    $this->get(route('clientes.index'))->assertOk()
        ->assertSeeInOrder(['Desarrollos Lomas Verdes', '$29,963,264', '$28,044,856', '$1,918,408', '94%', '2 días desde factura'])
        ->assertSeeInOrder(['Familia Ortega Ruiz', '$6,937,728', '$3,468,864', '$3,468,864', '50%', '56 días desde factura'])
        ->assertSeeInOrder(['Inmobiliaria Bosques del Valle', '$29,449,500', '$26,965,940', '$2,483,560', '92%', '33 días desde factura'])
        ->assertSee('saldos al 30/11/2026');
});

it('muestra el estado de cuenta con la nota de crédito restando al saldo', function () {
    cargarEjemplo();
    $cliente = Cliente::where('nombre', 'like', 'Inmobiliaria%')->first();

    $this->get(route('clientes.show', $cliente))->assertOk()
        ->assertSeeInOrder(['Distribuidora Castelli, S.A. de C.V.', 'DCA100713MS6', 'Estado de cuenta', 'Al 30/11/2026'])
        ->assertSeeInOrder(['NC-01001', 'Bonificación por retraso', '−$120,000', '−$19,200', '−$139,200'])
        ->assertSeeInOrder(['F-01016', '$1,311,380', '—', '$0', '$1,311,380', '2 días desde factura'])
        ->assertSeeInOrder(['Totales', '$29,449,500', '$26,965,940', '$2,483,560']);
});
