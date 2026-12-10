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
