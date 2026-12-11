// Toasts: avisos en la esquina superior derecha.
// Máximo tres a la vez; se cierran solos a los 4 s, menos los de error, que esperan a que se cierren.
// El tiempo se pausa con el mouse encima, con el foco dentro o si la pestaña no está visible.

export type TipoToast = 'exito' | 'error' | 'aviso' | 'info';

const MAXIMO = 3;
const DURACION = 4000;

interface Temporizador {
    restante: number;
    inicio: number;
    id: number | undefined;
}

const temporizadores = new WeakMap<HTMLElement, Temporizador>();

function contenedor(): HTMLElement | null {
    return document.getElementById('toasts');
}

function icono(nombre: string, tamano: number, clase = ''): string {
    const sprite = contenedor()?.dataset.sprite ?? '/img/iconos.svg';
    return `<svg class="icono ${clase}" width="${tamano}" height="${tamano}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><use href="${sprite}#i-${nombre}"></use></svg>`;
}

function crear(tipo: TipoToast, mensaje: string): HTMLElement {
    const toast = document.createElement('div');
    toast.className = `toast toast-${tipo}`;
    toast.dataset.tipo = tipo;
    toast.setAttribute('role', tipo === 'error' ? 'alert' : 'status');
    toast.innerHTML = `${icono(tipo, 20, 'toast-icono')}<p class="toast-mensaje"></p>`
        + `<button type="button" class="boton-icono" aria-label="Cerrar aviso" data-tooltip="Cerrar aviso" data-cerrar-toast>${icono('cerrar', 18)}</button>`;
    // El mensaje va como texto, nunca como HTML
    toast.querySelector('.toast-mensaje')!.textContent = mensaje;
    return toast;
}

// Los demás toasts se acomodan con suavidad cuando uno sale (técnica FLIP)
function acomodar(caja: HTMLElement, cambio: () => void): void {
    const antes = new Map<HTMLElement, number>();
    caja.querySelectorAll<HTMLElement>('.toast:not([data-saliendo])').forEach((t) => antes.set(t, t.getBoundingClientRect().top));
    cambio();
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    antes.forEach((arriba, t) => {
        if (!t.isConnected) return;
        const diferencia = arriba - t.getBoundingClientRect().top;
        if (diferencia !== 0) {
            t.animate([{ transform: `translateY(${diferencia}px)` }, { transform: 'translateY(0)' }], {
                duration: 220,
                easing: 'cubic-bezier(0.23, 1, 0.32, 1)',
            });
        }
    });
}

export function cerrarToast(toast: HTMLElement): void {
    if (toast.dataset.saliendo !== undefined) return;
    const t = temporizadores.get(toast);
    if (t) window.clearTimeout(t.id);

    const caja = toast.parentElement;
    if (!caja) return;

    // Si el foco estaba en el toast, se pasa al cuerpo para no perderlo
    if (toast.contains(document.activeElement)) (document.activeElement as HTMLElement).blur();

    // Sale de la pila de inmediato (ya no ocupa espacio) y se desvanece hacia la derecha
    const rect = toast.getBoundingClientRect();
    const cajaRect = caja.getBoundingClientRect();
    acomodar(caja, () => {
        toast.style.position = 'absolute';
        toast.style.top = `${rect.top - cajaRect.top}px`;
        toast.style.width = `${rect.width}px`;
        toast.dataset.saliendo = '';
    });

    let quitado = false;
    const quitar = (): void => {
        if (quitado) return;
        quitado = true;
        toast.remove();
    };
    toast.addEventListener('transitionend', quitar, { once: true });
    window.setTimeout(quitar, 300);
}

function iniciarTemporizador(toast: HTMLElement): void {
    if (toast.dataset.tipo === 'error') return;
    const t: Temporizador = { restante: DURACION, inicio: Date.now(), id: undefined };
    t.id = window.setTimeout(() => cerrarToast(toast), t.restante);
    temporizadores.set(toast, t);
}

function pausar(toast: HTMLElement): void {
    const t = temporizadores.get(toast);
    if (!t || t.id === undefined) return;
    window.clearTimeout(t.id);
    t.id = undefined;
    t.restante -= Date.now() - t.inicio;
}

function reanudar(toast: HTMLElement): void {
    const t = temporizadores.get(toast);
    if (!t || t.id !== undefined || toast.dataset.saliendo !== undefined) return;
    t.inicio = Date.now();
    t.id = window.setTimeout(() => cerrarToast(toast), Math.max(t.restante, 1000));
}

function insertar(caja: HTMLElement, toast: HTMLElement): void {
    // El más nuevo va arriba; si ya hay tres, sale el más antiguo
    const visibles = caja.querySelectorAll<HTMLElement>('.toast:not([data-saliendo])');
    if (visibles.length >= MAXIMO) cerrarToast(visibles[visibles.length - 1]);

    toast.dataset.entrando = '';
    acomodar(caja, () => caja.prepend(toast));
    // Se fuerza el cálculo del estilo inicial antes de quitar data-entrando, para que haya transición
    void toast.offsetWidth;
    delete toast.dataset.entrando;
    iniciarTemporizador(toast);
}

export function mostrarToast(mensaje: string, tipo: TipoToast = 'exito'): void {
    const caja = contenedor();
    if (!caja) return;
    insertar(caja, crear(tipo, mensaje));
}

function iniciar(): void {
    const caja = contenedor();
    if (!caja) return;

    // Los avisos que vienen del servidor se vuelven a insertar para animarlos y que se anuncien
    const delServidor = Array.from(caja.querySelectorAll<HTMLElement>('.toast'));
    delServidor.forEach((t) => t.remove());
    delServidor.reverse().forEach((t) => {
        const tipo = (t.dataset.tipo ?? 'info') as TipoToast;
        const mensaje = t.querySelector('.toast-mensaje')?.textContent?.trim() ?? '';
        insertar(caja, crear(tipo, mensaje));
    });

    caja.addEventListener('click', (e) => {
        const boton = (e.target as Element).closest('[data-cerrar-toast]');
        const toast = boton?.closest<HTMLElement>('.toast');
        if (toast) cerrarToast(toast);
    });

    caja.addEventListener('pointerenter', (e) => {
        const toast = (e.target as Element).closest<HTMLElement>('.toast');
        if (toast) pausar(toast);
    }, true);
    caja.addEventListener('pointerleave', (e) => {
        const toast = (e.target as Element).closest<HTMLElement>('.toast');
        if (toast && !toast.contains(document.activeElement)) reanudar(toast);
    }, true);
    caja.addEventListener('focusin', (e) => {
        const toast = (e.target as Element).closest<HTMLElement>('.toast');
        if (toast) pausar(toast);
    });
    caja.addEventListener('focusout', (e) => {
        const toast = (e.target as Element).closest<HTMLElement>('.toast');
        if (toast && !toast.contains(e.relatedTarget as Node | null)) reanudar(toast);
    });

    document.addEventListener('visibilitychange', () => {
        caja.querySelectorAll<HTMLElement>('.toast').forEach((t) => (document.hidden ? pausar(t) : reanudar(t)));
    });

    // Otros scripts pueden pedir un aviso con: document.dispatchEvent(new CustomEvent('toast', { detail: { mensaje, tipo } }))
    document.addEventListener('toast', (e) => {
        const { mensaje, tipo } = (e as CustomEvent<{ mensaje: string; tipo?: TipoToast }>).detail;
        mostrarToast(mensaje, tipo);
    });
}

iniciar();
