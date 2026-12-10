# Spec Delta: Pantalla "Origen de los datos de ejemplo"

Status: implemented · 10/12/2026

## Objetivo

Que quien vea la demo (dirección de Grupo Castelli) entienda en un minuto qué cifras vienen de sus
plantillas, cuáles inventamos y cuáles calcula la app, sin leer un markdown técnico.
Fuente: `datos-ejemplo/Origen de los datos de ejemplo.md` (rama `diseno/propuesta-2`, commit ea41036).

## Comportamiento nuevo

- Nueva pantalla **"Origen de los datos"** en `/datos-de-ejemplo`.
- Se llega desde el aviso amarillo ("Datos de ejemplo… **Ver de dónde salen**") y desde Importar datos.
  No va en el menú principal: es información de apoyo, y desaparece junto con el aviso cuando
  `castelli.datos_ejemplo` es `false`.
- Contenido, en lenguaje de usuario:
  1. **Lo más importante, arriba:** "Todos los montos y fechas son inventados", aunque el campo venga de una plantilla.
  2. **Tres etiquetas** con su explicación, siempre con texto (no solo color):
     - *De su plantilla* (Flujorama de obra o Estado de cuenta)
     - *Inventado para la demo*
     - *Calculado por la app*
  3. **Una sección por pantalla de la app** (Obras, Flujorama, Clientes y estado de cuenta, Órdenes de cambio,
     Parámetros), no por hoja de Excel. Cada campo con sus etiquetas y, si aplica, una nota corta
     ("se llama «Total gasto» en la plantilla").
  4. **"De sus plantillas, pero sin usar"**: los 5 campos que no entendimos, con una invitación a explicarlos.
     Útil para la reunión con el cliente.
- Mismo estilo de la rama (banda carbón con título, tablas con línea roja).

## Archivos (5)

`routes/web.php`, `resources/views/datos-ejemplo.blade.php` (nueva), `components/layouts/app.blade.php` (enlace en el aviso),
`importar.blade.php` (enlace), `tests/Feature/PantallasTest.php` (prueba nueva).

## Plan

1. Ruta `Route::view` + vista con el contenido en un arreglo dentro de la vista (sin controlador ni base de datos).
2. Enlaces desde el aviso y desde Importar.
3. Prueba: la pantalla responde, muestra el aviso de montos inventados y las 5 secciones; el enlace aparece en el aviso y no
   aparece cuando los datos ya no son de ejemplo.
4. Verificar: `php artisan test`, build, capturas en 375 y 1280 px, contraste de etiquetas; commit.

## Criterios de éxito

- Desde cualquier pantalla se llega en 1 clic (enlace en el aviso).
- Cada campo dice su origen con palabras, no solo con color.
- Las 29 pruebas actuales siguen pasando y se agrega una.

## Fuera de alcance

- Leer el markdown en tiempo real: el documento técnico se queda como está para el equipo; la pantalla es la versión para usuarios.
  Si uno cambia, hay que actualizar el otro (anotado en la vista).

## Pregunta abierta

- Rama: `diseno/propuesta-2` (decidido el 10/12/2026).
