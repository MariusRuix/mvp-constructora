// Hoja de ruta de /plan: convierte la línea de tiempo (todas las etapas en el HTML) en pestañas ARIA.
// Mejora progresiva: sin JS, o al imprimir (ver app.css), se ven todas las etapas.
export function iniciarHojaDeRuta(raiz = document.querySelector('[data-hoja-de-ruta]')) {
    if (!raiz) return;

    const lista = raiz.querySelector('.etapas');
    const paneles = [...lista.children];
    const tablist = document.createElement('div');
    tablist.setAttribute('role', 'tablist');
    tablist.setAttribute('aria-label', 'Etapas del plan');

    const pestanas = paneles.map((panel) => {
        const pestana = document.createElement('button');
        pestana.type = 'button';
        pestana.id = `pestana-${panel.id}`;
        pestana.setAttribute('role', 'tab');
        pestana.setAttribute('aria-controls', `${panel.id}-panel`);
        pestana.textContent = panel.dataset.etapa;
        pestana.toggleAttribute('data-incluida', panel.classList.contains('etapa-incluida'));
        // El <li> se queda sin rol (un <li> no puede ser tabpanel); el panel es la tarjeta que contiene.
        panel.setAttribute('role', 'none');
        panel.firstElementChild.setAttribute('role', 'tabpanel');
        panel.firstElementChild.setAttribute('aria-labelledby', pestana.id);
        tablist.append(pestana);
        return pestana;
    });

    lista.setAttribute('role', 'none'); // los <li> pasan a ser paneles, ya no elementos de lista
    raiz.prepend(tablist);
    raiz.classList.add('con-pestanas');

    const elegir = (indice, enfocar) => {
        pestanas.forEach((pestana, i) => {
            const elegida = i === indice;
            pestana.setAttribute('aria-selected', String(elegida));
            pestana.tabIndex = elegida ? 0 : -1;
            // until-found: la búsqueda del navegador (Ctrl+F) sigue encontrando el texto de las etapas ocultas
            paneles[i].hidden = elegida ? false : 'until-found';
            if (elegida) paneles[i].firstElementChild.tabIndex = 0;
            else paneles[i].firstElementChild.removeAttribute('tabindex');
        });
        if (enfocar) {
            pestanas[indice].focus();
            pestanas[indice].scrollIntoView({ block: 'nearest', inline: 'nearest' });
        }
    };

    tablist.addEventListener('click', (e) => {
        const i = pestanas.indexOf(e.target.closest('[role="tab"]'));
        if (i >= 0) elegir(i, true);
    });

    tablist.addEventListener('keydown', (e) => {
        const i = pestanas.indexOf(document.activeElement);
        const n = pestanas.length;
        const destino = { ArrowRight: (i + 1) % n, ArrowLeft: (i - 1 + n) % n, Home: 0, End: n - 1 }[e.key];
        if (i < 0 || destino === undefined) return;
        e.preventDefault();
        elegir(destino, true);
    });

    paneles.forEach((panel, i) => panel.addEventListener('beforematch', () => elegir(i, false)));

    elegir(0, false);
}
