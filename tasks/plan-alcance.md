# Plan de implementación: pantalla /alcance

Spec de origen: `spec/SPEC-alcance.md` (aprobada el 14/12/2026)
Proyecto: `C:\laragon\www\grupocastelli` · rama `master` · último commit `22b19c9`
Tareas: en este archivo. No se toca `tasks/todo.md`, que conserva sus revisiones pendientes de la Fase 4.

## Resumen

Una vista Blade sin controlador ni JavaScript, con el contenido en arreglos, siguiendo el patrón de `/plan`. Se construye por rebanadas: primero la ruta, el menú y la bandera con una banda mínima; luego cada sección; después el ajuste de `/plan` (2A/2B y enlace); al final, revisiones y documentos.

## Decisiones de arquitectura

- **Sin controlador:** `Route::view('/alcance', 'alcance')` y `abort_unless(config('castelli.mostrar_plan'), 404)` al inicio de la vista, como `/plan`.
- **Sin JS:** todo visible y agrupado por área; imprime completo sin reglas especiales de paneles.
- **Conteos calculados en la vista** (por decisión y por área) a partir del arreglo, no escritos a mano, para que la banda y los resúmenes no se desfasen del contenido. Una prueba fija los totales 26 y 7/3/16.
- **Insignias de decisión** con ícono `x-icono` + texto; los colores solo refuerzan (contraste AA, legibles en blanco y negro).
- **Commits:** cuando lo pidas, como Marius Ruix, sin coautoría, archivos por nombre. El push lo haces tú desde la terminal de Laragon (este entorno no puede).

## Tareas

### Fase 1: Base

- [x] **Tarea 1: Ruta, menú, bandera y banda.**
  - Hace: ruta `/alcance`; "Alcance" en el menú después de "Plan" (solo con la bandera); `alcance.blade.php` con la banda de 4 cifras, sin aviso de datos de ejemplo.
  - Acepta: 200 con la bandera y 404 sin ella; menú con y sin "Alcance"; sin "Datos de ejemplo".
  - Verifica: pruebas nuevas en `PantallasTest` y `LayoutTest`; `php artisan test`.
  - Archivos: `routes/web.php`, `layouts/app.blade.php`, `alcance.blade.php`, 2 pruebas. · **M**

### Fase 2: Contenido

- [x] **Tarea 2: Leyenda y procesos por área.**
  - Hace: leyenda de las 3 decisiones; 4 secciones (Comercial, Operativa, Soporte, Parques) con tarjetas compactas: proceso, herramienta de hoy, insignia, etapa y nota; renglón "N se conservan · N se integran · N se construyen" por área.
  - Acepta: 26 procesos; totales 7/3/16 calculados del arreglo; textos ≤ 25 palabras por tarjeta; sin desborde a 375 px.
  - Verifica: prueba de los 26 procesos y los totales; captura rápida 375 y 1280.
  - Archivos: `alcance.blade.php`, `PantallasTest.php`, quizá `icono.blade.php` (si falta un ícono para "se integra"). · **M**

- [x] **Tarea 3: Etapas, escenarios y notas.**
  - Hace: tabla de 6 filas (0, 1A + 1B, 2A, 2B, 3, Parques) con qué resuelve, áreas y semanas de calendario; insignia roja en 1A + 1B; escenarios A (29–43) y B (21–30); notas al pie (capacitación 10–15 %, migración, infraestructura, permisos) y "Estimación preliminar".
  - Acepta: cifras iguales al documento de alcance; la tabla se lee en móvil (se apila o desplaza dentro de su contenedor, sin desbordar la página).
  - Verifica: prueba de las 6 filas con sus semanas.
  - Archivos: `alcance.blade.php`, `PantallasTest.php`. · **S**

### Punto de control 1: `/alcance` completa en 375 y 1280 px; revisión contigo

### Fase 3: `/plan` y documentos

- [x] **Tarea 4: Etapas 2A y 2B en `/plan` y enlace a `/alcance`.**
  - Hace: reemplaza la Etapa 2 por 2A (6–9 semanas) y 2B (6–11 semanas) con sus detalles; Etapa 3 con "3–6 semanas"; enlace "Ver el alcance completo por área →" bajo la hoja de ruta.
  - Acepta: 7 etapas; pestañas de `plan.js` funcionan con 7 (←/→, Inicio, Fin); detalles ≤ 40 palabras.
  - Verifica: prueba actualizada de `/plan` (7 etapas y enlace); Playwright con teclado en las pestañas.
  - Archivos: `plan.blade.php`, `PantallasTest.php`. · **S**

- [x] **Tarea 5: Propuesta revisada.**
  - Hace: en `Propuesta Grupo Castelli - revisada.md`, la Etapa 2 pasa a 2A/2B con semanas de calendario; se agrega el resumen del alcance por área (escenarios A y B) y `/alcance` en el guion y en el estado del MVP.
  - Archivos: el md en `Claude outputs`. · **S**

### Fase 4: Revisiones y cierre

- [x] **Tarea 6: Pulido y revisiones.**
  - Hace: impeccable (polish), design:accessibility-review (axe WCAG 2.1/2.2 AA, teclado, zoom 200 %, impresión) y design:ux-copy en los rótulos propios.
  - Acepta: axe sin violaciones en `/alcance` y `/plan`; sin desborde; la impresión trae todas las áreas sin menú.
  - Archivos: `alcance.blade.php` y lo que salga. · **S**

- [x] **Tarea 7: Cierre.**
  - Hace: `npm run build` (en Laragon o en mi copia, revisando `public/build`), `pint --dirty`, `php artisan test`; capturas `alcance_375.png` y `alcance_1280.png` en `Claude outputs`; spec en "implemented".
  - Archivos: `public/build`, capturas, `spec/SPEC-alcance.md`. · **S**

### Punto de control final: criterios de éxito de la spec; revisión contigo y, si lo pides, commit

## Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Clases de Tailwind nuevas que no están en `public/build` | Medio | Reusar las clases de `/plan`; si hace falta una nueva, compilar y revisar `public/build` antes del commit |
| La tabla de etapas desborda en móvil | Medio | En móvil se muestra como lista de tarjetas en lugar de tabla |
| 26 tarjetas hacen la página larga | Bajo | Tarjetas compactas en rejilla de 2–3 columnas en escritorio; resumen por área arriba de cada sección |
| En este entorno no hay PHP en tu VM | Bajo | Pruebas y capturas en mi copia del repositorio con PHP 8.3; los archivos se escriben en tu carpeta |

## Preguntas abiertas

Ninguna. Las dos de la spec se resolvieron con la opción por omisión.
