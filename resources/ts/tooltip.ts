// Tooltip: aparece con hover o con foco de teclado después de 400 ms.
// Sirve para botones de solo icono (data-tooltip) y para textos cortados (.recortar).
// Si ya había uno abierto hace poco, el siguiente aparece al instante y sin animación.

const RETRASO = 400;
const MARGEN = 8;
const VENTANA_INSTANTANEA = 300;

let tooltip: HTMLElement | null = null;
let actual: HTMLElement | null = null;
let espera: number | undefined;
let ultimoCierre = 0;

function elemento(): HTMLElement {
    if (!tooltip) {
        tooltip = document.createElement('div');
        tooltip.className = 'tooltip';
        tooltip.id = 'tooltip';
        tooltip.setAttribute('role', 'tooltip');
        document.body.append(tooltip);
    }
    return tooltip;
}

// Devuelve el texto del tooltip, o null si este elemento no lo necesita
function textoDe(objetivo: HTMLElement): string | null {
    if (objetivo.dataset.tooltip) return objetivo.dataset.tooltip;
    if (objetivo.classList.contains('recortar') && objetivo.scrollWidth > objetivo.clientWidth) {
        return objetivo.textContent?.trim() || null;
    }
    return null;
}

function buscarObjetivo(nodo: EventTarget | null): HTMLElement | null {
    return nodo instanceof Element ? nodo.closest<HTMLElement>('[data-tooltip], .recortar') : null;
}

function colocar(objetivo: HTMLElement, caja: HTMLElement): void {
    const r = objetivo.getBoundingClientRect();
    const ancho = caja.offsetWidth;
    const alto = caja.offsetHeight;

    // Arriba del elemento; si no cabe, abajo
    let arriba = r.top - alto - MARGEN;
    let origenY = 'bottom';
    if (arriba < MARGEN) {
        arriba = r.bottom + MARGEN;
        origenY = 'top';
    }

    const centro = r.left + r.width / 2;
    const izquierda = Math.min(Math.max(centro - ancho / 2, MARGEN), window.innerWidth - ancho - MARGEN);

    caja.style.left = `${Math.round(izquierda)}px`;
    caja.style.top = `${Math.round(arriba)}px`;
    // La escala sale desde el elemento que lo abrió
    caja.style.setProperty('--origen', `${Math.round(centro - izquierda)}px ${origenY}`);
}

function mostrar(objetivo: HTMLElement): void {
    const texto = textoDe(objetivo);
    if (!texto) return;

    const caja = elemento();
    caja.textContent = texto;
    colocar(objetivo, caja);

    const instantaneo = Date.now() - ultimoCierre < VENTANA_INSTANTANEA;
    caja.toggleAttribute('data-instantaneo', instantaneo);
    caja.setAttribute('data-visible', '');
    actual = objetivo;

    // Solo se asocia para lectores de pantalla si dice algo distinto de la etiqueta del botón
    if (objetivo.getAttribute('aria-label') !== texto) objetivo.setAttribute('aria-describedby', 'tooltip');
}

function ocultar(): void {
    window.clearTimeout(espera);
    espera = undefined;
    if (!actual || !tooltip) return;
    if (actual.getAttribute('aria-describedby') === 'tooltip') actual.removeAttribute('aria-describedby');
    tooltip.removeAttribute('data-visible');
    tooltip.removeAttribute('data-instantaneo');
    actual = null;
    ultimoCierre = Date.now();
}

function programar(objetivo: HTMLElement): void {
    if (objetivo === actual) return;
    const habiaUno = actual !== null;
    ocultar();
    if (habiaUno || Date.now() - ultimoCierre < VENTANA_INSTANTANEA) {
        mostrar(objetivo);
    } else {
        espera = window.setTimeout(() => mostrar(objetivo), RETRASO);
    }
}

document.addEventListener('pointerover', (e) => {
    if (e.pointerType === 'touch') return;
    const objetivo = buscarObjetivo(e.target);
    if (objetivo) programar(objetivo);
});

document.addEventListener('pointerout', (e) => {
    const objetivo = buscarObjetivo(e.target);
    if (!objetivo) return;
    // Sigue dentro del mismo elemento (por ejemplo, pasó al icono del botón)
    if (e.relatedTarget instanceof Node && objetivo.contains(e.relatedTarget)) return;
    if (objetivo === actual || espera !== undefined) ocultar();
});

document.addEventListener('focusin', (e) => {
    const objetivo = buscarObjetivo(e.target);
    if (objetivo && objetivo.matches(':focus-visible')) programar(objetivo);
});

document.addEventListener('focusout', ocultar);
document.addEventListener('pointerdown', ocultar);
document.addEventListener('scroll', ocultar, true);
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') ocultar();
});
