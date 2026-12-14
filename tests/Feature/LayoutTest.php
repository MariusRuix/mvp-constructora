<?php

it('muestra el layout con el aviso de datos de ejemplo', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Datos de ejemplo')
        ->assertSee('aria-current="page"', false);
});

it('oculta el aviso cuando los datos ya no son de ejemplo', function () {
    config(['castelli.datos_ejemplo' => false]);

    $this->get('/')->assertOk()->assertDontSee('Datos de ejemplo');
});

it('explica el origen de los datos de ejemplo y se llega desde el aviso', function () {
    $this->get('/')->assertSee(route('datos-ejemplo'));

    $this->get(route('datos-ejemplo'))->assertOk()
        ->assertSee('Todos los montos y fechas son inventados')
        ->assertSeeInOrder(['Obras', 'Flujorama de cada obra', 'Órdenes de cambio', 'Clientes y estado de cuenta', 'Parámetros', 'Campos de sus plantillas que no usamos'])
        ->assertSeeInOrder(['Costo total proyectado', 'Plantilla Flujorama', 'Calculado por la app', '«Total gasto»']);
});

it('quita el enlace al origen de los datos cuando ya no son de ejemplo', function () {
    config(['castelli.datos_ejemplo' => false]);

    $this->get('/')->assertDontSee(route('datos-ejemplo'));
});

it('muestra Plan en el menú solo con la bandera encendida', function () {
    $this->get('/')->assertSee('href="'.route('plan').'"', false);

    config(['castelli.mostrar_plan' => false]);
    $this->get('/')->assertDontSee('href="'.route('plan').'"', false);
    $this->get('/plan')->assertNotFound();
});

it('oculta el aviso de datos de ejemplo solo en /plan', function () {
    $this->get('/plan')->assertOk()->assertDontSee('Datos de ejemplo.');
    $this->get('/')->assertOk()->assertSee('Datos de ejemplo.');
});

it('muestra Alcance en el menú solo con la bandera encendida', function () {
    $this->get('/')->assertSee('href="'.route('alcance').'"', false);

    config(['castelli.mostrar_plan' => false]);
    $this->get('/')->assertDontSee('href="'.route('alcance').'"', false);
    $this->get('/alcance')->assertNotFound();
});

it('oculta el aviso de datos de ejemplo en /alcance', function () {
    $this->get('/alcance')->assertOk()->assertDontSee('Datos de ejemplo.');
});
