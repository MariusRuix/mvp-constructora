# Plan de implementación: Demo MVP — Reportes de Dirección

Spec de origen: `spec/SPEC-demo-flujorama.md` (V1, aprobada el 09/12/2026)
Tareas detalladas: `tasks/todo.md` · Estado: tareas 1–12 terminadas el 09/12/2026; falta la revisión final.

## Resumen

Una app Laravel 12 + Tailwind + SQLite que importa el Excel de ejemplo y muestra 5 pantallas:
obras, Flujorama de una obra, clientes, estado de cuenta e importación. Se construye por rebanadas
verticales: primero los datos entran y se calculan bien; después cada pantalla queda completa
(consulta, vista y prueba) antes de pasar a la siguiente.

## Decisiones de arquitectura

- **Una sola migración** para las 5 tablas: es una demo y el esquema se mueve junto. Sin nada
  específico de SQLite, para poder pasar a MySQL sin reescribirla.
- **El importador lee solo las columnas capturadas** (las de texto azul en el Excel) y nunca las de fórmula.
  Los totales se recalculan en la app. Así no importa si el Excel trae o no valores en caché.
- **Importar reemplaza todo dentro de una transacción**: si algo falla, se quedan los datos anteriores.
- **Todas las reglas de negocio en `CalculosObra`** (utilidad, indirecto, costo proyectado, semáforo, estatus de partida).
  Los parámetros (3 %, 7.01 %, IVA) van en `config/castelli.php`.
- **Sin JavaScript a la medida** salvo Chart.js para una gráfica y Alpine para el filtro. Las vistas son Blade renderizadas en el servidor.
- **No se hacen commits** salvo que se pidan; en ese caso, autor Marius Ruix y sin líneas de coautoría.

## Lista de tareas

### Fase 1: Base
- [x] Tarea 1: Proyecto Laravel + Tailwind + SQLite + Pest, con layout y banner
- [x] Tarea 2: Esquema de datos y modelos
- [x] Tarea 3: Importador de Excel y comando `demo:importar`

### Punto de control 1: los datos de ejemplo entran completos y sin duplicarse

### Fase 2: Pantallas
- [x] Tarea 4: Cálculos de obra (`CalculosObra`)
- [x] Tarea 5: Pantalla Obras (inicio) con semáforo
- [x] Tarea 6: Pantalla Flujorama de obra
- [x] Tarea 7: Gráfica por categoría en el Flujorama

### Punto de control 2: de "OB-01 en rojo" a la partida que lo causa en 2 clics

- [x] Tarea 8: Clientes y estado de cuenta
- [x] Tarea 9: Pantalla para importar Excel

### Punto de control 3: las 5 pantallas cuadran con las hojas `Obras` y `Clientes` del Excel

### Fase 3: Pulido
- [x] Tarea 10: Pruebas de pantallas y rendimiento
- [x] Tarea 11: Pulido visual, accesibilidad y textos
- [x] Tarea 12: README para correr y presentar la demo

### Punto de control final: se cumplen los criterios de éxito de la spec y se revisa contigo

### Fase 4: Vista ejecutiva por empresa (agregada el 11/12/2026)

Origen: `Propuesta Grupo Castelli - revisada.md`. A la demo le falta la pantalla que Dirección mira primero:
un resumen **por empresa y del grupo**, desde el que se baja a las obras. Es lo más cercano a la pregunta del
Director ("cuánto cobré y cuánto gasté… de cada una de las empresas") y es poco trabajo sobre el modelo actual
(agregar `empresa` a obras y clientes). Spec: `spec/SPEC-multi-empresa.md` (aprobada el 11/12/2026). Tareas 13–17 terminadas el 11/12/2026.

- [x] Tarea 13: Resumen del grupo en el inicio (cobranza sin IVA y resultado de obras, en dos bloques separados)
- [x] Tarea 14: Spec delta "Multi-empresa"
- [x] Tarea 15: Empresa en el modelo, el importador y los datos de ejemplo
- [x] Tarea 16: Resumen por empresa en el inicio, con bajada a sus obras y clientes
- [x] Tarea 17: Membrete del estado de cuenta según la empresa que factura

### Punto de control 4: el Director ve cobranza y resultado de cada empresa y del grupo, y baja a las obras de una empresa en 1 clic

## Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|---|---|---|
| La versión de PHP de Laragon es menor a 8.2, o no tiene `pdo_sqlite` / Node | Alto | Se revisa al inicio de la tarea 1, antes de crear el proyecto |
| El Excel real del Flujorama no se parece al de ejemplo | Medio | Está fuera de V1. El importador separa "leer hoja" de "guardar", para agregar otro lector después |
| Fechas de Excel como números seriales y montos con texto | Bajo | El importador convierte y valida por fila, y reporta la hoja y la fila del error |
| La demo se ve genérica | Medio | La tarea 11 usa impeccable para darle dirección visual, y el Flujorama conserva las columnas de la plantilla |

## Preguntas abiertas

- ¿Qué versión de PHP y de Node tienes en Laragon? (`php -v`, `node -v`)
- Las preguntas de negocio de la spec (indirecto, meta, "PP CONTRATISTAS", nombres de proveedores) no bloquean el inicio:
  se construye con los supuestos y se ajusta en `config/castelli.php`.
