<?php

use App\Models\Cliente;
use App\Models\Empresa;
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

it('desglosa el resumen por empresa y la suma cuadra con el grupo', function () {
    cargarEjemplo();

    $this->get('/')->assertOk()
        ->assertSeeInOrder(['Por empresa', 'Cobranza', 'Obras', 'Empresa', 'Facturado'])
        ->assertSeeInOrder(['Distribuidora Castelli', '1 obra', '$25,387,500', '$23,246,500', '$2,141,000', '$30,050,000', '$24,044,000', '3.0%', 'Abajo de la meta'])
        ->assertSeeInOrder(['Notabilia', '2 obras', '$31,811,200', '$27,167,000', '$4,644,200', '$61,150,000', '$21,936,900', '6.0%', 'Cerca de la meta'])
        ->assertSeeInOrder(['Total del grupo', '$57,198,700', '$50,413,500', '$6,785,200', '$91,200,000', '$45,980,900', '5.0%']);
});

it('baja a las obras de una empresa en un clic, con su propio resumen', function () {
    cargarEjemplo();
    $notabilia = Empresa::firstWhere('nombre', 'Notabilia');

    $this->get('/')->assertSee(route('obras.index', ['empresa' => $notabilia->id]));

    $this->get(route('obras.index', ['empresa' => $notabilia->id]))->assertOk()
        ->assertSeeInOrder(['Todo el grupo', 'Notabilia', 'Cobranza', route('clientes.index', ['empresa' => $notabilia->id])])
        ->assertSeeInOrder(['Facturado', '$31,811,200', 'Contrato total', '$61,150,000', '0 de 2 obras abajo de la meta'])
        ->assertSeeInOrder(['Detalle por obra · Notabilia', 'OB-02', 'OB-03', 'Total Notabilia'])
        ->assertDontSee('OB-01 · Residencial Los Remedios');
});

it('ignora una empresa que no existe y muestra todo el grupo', function () {
    cargarEjemplo();

    $this->get('/?empresa=999')->assertOk()->assertSee('Resumen del grupo')->assertSee('OB-01 · Residencial Los Remedios');
});

it('filtra los clientes por empresa', function () {
    cargarEjemplo();
    $notabilia = Empresa::firstWhere('nombre', 'Notabilia');

    $this->get(route('clientes.index', ['empresa' => $notabilia->id]))->assertOk()
        ->assertSeeInOrder(['Todos los clientes', 'Clientes · Notabilia'])
        ->assertSee('Desarrollos Lomas Verdes')
        ->assertSee('Familia Ortega Ruiz')
        ->assertDontSee('Inmobiliaria Bosques del Valle');
});

it('usa el membrete de la empresa del cliente y no rellena con datos de otra', function () {
    cargarEjemplo();
    $ortega = Cliente::where('nombre', 'like', 'Familia Ortega%')->first();
    $bosques = Cliente::where('nombre', 'like', 'Inmobiliaria%')->first();

    $this->get(route('clientes.show', $ortega))->assertOk()
        ->assertSeeInOrder(['Notabilia', 'Estado de cuenta'])
        ->assertDontSee('DCA100713MS6')
        ->assertDontSee('Calzada de los Remedios');

    $this->get(route('clientes.show', $bosques))->assertOk()
        ->assertSeeInOrder(['Distribuidora Castelli, S.A. de C.V.', 'RFC DCA100713MS6', 'Calzada de los Remedios']);
});

it('conserva la empresa al entrar a una obra y al regresar', function () {
    cargarEjemplo();
    $notabilia = Empresa::firstWhere('nombre', 'Notabilia');
    $conEmpresa = route('obras.show', ['OB-02', 'empresa' => $notabilia->id]);

    $this->get(route('obras.index', ['empresa' => $notabilia->id]))->assertSee($conEmpresa);

    $this->get($conEmpresa)->assertOk()
        ->assertSee(route('obras.index', ['empresa' => $notabilia->id]))
        ->assertSee('Obras de Notabilia')
        ->assertSee(route('obras.show', ['OB-02', 'estatus' => 'Sobre presupuesto', 'empresa' => $notabilia->id]));

    // Sin empresa, o con una que no es la de la obra, el regreso va a todo el grupo.
    $this->get(route('obras.show', ['OB-01', 'empresa' => $notabilia->id]))->assertOk()
        ->assertDontSee('Obras de Notabilia')
        ->assertSee('href="'.route('obras.index').'"', false);
});

it('menciona la hoja Empresas opcional en la ayuda de importar', function () {
    $this->get(route('importar'))->assertOk()->assertSee('La hoja Empresas es opcional');
});

it('explica en Origen de los datos la cobranza del resumen del grupo', function () {
    $this->get(route('datos-ejemplo'))->assertOk()
        ->assertSeeInOrder(['Facturado, cobrado y por cobrar del grupo', 'Calculado por la app', 'No se resta del resultado de las obras.']);
});

it('muestra el plan con las 7 etapas, el aviso de los 2 meses y los enlaces a la demo', function () {
    $this->get(route('plan'))->assertOk()
        ->assertSeeInOrder(['Plan de implementación · Torre de Control Grupo Castelli', '8 semanas', '5 fuentes', '≥ 95 %', '0 bloqueos'])
        ->assertSeeInOrder(['Hoy · Demo MVP', 'Etapa 0 · Diagnóstico en sitio', 'Etapa 1A · Datos reales y vista ejecutiva',
            'Etapa 1B · Costos completos y conciliación', 'Etapa 2A · Control de obra', 'Etapa 2B · Compras y campo', 'Etapa 3 · Expansión'])
        ->assertSeeInOrder(['6–9 semanas', '6–11 semanas', '3–6 semanas'])
        ->assertSee('href="'.route('alcance').'"', false)
        ->assertDontSee('6–8 semanas')
        ->assertSee('Qué cubre el plan de 2 meses:')
        ->assertSee('No incluye rehacer AddControl ni Parques Industriales.')
        ->assertSee('href="'.url('/').'"', false)
        ->assertSee('href="'.url('/obras/OB-01').'"', false)
        ->assertSee('href="'.url('/clientes').'"', false)
        ->assertSee('type="checkbox"', false)
        ->assertSeeInOrder(["Si el 7.01\u{00A0}% es la meta o un valor fijo de la plantilla", 'Supuesto por confirmar:', "7.01\u{00A0}% como meta del semáforo"]);
});

it('muestra el alcance por área con sus procesos, decisiones y etapas', function () {
    $respuesta = $this->get(route('alcance'))->assertOk()
        ->assertSeeInOrder(['Alcance del sistema por área · Grupo Castelli', '3 áreas', '26 procesos', '10 procesos', '29–43 semanas'])
        ->assertSeeInOrder(['Comercial', 'Operativa (obra)', 'Soporte: cobranza y pagos', 'Parques Industriales'])
        ->assertSeeInOrder(['Etapa 0 · Diagnóstico en sitio', 'Etapas 1A + 1B · Reportes reales', 'Etapa 2A · Control de obra',
            'Etapa 2B · Compras y campo', 'Etapa 3 · Comercial y expansión', 'Parques Industriales'])
        ->assertSee('1 se conserva · 1 se integra · 9 se construyen')
        ->assertSee('21–30 semanas');

    // Una insignia por proceso (7 / 3 / 16) más la de la leyenda.
    $html = $respuesta->getContent();
    expect(substr_count($html, 'Se conserva</span>'))->toBe(8)
        ->and(substr_count($html, 'Se integra</span>'))->toBe(4)
        ->and(substr_count($html, 'Se construye</span>'))->toBe(17);
});
