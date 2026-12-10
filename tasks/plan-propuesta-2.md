# Plan de implementación: Propuesta de diseño 2 — "Obra"

Spec de origen: `spec/SPEC-propuesta-diseno-2.md` (aprobada el 10/12/2026)
Decisiones: fuente Archivo · banda de resumen en Obras, Flujorama y Clientes · ramas `diseno/propuesta-1` y `diseno/propuesta-2`, `main` sin tocar.
(Archivo aparte para no pisar `tasks/plan.md`, que todavía tiene pendiente la revisión final de la demo.)

## Decisiones de arquitectura

- **Solo vistas y CSS.** Las cifras de las bandas se calculan con lo que los controladores ya entregan
  (`$total`, `$r`, colecciones); no se tocan controladores, cálculos ni rutas.
- **Un componente `<x-banda-resumen>`** (título, subtítulo y lista `dl` de cifras) para las 3 pantallas: misma
  estructura y accesibilidad en todas.
- **Archivo vía `@fontsource-variable/archivo`**, importada en `app.css`; Vite la empaqueta en `public/build`.
  Se usa en títulos y cifras (`font-display`), el resto sigue en la fuente del sistema.
- **Logo blanco** derivado del logo gris (las letras y caras grises pasan a blanco; el cubo rojo se queda) en
  `public/img/logo-castelli-blanco.png`.
- Las pruebas existentes (`assertSeeInOrder`) no cambian; las bandas van antes de las tablas y no alteran el orden.

## Tareas

### Fase 0: Ramas
- [ ] **Tarea 1: Guardar la propuesta 1 y abrir la rama 2** (XS)
  - Hecho cuando: `diseno/propuesta-1` tiene un commit con los cambios de identidad; `diseno/propuesta-2` sale de ahí; `main` sin cambios.
  - Verificar: `git log --oneline --all --graph -5`, `git status` limpio.
  - Nota: pedir una vez permiso para borrar en la carpeta (git elimina sus `.lock`).

### Fase 1: Base visual
- [ ] **Tarea 2: Tokens, fuente y encabezado oscuro** (M)
  - Hecho cuando: fondo #F1F1F1, Archivo cargada, encabezado #0A0A0A con logo blanco, franja y menú legible con foco visible.
  - Verificar: build en copia; captura 375/1280; contraste del menú ≥ 4.5:1; `LayoutTest` sigue igual.
  - Archivos: `package.json`, `package-lock.json`, `resources/css/app.css`, `components/layouts/app.blade.php`, `public/img/logo-castelli-blanco.png`.
- [ ] **Tarea 3: Componente banda de resumen** (S)
  - Hecho cuando: `<x-banda-resumen>` muestra título, subtítulo, cifras en Archivo y un espacio opcional (semáforo).
  - Archivos: `components/banda-resumen.blade.php`.

### Punto de control 1: base compila y se ve bien en una pantalla

### Fase 2: Pantallas
- [ ] **Tarea 4: Obras** (S) — banda (contrato, pagado, utilidad, obras abajo de la meta), barra de avance por fila, tabla con encabezado de línea roja.
  - Verificar: `PantallasTest` de obras; captura.
- [ ] **Tarea 5: Flujorama** (S) — los 4 indicadores y el semáforo pasan a la banda; tablas y filtros con el nuevo estilo; gráfica igual.
  - Verificar: `PantallasTest` de flujorama y filtro; captura.
- [ ] **Tarea 6: Clientes y estado de cuenta** (S) — banda (facturado, cobrado, saldo); membrete del estado de cuenta con logo y franja; impresión legible.
- [ ] **Tarea 7: Importar** (XS) — encabezado de página sin banda (no hay cifras), botones con el nuevo estilo.

### Punto de control 2: `php artisan test` (en Laragon) y build pasan; 5 pantallas revisadas en 375 y 1280 px

### Fase 3: Cierre
- [ ] **Tarea 8: Revisión** — accesibilidad (design:accessibility-review) y textos (design:ux-copy); commit en `diseno/propuesta-2`; CSS compilado en `public/build`.

## Riesgos

| Riesgo | Impacto | Mitigación |
|---|---|---|
| `npm`/`php` no corren en la VM (binarios de Windows, sin PHP) | Medio | Compilar en una copia; las pruebas PHP las corres tú en Laragon antes de aprobar |
| `public/build` está en `.gitignore` | Bajo | Al cambiar de rama hay que correr `npm run build`; lo dejo anotado en el commit |
| Bandas oscuras demasiado pesadas en móvil | Bajo | Cifras en 2 columnas en 375 px |
