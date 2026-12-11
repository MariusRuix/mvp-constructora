# Origen de los campos del Excel de ejemplo

Archivo: `datos-ejemplo/Datos de ejemplo Flujorama.xlsx`

Fuentes:
- **Flujorama**: plantilla `FLUJORAMA OBRA.pdf`
- **Edo. cta.**: plantilla `ESTADO DE CTA.pdf`
- **Inventado**: no viene en las plantillas; se definió para la demo
- **Calculado**: fórmula a partir de otras columnas

Todos los **montos y fechas** son inventados, aunque la columna venga de una plantilla.

## Hoja Empresas (agregada el 11/12/2026)

| Columna | Origen |
|---|---|
| Empresa | Inventado (Distribuidora Castelli y Notabilia, empresas del grupo mencionadas en la reunión del 1/12) |
| Razón social, RFC, Domicilio | Edo. cta. para Distribuidora Castelli (encabezado de la plantilla); vacíos para Notabilia porque no los tenemos |

## Hoja Flujorama

| Columna | Origen |
|---|---|
| Obra | Inventado |
| Proveedor / razón social | Flujorama (nombres reales de la plantilla) |
| Tipo | Inventado (clasificación para agrupar) |
| Categoría | Inventado (clasificación para agrupar y graficar) |
| Concepto | Flujorama |
| Presupuesto s/IVA | Flujorama (monto inventado) |
| Total contratado s/IVA | Flujorama (monto inventado) |
| Total pagado s/IVA | Flujorama (monto inventado) |
| Saldo por pagar | Flujorama, calculado |
| Variación vs presupuesto | Inventado, calculado |
| % pagado de lo contratado | Inventado, calculado |
| Costo proyectado | Inventado, calculado (el mayor entre presupuesto y contratado) |
| Estatus | Inventado, calculado |

## Hoja Obras

| Columna | Origen |
|---|---|
| Clave, Obra, Cliente | Inventado |
| Inicio, Fin estimado, Avance físico | Inventado |
| Contrato cliente s/IVA | Flujorama ("Total contrato"; monto inventado) |
| ODCs de cliente autorizadas | Flujorama ("ODCS"), calculado |
| Contrato total | Calculado |
| Presupuesto de costo, Total contratado, Total pagado, Saldo por pagar | Flujorama, calculado (suma de partidas) |
| Costo proyectado | Inventado, calculado |
| Indirecto | Flujorama ("3% indirecto"), calculado |
| Costo total proyectado | Flujorama ("Total gasto"), calculado |
| Utilidad proyectada, % utilidad | Flujorama ("Utilidad"), calculado |
| vs meta | Inventado, calculado |
| ODCs pendientes | Inventado, calculado |
| Empresa (última columna, agregada el 11/12/2026) | Inventado (asignación de ejemplo: OB-01 Distribuidora Castelli; OB-02 y OB-03 Notabilia) |

## Hoja Ordenes de cambio

| Columna | Origen |
|---|---|
| Obra, Folio, Fecha, Solicitante, Concepto, Tipo, Monto s/IVA, Estatus | Inventado (la plantilla solo trae el total "ODCS") |

## Hoja Clientes

| Columna | Origen |
|---|---|
| Cliente, RFC (ficticio), Obra | Edo. cta. (campos vacíos en la plantilla; valores inventados) |
| Facturado (total c/IVA) | Edo. cta. ("Facturado"), calculado |
| Pagado | Edo. cta., calculado |
| Saldo insoluto | Edo. cta., calculado |
| % cobrado | Inventado, calculado |
| Factura pendiente más antigua (días) | Inventado, calculado |
| Empresa (última columna, agregada el 11/12/2026) | Inventado (la misma empresa que la obra del cliente) |

## Hoja Movimientos clientes

| Columna | Origen |
|---|---|
| Cliente, Obra | Inventado |
| Fecha factura, Tipo, Folio, Descripción | Edo. cta. (valores inventados) |
| Importe, IVA, Total | Edo. cta. (montos inventados; IVA y total calculados) |
| Fecha de pago, Pago | Edo. cta. (valores inventados) |
| Pendiente | Edo. cta., calculado |
| Días desde factura (si hay saldo) | Inventado, calculado |

## Hoja Parametros

| Parámetro | Origen |
|---|---|
| IVA (16 %) | Tasa general |
| Indirecto (3 %) | Flujorama |
| Utilidad meta (7.01 %) | Flujorama |
| Fecha de corte | Inventado |

## De las plantillas pero no usados

- Flujorama: "Presupuesto base tope", "Presupuesto subcontrato + IVA", "Presupuesto mes a mes con IVA" y "PP Contratistas". No está claro qué significan.
- Edo. cta.: "Balance forward" (saldo inicial). Los datos de ejemplo empiezan sin saldo previo.
