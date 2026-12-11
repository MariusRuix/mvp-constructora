# Tareas: Demo MVP — Reportes de Dirección

Plan: `tasks/plan.md` · Spec: `spec/SPEC-demo-flujorama.md`
Definición de terminado para cada tarea: `php artisan test` en verde, `./vendor/bin/pint --dirty` limpio (los archivos de fábrica de Laravel no se tocan) y `npm run build` sin errores.

Avance: tareas 1–12 terminadas el 09/12/2026 (28 pruebas). Pendiente: revisión final contigo.

---

## Tarea 1: Proyecto Laravel + Tailwind + SQLite + Pest, con layout y banner

**Descripción:** Crear el proyecto Laravel 12 en `C:\laragon\www\grupocastelli` (conservando `spec/` y `datos-ejemplo/`),
con SQLite, Tailwind vía Vite, Pest y `config/castelli.php` (indirecto 0.03, utilidad_meta 0.0701, iva 0.16).
Layout base con navegación (Obras, Clientes, Importar) y el banner fijo "Datos de ejemplo".

**Criterios de aceptación:**
- [x] Antes de crear nada, verificar PHP ≥ 8.2, la extensión `pdo_sqlite` y Node ≥ 20 (PHP y SQLite confirmados por la instalación; Node en Laragon sin confirmar)
- [x] `composer run dev` abre una página con el layout y el banner (probado en el espacio de trabajo de Claude; falta verlo en Laragon)
- [x] `.gitignore` excluye `database/database.sqlite`

**Verificación:** `php artisan test` en verde · `npm run build` · revisión manual en el navegador

**Dependencias:** ninguna

**Archivos:** `.env.example`, `config/castelli.php`, `resources/views/layouts/app.blade.php`, `resources/css/app.css`, `routes/web.php`

**Tamaño:** M

---

## Tarea 2: Esquema de datos y modelos

**Descripción:** Una migración con las 5 tablas de la spec (obras, partidas, ordenes_cambio, clientes,
movimientos_cliente) y sus modelos con relaciones y casts (fechas, `decimal:2`).

**Criterios de aceptación:**
- [x] `php artisan migrate:fresh` crea las 5 tablas en SQLite
- [x] Relaciones: Obra→partidas, Obra→ordenesCambio, Obra→cliente, Cliente→movimientos, Cliente→obras
- [x] La migración no usa nada específico de SQLite

**Verificación:** `php artisan migrate:fresh` · una prueba que crea una obra con una partida y las relaciona

**Dependencias:** 1

**Archivos:** `database/migrations/xxxx_create_demo_tables.php`, `app/Models/{Obra,Partida,OrdenCambio,Cliente,MovimientoCliente}.php`

**Tamaño:** M

---

## Tarea 3: Importador de Excel y comando `demo:importar`

**Descripción:** `ImportadorExcel` lee las hojas Obras, Flujorama, Ordenes de cambio, Clientes y
Movimientos clientes (solo las columnas capturadas) y reemplaza los datos dentro de una transacción.
Comando `php artisan demo:importar {archivo}`. Agrega la dependencia `phpoffice/phpspreadsheet`.

**Criterios de aceptación:**
- [x] Con el Excel de ejemplo quedan 3 obras, 154 partidas, 7 ODCs, 3 clientes y 28 movimientos
- [x] Importar dos veces deja los mismos conteos
- [x] Un archivo al que le falta una hoja o una columna da un error con hoja y columna, y los datos previos siguen intactos

**Verificación:** `php artisan test --filter=ImportadorTest` · correr el comando con el archivo real de ejemplo

**Dependencias:** 2

**Archivos:** `app/Services/ImportadorExcel.php`, `app/Console/Commands/DemoImportar.php`, `tests/Feature/ImportadorTest.php`, `tests/fixtures/` (copia del Excel y una versión rota)

**Tamaño:** M

---

## Punto de control 1
- [x] Pruebas en verde
- [x] `demo:importar` carga el Excel de ejemplo
- [x] Revisado contigo

---

## Tarea 4: Cálculos de obra (`CalculosObra`)

**Descripción:** Servicio con: costo proyectado (mayor entre presupuesto y contratado), indirecto, contrato total
(+ ODCs de cliente autorizadas), utilidad en monto y %, diferencia contra la meta, semáforo, estatus por partida
(Sin contratar / Sobre presupuesto >5 % / Liquidado / En curso) y totales por categoría.

**Criterios de aceptación:**
- [x] Con los datos de ejemplo: OB-01 2.95 %, OB-02 5.75 %, OB-03 6.68 % (±0.01 puntos), igual que la hoja `Obras`
- [x] Semáforo: OB-01 rojo, OB-02 amarillo, OB-03 amarillo
- [x] Conteo de estatus igual al del Excel (6 sobre presupuesto, 25 sin contratar)

**Verificación:** `php artisan test --filter=CalculosObraTest`

**Dependencias:** 3

**Archivos:** `app/Services/CalculosObra.php`, `tests/Feature/CalculosObraTest.php`

**Tamaño:** S

---

## Tarea 5: Pantalla Obras (inicio) con semáforo

**Descripción:** `/` lista las obras con contrato total, pagado, saldo por pagar, % de utilidad contra la meta,
semáforo y ODCs pendientes, con una fila de totales del grupo. Cada obra enlaza a su Flujorama.

**Criterios de aceptación:**
- [x] Los montos cuadran con la hoja `Obras` del Excel
- [x] El semáforo no depende solo del color: lleva texto o ícono
- [x] Cada obra enlaza a `/obras/{clave}`

**Verificación:** prueba de pantalla (200 y totales de OB-01) · revisión manual

**Dependencias:** 4

**Archivos:** `app/Http/Controllers/ObrasController.php`, `resources/views/obras/index.blade.php`, `routes/web.php`, `tests/Feature/PantallasTest.php`

**Tamaño:** S

---

## Tarea 6: Pantalla Flujorama de obra

**Descripción:** `/obras/{clave}` con un encabezado de indicadores, la tabla agrupada por categoría con subtotales
(columnas de la plantilla: proveedor, concepto, presupuesto, contratado, pagado, saldo, más estatus),
el filtro por estatus (enlaces con `?estatus=`, sin JavaScript: se decidió así en lugar de Alpine para no agregar una dependencia) y el bloque de totales como el de la plantilla (subtotal, 3 % indirecto, total gasto,
contrato, ODCs, utilidad). Lista de ODCs de la obra.

**Criterios de aceptación:**
- [x] Los totales al pie cuadran con la fila de la obra en la hoja `Obras`
- [x] Filtrar "Sobre presupuesto" en OB-01 muestra sus 4 partidas
- [x] Las ODCs pendientes se ven destacadas

**Verificación:** prueba de pantalla · revisión manual del filtro

**Dependencias:** 5

**Archivos:** `app/Http/Controllers/ObrasController.php`, `resources/views/obras/show.blade.php`, `resources/views/components/tabla-partidas.blade.php`, `tests/Feature/PantallasTest.php`

**Tamaño:** M

---

## Tarea 7: Gráfica por categoría en el Flujorama

**Descripción:** Barras de presupuesto, contratado y pagado por categoría con Chart.js, alimentadas con los totales por categoría de `CalculosObra`.

**Criterios de aceptación:**
- [x] La gráfica muestra 6 categorías con 3 series y una leyenda
- [x] Los valores coinciden con los subtotales de la tabla

**Verificación:** `npm run build` · revisión manual

**Dependencias:** 6

**Archivos:** `resources/js/grafica-categorias.js`, `resources/views/obras/show.blade.php`, `package.json`

**Tamaño:** S

---

## Punto de control 2
- [x] Pruebas en verde (21)
- [x] Desde el inicio se llega en 2 clics de "OB-01 en rojo" a la partida que lo causa
- [x] Revisado contigo

---

## Tarea 8: Clientes y estado de cuenta

**Descripción:** `/clientes` con facturado, pagado, saldo insoluto, % cobrado y antigüedad de la factura pendiente más antigua;
`/clientes/{id}` con el estado de cuenta en el formato de la plantilla (encabezado de Distribuidora Castelli, datos del cliente,
movimientos y totales).

**Criterios de aceptación:**
- [x] Los montos cuadran con la hoja `Clientes` del Excel
- [x] La nota de crédito de OB-01 aparece y resta al saldo
- [x] La antigüedad usa la fecha de corte del Excel (30/11/2026), no la fecha de hoy

**Verificación:** prueba de pantalla de un cliente · revisión manual

**Dependencias:** 3

**Archivos:** `app/Http/Controllers/ClientesController.php`, `resources/views/clientes/{index,show}.blade.php`, `routes/web.php`, `tests/Feature/PantallasTest.php`

**Tamaño:** M

---

## Tarea 9: Pantalla para importar Excel

**Descripción:** `/importar` con un formulario para subir el .xlsx que usa el mismo `ImportadorExcel` y muestra los conteos importados o los errores.

**Criterios de aceptación:**
- [x] Subir el Excel con otro monto pagado cambia las pantallas
- [x] Un archivo inválido muestra un error comprensible y no borra los datos
- [x] Solo acepta .xlsx de hasta 10 MB

**Verificación:** prueba de la subida (válida e inválida) · revisión manual

**Dependencias:** 3

**Archivos:** `app/Http/Controllers/ImportacionController.php`, `resources/views/importar.blade.php`, `routes/web.php`, `tests/Feature/ImportadorTest.php`

**Tamaño:** S

---

## Punto de control 3
- [x] Las 5 pantallas cuadran con las hojas `Obras` y `Clientes` del Excel
- [x] Revisado contigo

---

## Tarea 10: Pruebas de pantallas y rendimiento

**Descripción:** Completar `PantallasTest` (cada pantalla responde 200 con sus totales esperados), evitar consultas N+1 con eager loading
y medir el tiempo de carga.

**Criterios de aceptación:**
- [x] Las 5 pantallas tienen prueba
- [x] Cada pantalla carga en menos de 1 s en local (7–19 ms; 6 consultas como máximo, sin N+1)

**Verificación:** `php artisan test` · medición manual con las herramientas del navegador

**Dependencias:** 5–9

**Archivos:** `tests/Feature/PantallasTest.php`, los controladores

**Tamaño:** S

---

## Tarea 11: Pulido visual, accesibilidad y textos

**Descripción:** Pasar las pantallas por impeccable (jerarquía, tipografía, densidad de las tablas, formato de cifras),
y después por design:accessibility-review y design:ux-copy, como piden las reglas del proyecto.

**Criterios de aceptación:**
- [x] Contraste AA y navegación con teclado en las tablas y el filtro (axe-core WCAG 2.1/2.2 AA: 0 violaciones en 6 vistas; zoom 200 % sin desborde)
- [x] Textos revisados en español y consistentes ("Saldo por pagar", "Saldo insoluto", etc.)
- [x] Se ve bien en una laptop y en un proyector de 1280 px de ancho

**Verificación:** reportes de las dos revisiones sin hallazgos bloqueantes · revisión contigo

**Dependencias:** 10

**Archivos:** vistas Blade y `resources/css/app.css`

**Tamaño:** M

---

## Tarea 12: README para correr y presentar la demo

**Descripción:** Instrucciones para instalar en Laragon, cargar los datos de ejemplo y un guion corto de presentación
(qué mostrar y en qué orden, y cómo responder "¿y con nuestros datos?").

**Criterios de aceptación:**
- [x] Siguiendo el README desde cero, la demo queda corriendo (probado en copia limpia, salvo `composer install`)
- [x] El guion cubre las 5 pantallas en menos de 10 minutos (tiempo estimado, no ensayado)

**Verificación:** instalar desde cero siguiendo el README

**Dependencias:** 11

**Archivos:** `README.md`

**Tamaño:** S

---

## Punto de control final
- [x] Se cumplen todos los criterios de éxito de la spec (el criterio 3 con matiz: el Flujorama muestra presupuesto, contratado, pagado y saldo; las columnas "base tope", "subcontrato + IVA" y "mes a mes" quedan fuera hasta aclarar qué significan)
- [x] `php artisan test` en verde y build limpio
- [ ] Revisión final contigo

---

# Fase 4: Vista ejecutiva por empresa (agregada el 11/12/2026)

Origen: `Propuesta Grupo Castelli - revisada.md` (grupocastellidocs/Claude outputs). Las tareas 15–17 esperan la spec delta aprobada (tarea 14).

## Tarea 13: Resumen del grupo en el inicio ✔ 11/12/2026

**Descripción:** La banda de Obras pasa a "Resumen del grupo" con dos bloques rotulados y separados:
**Cobranza** (facturado, cobrado, por cobrar; sin IVA, a la fecha de corte; enlace a Clientes) y
**Obras** (contrato total con ODCs, pagado a proveedores, utilidad proyectada con obras abajo de la meta).
La tabla queda debajo como "Detalle por obra".

**Criterios de aceptación:**
- [x] Cobranza sin IVA, igual que el resto de la pantalla: $57,198,700 / $50,413,500 (88 %) / $6,785,200
- [x] Se usa "Contrato total", no "Contratado", que en el Flujorama significa lo comprometido con proveedores
- [x] Cada bloque dice qué mide; el de Obras aclara que no se resta de la cobranza
- [x] Sin desborde en 375 y 1280 px; axe sin violaciones

**Verificación:** `php artisan test` (prueba nueva en `PantallasTest`) · revisión visual

**Archivos:** `ObrasController.php`, `ClientesController.php` (fecha de corte compartida), `components/banda-resumen.blade.php` (grupos), `obras/index.blade.php`, `PantallasTest.php`, `public/build`

---

## Tarea 14: Spec delta "Multi-empresa" ✔ 11/12/2026

**Descripción:** Definir antes de programar: catálogo de empresas (Forma Industrial, Notabilia, Macforza, Distribuidora Castelli),
a quién pertenece cada dato y cómo se evita contar dos veces lo que una empresa le cobra a otra.

**Criterios de aceptación:**
- [x] Regla de pertenencia: la obra tiene empresa; la cobranza toma la empresa de la obra del movimiento (o la del cliente si no hay obra)
- [x] Qué razón social factura la ferretería y cuáles facturan obra: queda como supuesto de ejemplo; sigue abierta para Castelli (pregunta 7 de la propuesta)
- [x] Tratamiento intercompañía: se deja para la Etapa 1B (fuera de alcance en la spec)
- [x] Aprobada por ti (11/12/2026)

**Dependencias:** ninguna · **Tamaño:** S

---

## Tarea 15: Empresa en el modelo, el importador y los datos de ejemplo ✔ 11/12/2026

**Descripción:** Tabla `empresas` (nombre, RFC, domicilio, logo opcional); `empresa_id` en `obras` y `clientes`;
columna "Empresa" en las hojas Obras y Clientes del Excel; datos de ejemplo repartidos en al menos 3 empresas.

**Criterios de aceptación:**
- [x] El importador valida que cada empresa exista y reporta hoja y fila si no
- [x] Un Excel sin la columna "Empresa" sigue importando y asigna una empresa por omisión, para no romper los archivos actuales
- [x] `Origen de los datos de ejemplo.md` y la pantalla `/datos-de-ejemplo` mencionan el campo nuevo

**Verificación:** `php artisan test --filter=ImportadorTest`

**Dependencias:** 14 · **Archivos:** migración nueva, `Empresa.php`, `Obra.php`, `Cliente.php`, `ImportadorExcel.php`, Excel de ejemplo · **Tamaño:** M

---

## Tarea 16: Resumen por empresa en el inicio ✔ 11/12/2026

**Descripción:** Debajo del resumen del grupo, una fila por empresa con los mismos dos bloques (cobranza y obras) y su semáforo.
Al elegir una empresa, la tabla de obras y la de clientes se filtran (`?empresa=`), con un enlace claro para volver al grupo.

**Criterios de aceptación:**
- [x] La suma de las empresas cuadra con el total del grupo (sin intercompañía todavía)
- [x] De la empresa a sus obras en 1 clic; el filtro queda en la URL
- [x] Sin desborde en 375 y 1280 px; axe sin violaciones

**Verificación:** prueba de pantalla con totales por empresa · revisión visual

**Dependencias:** 15 · **Archivos:** `ObrasController.php`, `ClientesController.php`, `CalculosObra.php` (total por empresa), `obras/index.blade.php`, `clientes/index.blade.php` · **Tamaño:** M

---

## Tarea 17: Membrete del estado de cuenta según la empresa que factura ✔ 11/12/2026

**Descripción:** El encabezado del estado de cuenta deja de salir de `config/castelli.php` y toma los datos de la empresa del cliente u obra.

**Criterios de aceptación:**
- [x] Cada estado de cuenta muestra la razón social, RFC y domicilio de la empresa que factura
- [x] Si falta un dato de la empresa, el membrete no se rompe

**Dependencias:** 15 · **Archivos:** `clientes/show.blade.php`, `ClientesController.php`, `config/castelli.php` · **Tamaño:** S

---

## Punto de control 4
- [x] El Director ve cobranza y resultado de cada empresa y del grupo, y baja a las obras de una empresa en 1 clic
- [x] `php artisan test` en verde y build limpio
- [ ] Revisión contigo

