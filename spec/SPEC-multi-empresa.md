# Spec Delta: Multi-empresa — resumen por empresa y del grupo

Status: approved · 11/12/2026

## Objetivo

Que la primera pantalla responda la pregunta del Director: "cuánto cobré y cuánto gasté… de cada una de las empresas",
y que desde una empresa se baje a sus obras y clientes. Es la Fase 4 del plan (tareas 15–17).
Fuente: `grupocastellidocs/Claude outputs/Propuesta Grupo Castelli - revisada.md`.

## Comportamiento actual

Spec original: `spec/SPEC-demo-flujorama.md`. El inicio muestra "Resumen del grupo" (cobranza sin IVA y resultado
de obras en dos bloques) y la tabla "Detalle por obra". No existe el concepto de empresa: el membrete del estado de
cuenta sale fijo de `config/castelli.php` (Distribuidora Castelli).

## Comportamiento nuevo

1. **Empresas.** Nueva tabla `empresas` (nombre, razón social, RFC, domicilio). Cada **obra** pertenece a una empresa
   (obligatorio). Cada **cliente** puede tener una empresa (opcional; se usa para su membrete).
2. **A qué empresa cuenta cada cifra.**
   - Obras: la empresa de la obra.
   - Cobranza: la empresa de la obra del movimiento; si el movimiento no tiene obra, la del cliente.
3. **Inicio.**
   - "Resumen del grupo" sin cambios.
   - Nueva sección **"Por empresa"** debajo de la banda: una fila por empresa con datos, con facturado, cobrado,
     por cobrar, contrato total, pagado, utilidad proyectada y semáforo. La suma de las filas es igual al grupo.
   - Cada empresa enlaza a `/?empresa={id}`: la banda muestra el resumen **de esa empresa** (mismo formato),
     la tabla de obras se filtra y hay un enlace "Ver todo el grupo".
4. **Clientes.** Acepta `?empresa={id}` (clientes con movimientos de esa empresa) y el enlace "Ver clientes"
   de la banda conserva el filtro.
5. **Estado de cuenta.** El membrete usa la empresa del cliente. Si el cliente no tiene empresa, usa
   `config/castelli.php`. Si a la empresa le faltan RFC o domicilio, esos renglones se omiten: nunca se rellenan
   con los datos de otra empresa (criterio de éxito 3).
6. **Importador.**
   - Hoja nueva opcional **"Empresas"** (Empresa, Razón social, RFC, Domicilio).
   - Columna nueva **"Empresa"** en las hojas Obras (obligatoria si existe la hoja Empresas) y Clientes (opcional).
   - **Compatibilidad:** un Excel sin hoja "Empresas" sigue importando. Se crea una sola empresa con los datos de
     `config/castelli.php` y todo se le asigna. Así los Excel actuales no se rompen.
   - Una empresa que no exista en la hoja Empresas se reporta con hoja y fila, como los demás errores.
7. **Datos de ejemplo** (supuesto, por confirmar con Castelli):

   | Obra | Empresa |
   |---|---|
   | OB-01 Residencial Los Remedios | Distribuidora Castelli (es la que factura estimaciones en la plantilla del estado de cuenta) |
   | OB-02 Torre Lomas Verdes | Notabilia (vertical e inmobiliario) |
   | OB-03 Residencial Satélite | Notabilia |

   Catálogo: Distribuidora Castelli (con razón social, RFC y domicilio de la plantilla) y Notabilia
   (sin RFC ni domicilio: **no se inventan**). Forma Industrial y Macforza no entran hasta tener obras de ejemplo.
   La pantalla y el documento "Origen de los datos" marcan la asignación como inventada.

## Fuera de alcance (V2)

- **Intercompañía** (rentas de Macforza y suministros de la ferretería a obras propias): Etapa 1B.
  Mientras no exista, la suma por empresa es igual al grupo porque cada obra está en una sola empresa.
- Permisos por empresa (que un usuario vea solo la suya).
- Empresa en partidas o en proveedores.

## Criterios de éxito

1. Con el Excel de ejemplo: la suma de las filas "Por empresa" es igual al resumen del grupo (facturado $57,198,700,
   contrato total $91,200,000, etc.).
2. Desde el inicio se llega a las obras de una empresa en 1 clic, y el filtro queda en la URL.
3. El estado de cuenta de un cliente de Notabilia no muestra los datos de Distribuidora Castelli.
4. Un Excel sin hoja "Empresas" importa igual que hoy (prueba con el archivo actual).
5. `php artisan test` en verde; ninguna prueba existente cambia su resultado esperado.
6. Sin desborde en 375 y 1280 px; axe sin violaciones.

## Límites

- Siempre: cálculos en `CalculosObra`; datos de empresas sin RFC ni domicilio inventados.
- Preguntar primero: renombrar obras o clientes de ejemplo; agregar Forma Industrial o Macforza con datos.
- Nunca: romper la importación de los Excel actuales.

## Archivos (estimado: 14)

Migración nueva, `Empresa.php`, `Obra.php`, `Cliente.php`, `ImportadorExcel.php`, `CalculosObra.php` (resumen por empresa),
`ObrasController.php`, `ClientesController.php`, `obras/index.blade.php`, `clientes/index.blade.php`, `clientes/show.blade.php`,
Excel de ejemplo, `Origen de los datos de ejemplo.md` + `datos-ejemplo.blade.php`, pruebas (`ImportadorTest`, `PantallasTest`).

## Plan (tareas 15–17 de `tasks/todo.md`)

1. **Tarea 15 — Modelo e importador:** migración, modelo `Empresa`, relaciones, importador con hoja y columna nuevas
   y compatibilidad; Excel de ejemplo con la hoja Empresas. Prueba: importa con y sin hoja Empresas.
2. **Tarea 16 — Inicio y clientes por empresa:** sección "Por empresa", filtro `?empresa=` en inicio y clientes,
   banda de la empresa elegida. Prueba: sumas por empresa = grupo; filtro.
3. **Tarea 17 — Membrete:** estado de cuenta con la empresa del cliente y respaldo en config. Prueba: cliente de Notabilia.
4. Cierre: documento y pantalla de origen de datos, build, revisión visual y axe.
