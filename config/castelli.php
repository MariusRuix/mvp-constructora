<?php

// Supuestos de negocio tomados de la plantilla del Flujorama (ver spec, "Preguntas abiertas").
return [
    'iva' => 0.16,
    'indirecto' => 0.03,
    'utilidad_meta' => 0.0701,

    // Semáforo: amarillo hasta esta distancia por debajo de la meta, rojo más abajo.
    'tolerancia_amarillo' => 0.02,

    // Muestra el aviso "Datos de ejemplo" mientras la fuente sea el Excel de demo.
    'datos_ejemplo' => env('CASTELLI_DATOS_EJEMPLO', true),

    // Encabezado del estado de cuenta (tomado de la plantilla ESTADO DE CTA).
    'empresa' => [
        'nombre' => 'Distribuidora Castelli, S.A. de C.V.',
        'rfc' => 'DCA100713MS6',
        'domicilio' => 'Calzada de los Remedios 37B, Col. Bosque de los Remedios, Naucalpan de Juárez, Estado de México, C.P. 53030',
    ],
];
