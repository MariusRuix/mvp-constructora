// Barras horizontales: presupuesto / contratado / pagado por categoría.
// Colores: slots 1-3 de la paleta validada de la skill dataviz (pasan CVD en todos los pares).
const SERIES = [
    ['presupuesto', 'Presupuesto', '#257de0'],
    ['contratado', 'Contratado', '#f47230'],
    ['pagado', 'Pagado', '#00b894'],
];

const pesos = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 });
const compacto = new Intl.NumberFormat('es-MX', { notation: 'compact', maximumFractionDigits: 1 });

export async function iniciarGraficas() {
    const lienzos = document.querySelectorAll('[data-grafica-categorias]');
    if (!lienzos.length) return;

    const { default: Chart } = await import('chart.js/auto');

    for (const lienzo of lienzos) {
        const datos = JSON.parse(lienzo.dataset.graficaCategorias);
        const categorias = Object.keys(datos);

        new Chart(lienzo, {
            type: 'bar',
            data: {
                labels: categorias,
                datasets: SERIES.map(([clave, etiqueta, color]) => ({
                    label: etiqueta,
                    data: categorias.map((c) => datos[c][clave]),
                    backgroundColor: color,
                    maxBarThickness: 24,
                    borderRadius: 4,
                    borderSkipped: 'start',
                })),
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : undefined,
                interaction: { mode: 'index', axis: 'y', intersect: false },
                plugins: {
                    legend: { position: 'top', align: 'start', labels: { color: '#44403c', boxWidth: 12, boxHeight: 12 } },
                    tooltip: { callbacks: { label: (c) => `${c.dataset.label}: ${pesos.format(c.parsed.x)}` } },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: '#e7e5e4' },
                        border: { display: false },
                        ticks: { color: '#57534e', callback: (v) => '$' + compacto.format(v) },
                    },
                    y: { grid: { display: false }, ticks: { color: '#1c1917' } },
                },
            },
        });
    }
}
