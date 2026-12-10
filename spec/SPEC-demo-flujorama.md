# Spec: Demo MVP — Reportes de Dirección (Flujorama y Estado de cuenta) — V1

Estado: **aprobada** (09/12/2026, con SQLite en lugar de MySQL para la demo)
Fecha: 09/12/2026

## Objetivo

Construir una demo funcional que muestre a la Dirección de Grupo Castelli sus dos reportes actuales
(Flujorama de obra y Estado de cuenta de cliente) como un sistema web en lugar de un Excel.

Es la primera pieza de la **Etapa 1** del proyecto (reportes alimentados desde los sistemas existentes).
En esta versión los datos vienen de un Excel de ejemplo (`datos-ejemplo/Datos de ejemplo Flujorama.xlsx`)
que se importa al sistema. El mensaje de la demo es: *"hoy se ve con datos de ejemplo; en la etapa 1
estos números salen solos de sus sistemas"*.

**Usuario:** Dirección General (lectura). Quien prepara la demo (nosotros) carga los datos.

**Historias:**
1. Como Director, veo todas las obras en una sola pantalla con contrato, pagado, saldo, utilidad
   proyectada contra la meta y un semáforo, para saber cuál requiere atención.
2. Como Director, abro una obra y veo su Flujorama: proveedor, concepto, presupuesto, contratado,
   pagado y saldo, agrupado por categoría y con los totales al pie (subtotal, indirecto, total gasto,
   contrato, ODCs, utilidad).
3. Como Director, veo qué partidas van sobre presupuesto y qué órdenes de cambio están pendientes.
4. Como Director, veo el estado de cuenta de un cliente: facturas, pagos, pendiente y saldo insoluto.
5. Como presentador, subo un Excel con el formato de ejemplo y las pantallas se actualizan con esos datos.

## Supuestos (corregir antes de aprobar)

1. **Stack Laravel + Tailwind CSS + SQLite** (confirmado). SQLite solo para la demo: un archivo, sin servidor de base de datos.
   Las migraciones se escriben sin nada específico de SQLite para poder pasar a MySQL después sin reescribirlas.
2. La demo corre **local en Laragon**; no se despliega a un servidor en V1.
3. **Sin login** en V1: es una demo presentada desde nuestra máquina.
4. Todos los montos de obra van **sin IVA**; el estado de cuenta muestra importe, IVA y total.
5. Reglas de cálculo (tomadas de la plantilla, ver Preguntas abiertas):
   - Costo proyectado por partida = mayor entre presupuesto y contratado.
   - Indirecto = 3 % del costo proyectado.
   - Contrato total = contrato del cliente + ODCs de cliente autorizadas.
   - Utilidad = contrato total − (costo proyectado + indirecto); meta 7.01 %.
   - Semáforo: verde ≥ meta; amarillo hasta 2 puntos abajo de la meta; rojo más abajo.
6. Interfaz en español, de escritorio (laptop o proyector); en móvil solo debe verse correctamente, sin optimizarla.

## Stack

- PHP 8.3 + Laravel 12, SQLite (`database/database.sqlite`, fuera del repositorio)
- Blade + Tailwind CSS (Vite) + Alpine.js para interacciones menores
- Chart.js para las 2 o 3 gráficas
- `phpoffice/phpspreadsheet` para leer el Excel (única dependencia extra de backend)
- Pest para pruebas

## Comandos

```
Instalar:      composer install && npm install
Configurar:    cp .env.example .env && php artisan key:generate
Base de datos: php artisan migrate:fresh   (DB_CONNECTION=sqlite; crea database/database.sqlite)
Cargar demo:   php artisan demo:importar "datos-ejemplo/Datos de ejemplo Flujorama.xlsx"
Desarrollo:    composer run dev          (php artisan serve + vite)
Pruebas:       php artisan test
Formato:       ./vendor/bin/pint
Build CSS/JS:  npm run build
```

## Estructura del proyecto

```
app/Models/            Obra, Partida, OrdenCambio, Cliente, MovimientoCliente
app/Services/          ImportadorExcel.php (lee las hojas y reemplaza los datos)
                       CalculosObra.php    (utilidad, indirecto, semáforo: un solo lugar)
app/Http/Controllers/  ObrasController, ClientesController, ImportacionController
app/Console/Commands/  DemoImportar.php
database/migrations/   5 tablas (abajo)
resources/views/       obras/index, obras/show, clientes/index, clientes/show, importar
tests/Feature/         ImportadorTest, CalculosObraTest, PantallasTest
datos-ejemplo/         Datos de ejemplo Flujorama.xlsx
spec/                  esta spec
```

**Modelo de datos (propio de Castelli, independiente de la fuente):**

| Tabla | Campos clave |
|---|---|
| obras | clave, nombre, cliente_id, inicio, fin_estimado, avance_fisico, contrato_cliente |
| partidas | obra_id, proveedor, tipo, categoria, concepto, presupuesto, contratado, pagado |
| ordenes_cambio | obra_id, folio, fecha, solicitante, concepto, tipo (Cliente/Operativa), monto, estatus |
| clientes | nombre, rfc |
| movimientos_cliente | cliente_id, obra_id, fecha, tipo (Factura/Nota de crédito), folio, descripcion, importe, iva, fecha_pago, pago |

Los totales **no se guardan**: se calculan en `CalculosObra`. Esta es la tabla que en la Etapa 1
alimentarán los extractores de los sistemas reales, y que después escribirán los módulos del ERP.

## Pantallas

1. **Obras (inicio):** tarjetas o tabla por obra (contrato total, pagado, saldo por pagar, % de utilidad
   contra la meta, semáforo, ODCs pendientes) y una fila de totales del grupo.
2. **Flujorama de obra:** encabezado con los indicadores; tabla agrupada por categoría con subtotales;
   filtro por estatus (Sobre presupuesto / En curso / Liquidado / Sin contratar); bloque de totales igual
   al de la plantilla; gráfica de presupuesto contra contratado contra pagado por categoría.
3. **Clientes:** tabla con facturado, pagado, saldo insoluto, % cobrado y días de la factura pendiente más antigua.
4. **Estado de cuenta:** encabezado con los datos de Distribuidora Castelli y del cliente, y movimientos
   como en la plantilla (fecha, tipo, factura, descripción, importe, IVA, total, fecha de pago, pago, pendiente).
5. **Importar datos:** subir el .xlsx; muestra el resultado (filas por hoja) o errores con hoja y fila.

Banner fijo en todas las pantallas: **"Datos de ejemplo"** mientras la fuente sea el archivo de demo.

## Estilo de código

```php
// app/Services/CalculosObra.php — las reglas de negocio viven aquí y solo aquí
public function utilidad(Obra $obra): array
{
    $costo = $obra->partidas->sum(fn ($p) => max($p->presupuesto, $p->contratado));
    $indirecto = $costo * config('castelli.indirecto');   // 0.03
    $contrato = $obra->contrato_cliente + $obra->odcsClienteAutorizadas();
    $utilidad = $contrato - $costo - $indirecto;

    return [
        'monto' => $utilidad,
        'porcentaje' => $contrato > 0 ? $utilidad / $contrato : 0,
    ];
}
```

- Nombres de dominio en español (obra, partida, estimación); el código de Laravel sigue sus convenciones.
- Porcentajes y parámetros (indirecto, meta, IVA) en `config/castelli.php`, nunca escritos en el código.
- Montos en `decimal(15,2)` en las migraciones (SQLite los guarda como numéricos; los cálculos redondean a 2 decimales); formato `$1,234,567` en pantalla.

## Estrategia de pruebas

- **CalculosObraTest (unitaria):** con los datos de ejemplo, OB-01 da 2.9 %, OB-02 5.8 % y OB-03 6.7 %
  de utilidad, igual que la hoja `Obras` del Excel (tolerancia de $1).
- **ImportadorTest:** importar el Excel deja 3 obras, 154 partidas, 7 ODCs, 3 clientes y 28 movimientos;
  importar dos veces no duplica nada; un archivo con columnas faltantes da un error claro sin borrar los datos previos.
- **PantallasTest:** cada pantalla responde 200 y muestra los totales esperados de una obra y un cliente.
- Revisión manual en el navegador antes de la presentación; revisión de accesibilidad y de textos
  (design:accessibility-review, design:ux-copy) según las reglas del proyecto.

## Límites

- **Siempre:** pruebas en verde antes de cada commit; cálculos solo en `CalculosObra`; banner de datos de ejemplo visible.
- **Preguntar primero:** agregar dependencias fuera del stack listado; cambiar las reglas de cálculo;
  usar nombres o cifras de Castelli que no estén en la plantilla.
- **Nunca:** guardar datos reales de Castelli ni el archivo `database.sqlite` en el repositorio; presentar los montos de ejemplo como reales;
  conectarse a sistemas de producción de Castelli en V1.

## Criterios de éxito

1. `php artisan demo:importar` carga el Excel de ejemplo sin errores, y las 5 pantallas muestran los mismos totales
   que las hojas `Obras` y `Clientes` del Excel.
2. Desde la pantalla de inicio, en 2 clics se llega de "OB-01 en rojo" a la partida que causa el sobrecosto.
3. El Flujorama de una obra tiene las mismas columnas y el mismo bloque de totales que la plantilla actual.
4. Subir un Excel modificado (por ejemplo, otro monto pagado) cambia las pantallas sin tocar código.
5. `php artisan test` en verde.
6. Cada pantalla carga en menos de 1 segundo en local con los datos de ejemplo.

## Fuera de alcance (V2 en adelante)

- Conexión a los sistemas reales (AddControl, contabilidad, bancos): es el resto de la Etapa 1 y depende de saber cuáles son y cómo se accede.
- Importar el Excel **real** del Flujorama: depende de recibir el .xlsx original.
- Login, roles y permisos.
- Bandeja de autorizaciones para Dirección (propuesta para la Etapa 3).
- Histórico y tendencias en el tiempo (requiere fotos periódicas de los datos).
- Exportar a PDF o Excel.
- Parques industriales e ingresos.
- Despliegue a un servidor y cambio de SQLite a MySQL.

## Preguntas abiertas

1. ¿El 3 % de indirecto y el 7.01 % de utilidad son fijos o cambian por obra?
2. ¿Qué significan "PP CONTRATISTAS" y "PRESUPUESTO BASE TOPE / MES A MES" en la plantilla?
3. ¿La utilidad se mide contra el costo proyectado (como propone esta spec) o contra lo pagado?
4. ¿Se pueden usar en la demo los nombres reales de proveedores que vienen en la plantilla? Hoy sí se usan,
   con montos inventados. La alternativa es cambiarlos por nombres ficticios.
5. ¿Puedes conseguir el .xlsx original del Flujorama y del estado de cuenta, aunque estén vacíos?
6. ¿La demo se presenta desde tu laptop, o necesitan abrirla ellos (lo que obligaría a desplegarla)?
