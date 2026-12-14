# Spec: Pantalla /alcance — Alcance del sistema por área — V1

Status: implemented · 14/12/2026 (aprobada con los supuestos tal cual)
Fuente de contenido: `Claude outputs/Alcance por area - Grupo Castelli.md` (manda sobre cualquier otro documento).
Origen: comentario del equipo: "esta bien para el alcance de los reportes de ahora. Pero necesitamos que se estime el alcance para todo el sistema, por áreas operativas. Desde comercial, operativa y soporte (cobranza y pagos)".

## Objetivo

Una página del MVP que muestre a los directivos de Castelli **el sistema completo por área**: qué procesos tiene cada área, cuáles se quedan en la herramienta que ya usan, cuáles solo se leen y cuáles se construyen, en qué etapa entra cada uno y cuánto tarda cada etapa.

**Usuario:** Dirección de Castelli en la junta (proyector o laptop), en el celular y en papel; y quien presenta.
**Éxito:** en menos de 2 minutos, un director puede decir qué se construye para su área, en qué etapa y cuántas semanas toma esa etapa, y por qué varios procesos no cuestan nada (se conservan).

## Decisiones ya tomadas (14/12/2026)

1. **Página nueva `/alcance`**, enlazada desde el menú y desde la hoja de ruta de `/plan`.
2. **El cliente ve rangos por etapa, no por módulo.** Las semanas por proceso se quedan en el documento interno.
3. **La Etapa 2 se divide en 2A y 2B**, en `/alcance`, en `/plan` y en la propuesta.
4. **Equipo:** 1 front, 1 back y QA; la IA es herramienta de los desarrolladores y no se cuenta como persona. Las semanas que se muestran son **de calendario con ese equipo**.

## Supuestos (corregir antes de aprobar)

1. **Misma bandera que `/plan`:** `castelli.mostrar_plan` controla las dos páginas (son la propuesta). Apagada: sin enlaces en el menú y 404.
2. **Sin JavaScript.** Todo el contenido se ve de una vez, agrupado por área; no hay pestañas ni filtros. Se imprime completo.
3. **Una decisión principal por proceso** (Se conserva, Se integra o Se construye). Cuando un proceso se conserva y además se lee (por ejemplo GoHighLevel), la tarjeta dice "Se conserva" y una nota corta "La plataforma lee sus datos".
4. **Sin aviso amarillo de "Datos de ejemplo"**, igual que `/plan`: la página no muestra cifras de la demo. Lleva su propia nota: "Estimación preliminar; se confirma tras el diagnóstico en sitio".
5. **Escenario por omisión: sale AddControl (A).** El escenario B se muestra como alternativa con su total.

## Contenido

Presupuesto: **máximo 25 palabras por tarjeta**. Si algo no cabe, se recorta; no se reduce la letra.

1. **Banda** (`x-banda-resumen`): título "Alcance del sistema por área · Grupo Castelli" y 4 cifras:
   - `3 áreas` · Comercial, operativa y soporte (+ Parques como línea aparte)
   - `26 procesos` · De los diagramas de AddControl y la reunión del 1/12
   - `10 sin desarrollo nuevo` · 7 se conservan y 3 solo se leen
   - `29–43 semanas` · Sistema completo con 1 front, 1 back y QA
2. **Leyenda de decisiones:** tres insignias con ícono y texto (no solo color): Se conserva · Se integra · Se construye, cada una con una línea que explica qué significa.
3. **Por área**, una sección por área con sus procesos como lista de tarjetas compactas. Cada tarjeta: nombre del proceso, herramienta de hoy, insignia de decisión, etapa (ej. "Etapa 2A") y, si aplica, la nota.
   - **Comercial** (4): prospectos y seguimiento; cotización; cierre de venta y alta de obra; tareas de jefes de área.
   - **Operativa** (11): presupuesto de obra; órdenes de cambio; contratos, destajos y estimaciones; requisiciones y órdenes de compra; almacén central; almacén de obra; gastos por comprobar; sindicatos y acarreos; nómina por obra; horas y KPIs; maquinaria de Macforza.
   - **Soporte: cobranza y pagos** (8): facturación y timbrado; cobranza y estado de cuenta; recepción de facturas de proveedores; solicitudes de pago; conciliación bancaria; conciliación obra contra Contalink; presupuesto de oficina; nómina (recibos y timbrado).
   - **Parques Industriales, línea aparte** (3): unidades y cierre de venta o renta; portal de cliente y cuotas; garantías y adecuaciones. Con la nota "Se cotiza aparte".
   - En cada área, un renglón resumen: "N se conservan · N se integran · N se construyen".
4. **Etapas y semanas:** tabla con Etapa 0, 1A + 1B, 2A, 2B, 3 y Parques; para cada una, qué resuelve en una línea, áreas que toca y semanas de calendario. 1A + 1B lleva la insignia roja "Incluida en el plan de 2 meses", como en `/plan`.
5. **Dos escenarios:** A (sale AddControl, 29–43 semanas) y B (AddControl se queda en obra, 21–30 semanas), cada uno con una línea de qué cambia.
6. **Notas al pie:** capacitación y acompañamiento suman 10–15 % por etapa; migración de AddControl, infraestructura, y usuarios y permisos se definen en la Etapa 0.

## Cambios en `/plan` (misma entrega)

- La etapa "Etapa 2 · Operación ligera de obra · 6–8 semanas" se reemplaza por dos:
  - **Etapa 2A · Control de obra** · 6–9 semanas · Opcional / siguiente fase · "Presupuesto, órdenes de cambio, contratos y estimaciones, facturas y solicitudes de pago, sin bloqueos."
  - **Etapa 2B · Compras y campo** · 6–11 semanas · Opcional / siguiente fase · "Requisiciones y compras, almacén de obra, gastos por comprobar, sindicatos, presupuesto de oficina, horas y KPIs."
  - Las dos con la nota "Según la decisión sobre AddControl". La hoja de ruta pasa de 6 a 7 etapas (las pestañas de `plan.js` se arman solas desde el HTML).
- La Etapa 3 agrega su duración: "3–6 semanas".
- Debajo de la hoja de ruta, un enlace "Ver el alcance completo por área →" a `/alcance`.

## Tech Stack y comandos

Laravel 12, Blade, Tailwind 4 (Vite), Pest. Sin dependencias nuevas.

```
npm run build
./vendor/bin/pint --dirty
php artisan test
```

## Estructura y estilo

Mismo patrón que `plan.blade.php`: `Route::view`, `abort_unless` de la bandera al inicio de la vista, contenido en arreglos dentro de la vista, `x-banda-resumen`, `x-icono`, paleta `castelli-*`, `font-display` en encabezados y cifras.

```php
// [proceso, herramienta de hoy, decisión (conserva|integra|construye), etapa, nota|null]
$areas = [
    'comercial' => ['Comercial', [
        ['Prospectos y seguimiento', 'GoHighLevel', 'conserva', 'Etapa 3', 'La plataforma lee sus datos'],
        ['Cierre de venta y alta de obra', 'AddControl / manual', 'construye', 'Etapa 3', null],
        // …
    ]],
];
```

## Archivos (7)

`routes/web.php`, `resources/views/alcance.blade.php` (nueva), `components/layouts/app.blade.php` (menú), `plan.blade.php` (etapas 2A/2B y enlace), `tests/Feature/PantallasTest.php`, `tests/Feature/LayoutTest.php`, `public/build`.
Documentos: `Propuesta Grupo Castelli - revisada.md` (Etapa 2A/2B, enlace a `/alcance`).

## Pruebas

- `/alcance` responde 200; muestra las 4 áreas, los 26 procesos, las 3 insignias y las 6 filas de etapas con sus semanas.
- La suma de procesos por decisión es 7 / 3 / 16.
- Con `mostrar_plan = false`: sin "Alcance" en el menú y `/alcance` da 404.
- `/alcance` no muestra "Datos de ejemplo".
- `/plan` muestra 7 etapas (2A y 2B en lugar de la Etapa 2) y enlaza a `/alcance`.

## Límites

- **Siempre:** los textos y cifras salen del documento de alcance; contraste AA; la decisión se entiende sin color (ícono + texto); sin desborde a 375 y 1280 px.
- **Preguntar primero:** cambiar una cifra o una decisión del documento de alcance; mostrar semanas por proceso; agregar dependencias.
- **Nunca:** cifras de la demo en `/alcance`; SVG que cruce el grid; librerías JS.

## Criterios de éxito

1. Un director encuentra su área y ve qué se construye, en qué etapa y cuánto dura esa etapa, sin desplazarse más de dos pantallas en laptop.
2. Las cifras coinciden con el documento de alcance (26 procesos, 7/3/16, rangos por etapa, 29–43 y 21–30).
3. axe (WCAG 2.1/2.2 AA) sin violaciones; zoom al 200 % sin pérdida; sin desborde a 375 y 1280 px.
4. Al imprimir: sin menú, todas las áreas visibles, las insignias se leen en blanco y negro.
5. Pruebas, build y Pint en verde; capturas `alcance_375.png` y `alcance_1280.png` en `Claude outputs`.

## Fuera de alcance (V2)

- Filtro o pestañas por área: la página cabe sin ellos; se agregan si crece.
- Semanas por proceso en pantalla (decisión del 14/12).
- Cambiar de escenario A/B con un control: se muestran los dos.
- Editar el alcance desde la app.

## Preguntas abiertas (resueltas al aprobar, con la opción por omisión)

1. "Alcance" va en el menú, después de "Plan".
2. La banda usa "10 sin desarrollo nuevo".
