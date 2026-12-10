# Spec Delta: Propuesta de diseño 2 — "Obra"

Status: proposed · 10/12/2026

## Objetivo

La propuesta 1 (identidad aplicada en detalles: logo, franja, botón rojo) se ve plana. Esta segunda
propuesta da a la app más carácter de marca, para mostrarle al cliente dos opciones y que elija.
Público: dirección de Grupo Castelli revisando obras y cobranza en escritorio (y a veces en el celular).
La app sigue siendo una herramienta de trabajo: el carácter va en el encabezado, los resúmenes, la tipografía
y las cifras, no en adornos que estorben la lectura de las tablas.

## Comportamiento actual

Spec original: `spec/SPEC-demo-flujorama.md`. Encabezado blanco con logo, fondo `stone-50`, tablas grises,
fuente del sistema, KPIs del Flujorama en una franja blanca con divisiones.

## Nuevo comportamiento (dirección visual)

1. **Encabezado oscuro** (#0A0A0A, como grupocastelli.com) con el logotipo en versión blanca y la franja
   naranja→rojo del cubo. El aviso "Datos de ejemplo" se queda amarillo, debajo.
2. **Banda de resumen** en carbón (#3C3C3C) bajo el encabezado de cada pantalla principal, con el título y
   3–4 cifras clave en grande:
   - Obras: contrato total del grupo, pagado, utilidad proyectada, obras abajo de la meta.
   - Flujorama: los 4 indicadores que ya existen + semáforo.
   - Clientes: facturado, cobrado, saldo insoluto.
3. **Tipografía con carácter** para títulos y cifras: Archivo (variable, con ancho condensado; tono de
   rotulación de obra), servida desde el propio proyecto. El texto corrido sigue con la fuente del sistema.
4. **Obras**: barra delgada de avance físico en cada fila, además del porcentaje.
5. **Tablas**: encabezados en mayúsculas pequeñas con línea inferior roja de 2 px; filas con
   resaltado al pasar el cursor; números tabulares en Archivo.
6. **Fondo** gris de la marca (#F1F1F1) y superficies blancas; botones: rojo primario, secundario con borde carbón.
7. **Estado de cuenta**: membrete con logo y franja de marca; se sigue viendo bien al imprimir.

Sin cambios: rutas, datos, cálculos, textos, semáforo, colores de la gráfica (validados para daltonismo),
accesibilidad existente.

## Ramas

- `diseno/propuesta-1`: los cambios de identidad que ya están hechos (hoy sin commit en `main`).
- `diseno/propuesta-2`: sale de la propuesta 1 y lleva este rediseño.
- `main` no se toca. Commits como Marius Ruix, sin líneas de coautoría.
- Nota: en la carpeta compartida git necesita permiso para borrar sus archivos `.lock`; se pedirá una vez.

## Comandos

- Build: `npm run build` (en Laragon; aquí se compila en una copia)
- Pruebas: `php artisan test`

## Criterios de éxito

- Las 5 pantallas muestran la nueva dirección en 375 px y 1280 px sin desbordes.
- Contraste AA: texto normal ≥ 4.5:1 (también el blanco y grises sobre carbón), texto grande ≥ 3:1.
- Foco visible en el encabezado oscuro y en la banda carbón.
- `php artisan test` y `npm run build` pasan; ninguna prueba se modifica para pasar.
- La propuesta 1 se puede ver cambiando de rama, sin perder nada.

## Límites

- Siempre: mismas rutas y datos; respetar `prefers-reduced-motion`.
- Preguntar antes: agregar la dependencia `@fontsource-variable/archivo` (≈ 40 KB woff2).
- Nunca: tocar `main`, cambiar cálculos o textos de negocio, imágenes de terceros.

## Fuera de alcance (después)

- Modo oscuro completo: la herramienta se usa en oficina con luz de día.
- Fotografía de obras en la banda: requiere fotos propias del cliente con permiso de uso.
- Animaciones: no aportan a revisar cifras.

## Preguntas abiertas

1. ¿Apruebas agregar la fuente Archivo, o prefieres quedarte con la del sistema?
2. ¿La banda de resumen va en las 3 pantallas principales o solo en Obras y Flujorama?
