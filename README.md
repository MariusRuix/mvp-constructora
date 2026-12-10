# Grupo Castelli — Demo de reportes de Dirección

Demo del MVP (Etapa 1): el **Flujorama de obra** y el **Estado de cuenta de cliente** como sistema web en lugar de Excel.
Hoy se alimenta de un Excel de ejemplo; en la Etapa 1 los datos saldrán de los sistemas de Castelli.

- Spec: `spec/SPEC-demo-flujorama.md`
- Plan y avance: `tasks/plan.md`, `tasks/todo.md`
- Datos de ejemplo: `datos-ejemplo/Datos de ejemplo Flujorama.xlsx` (las cifras son inventadas)

## Requisitos

- PHP 8.2 o mayor con la extensión `pdo_sqlite` (Laragon la trae)
- Composer
- Node 20 o mayor

## Instalación (Laragon, una sola vez)

En la terminal de Laragon, dentro de `C:\laragon\www\grupocastelli`:

```
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh
php artisan demo:importar "datos-ejemplo/Datos de ejemplo Flujorama.xlsx"
```

> Si el proyecto ya tiene `.env`, omite las líneas de `copy` y `key:generate`.
> Si `migrate:fresh` pregunta si quieres crear la base de datos SQLite, responde `yes`.

## Uso diario

```
composer run dev
```

Abre la dirección que muestra la consola (normalmente http://127.0.0.1:8000).
Para una presentación sin la consola de desarrollo: `npm run build` y luego `php artisan serve`.

| Para… | Comando |
|---|---|
| Volver a los datos de ejemplo | `php artisan demo:importar "datos-ejemplo/Datos de ejemplo Flujorama.xlsx"` |
| Correr las pruebas | `php artisan test` |
| Dar formato al código | `./vendor/bin/pint --dirty` |

También se pueden cargar datos desde la pantalla **Importar datos**. Importar **reemplaza todo**; si el archivo tiene un error, no se cambia nada.

## Supuestos de negocio

Están en `config/castelli.php` y se pueden ajustar sin tocar el código:

| Parámetro | Valor | Origen |
|---|---|---|
| Indirecto | 3 % del costo proyectado | Plantilla FLUJORAMA OBRA |
| Utilidad meta | 7.01 % | Plantilla FLUJORAMA OBRA |
| Semáforo amarillo | hasta 2 puntos abajo de la meta | Propuesta de la demo |
| IVA | 16 % | — |

Otras reglas (en `app/Services/CalculosObra.php`):

- Costo proyectado de una partida = el mayor entre su presupuesto y lo contratado.
- Contrato total = contrato del cliente + órdenes de cambio **del cliente** ya autorizadas.
- Utilidad = contrato total − (costo proyectado + indirecto).
- Una partida está "Sobre presupuesto" cuando lo contratado supera el presupuesto en más de 5 %.

Para quitar el aviso "Datos de ejemplo": `CASTELLI_DATOS_EJEMPLO=false` en `.env`.

## Guion de presentación (8 a 10 minutos)

**Mensaje central:** "Es su Flujorama y su estado de cuenta de siempre, pero se arman solos y se pueden consultar a cualquier hora."

1. **Obras (1 min).** "Aquí están todas las obras en una pantalla: contrato, pagado, saldo y utilidad contra la meta de 7.01 %. Hoy esto es un Excel por obra que alguien arma a mano."
   Señala el semáforo: OB-01 está abajo de la meta y el grupo completo va en 5 %.
2. **Flujorama de OB-01 (3 min).** Un clic en OB-01.
   - Los cuatro indicadores de arriba y la gráfica por categoría: "Obra negra ya se pasó de su presupuesto".
   - Clic en **Sobre presupuesto (4)**: "Estas cuatro partidas explican por qué la utilidad cayó al 3 %". De la pantalla de inicio a la causa en 2 clics.
   - Abajo, el mismo bloque de totales de su plantilla (subtotal, 3 % de indirecto, total gasto, contrato, órdenes de cambio, utilidad).
   - Las órdenes de cambio pendientes, resaltadas.
3. **Clientes (1 min).** "Lo que nos deben, cuánto llevamos cobrado y la factura más vieja sin pagar".
4. **Estado de cuenta (2 min).** Abre Inmobiliaria Bosques del Valle: mismo formato que el actual, con las facturas pendientes resaltadas y sus días de atraso, y la nota de crédito restando al saldo.
5. **Importar datos (1 min).** Sube el Excel de ejemplo: "Así se ve con datos de ejemplo. En la Etapa 1, estos números salen solos de sus sistemas."
6. **Cierre (1 min).** Las etapas siguientes: conectar sus sistemas, luego presupuesto y órdenes de cambio, requisiciones y autorizaciones de Dirección, contratos y estimaciones, cuentas por pagar.

### Preguntas probables

- **"¿Y con nuestros datos?"** — Si nos dan el Flujorama en .xlsx, se adapta el importador a su formato. Para la Etapa 1, necesitamos saber qué sistemas usan (AddControl, contabilidad, bancos) y cómo se accede a cada uno.
- **"¿El 3 % y el 7.01 % son fijos?"** — En la demo sí; se cambian en un solo archivo. Si varían por obra, se vuelven un dato de cada obra.
- **"¿Funciona en el celular?"** — Se ve en el celular; está pensada para laptop y proyector. Optimizarla para celular está en el plan.

## Estructura

```
app/Services/ImportadorExcel.php   Lee el Excel y reemplaza los datos (todo o nada)
app/Services/CalculosObra.php      Reglas de negocio del Flujorama
app/Http/Controllers/              Obras, Clientes, Importación
resources/views/                   Pantallas (Blade + Tailwind)
resources/js/grafica-categorias.js Gráfica (Chart.js, solo se carga en el Flujorama)
config/castelli.php                Supuestos de negocio y datos de la empresa
tests/Feature/                     Pruebas (Pest)
```
