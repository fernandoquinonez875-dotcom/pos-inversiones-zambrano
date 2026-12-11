// Modales con <dialog>. showModal() deja inerte el resto de la página (el foco queda adentro)
// y Esc lo cierra. Al cerrar, el foco regresa al botón que lo abrió.
// También maneja la confirmación de formularios con data-confirmar.

import { cambiarEstado } from './boton';

const origenes = new WeakMap<HTMLDialogElement, HTMLElement>();

export function abrirModal(modal: HTMLDialogElement, origen?: Element | null): void {
    if (origen instanceof HTMLElement) origenes.set(modal, origen);
    modal.showModal();
}

export function cerrarModal(modal: HTMLDialogElement): void {
    modal.close();
}

function prepararModal(modal: HTMLDialogElement): void {
    if (modal.dataset.preparado !== undefined) return;
    modal.dataset.preparado = '';

    // Clic fuera de la ventana (sobre el fondo oscuro) la cierra
    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.close();
    });

    modal.addEventListener('close', () => {
        const origen = origenes.get(modal);
        if (origen?.isConnected) origen.focus();
        origenes.delete(modal);
    });

    // El foco da la vuelta dentro de la ventana: no sale a la barra del navegador
    modal.addEventListener('keydown', (e) => {
        if (e.key !== 'Tab') return;
        const enfocables = Array.from(
            modal.querySelectorAll<HTMLElement>('button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'),
        ).filter((el) => el instanceof HTMLElement && el.offsetParent !== null);
        if (!enfocables.length) return;
        const primero = enfocables[0];
        const ultimo = enfocables[enfocables.length - 1];
        if (e.shiftKey && document.activeElement === primero) {
            e.preventDefault();
            ultimo.focus();
        } else if (!e.shiftKey && document.activeElement === ultimo) {
            e.preventDefault();
            primero.focus();
        }
    });
}

document.querySelectorAll<HTMLDialogElement>('dialog.modal').forEach(prepararModal);

// Ventana que debe verse al cargar (por ejemplo, el servidor rechazó lo que se escribió en ella).
// Al cerrarla, el foco va al botón que normalmente la abre.
document.querySelectorAll<HTMLDialogElement>('dialog.modal[data-abrir-al-cargar]').forEach((modal) => {
    abrirModal(modal, document.querySelector(`[data-abrir-modal="${modal.id}"]`));
});

document.addEventListener('click', (e) => {
    const objetivo = e.target as Element;

    const abrir = objetivo.closest<HTMLElement>('[data-abrir-modal]');
    if (abrir) {
        const modal = document.getElementById(abrir.dataset.abrirModal ?? '');
        if (modal instanceof HTMLDialogElement) {
            prepararModal(modal);
            abrirModal(modal, abrir);
        }
        return;
    }

    const cerrar = objetivo.closest<HTMLElement>('[data-cerrar-modal]');
    if (cerrar) cerrar.closest('dialog')?.close();
});

// ---------- Confirmación de formularios ----------

const confirmar = document.getElementById('modal-confirmar') as HTMLDialogElement | null;
let pendiente: HTMLFormElement | null = null;

document.addEventListener('submit', (e) => {
    const formulario = e.target as HTMLFormElement;
    if (!confirmar || formulario.dataset.confirmar === undefined) return;

    e.preventDefault();
    pendiente = formulario;

    const peligro = (formulario.dataset.confirmarTipo ?? 'peligro') === 'peligro';
    const mensaje = formulario.dataset.confirmarMensaje ?? '';
    const parrafo = confirmar.querySelector<HTMLElement>('.modal-mensaje')!;

    confirmar.querySelector('.modal-titulo')!.textContent = formulario.dataset.confirmar || '¿Confirmar?';
    parrafo.textContent = mensaje;
    parrafo.hidden = mensaje === '';
    confirmar.classList.toggle('modal-peligro', peligro);

    const aceptar = confirmar.querySelector<HTMLButtonElement>('[data-confirmar-aceptar]')!;
    aceptar.querySelector('[data-confirmar-verbo]')!.textContent = formulario.dataset.confirmarBoton ?? 'Confirmar';
    aceptar.classList.toggle('boton-peligro', peligro);
    cambiarEstado(aceptar, 'reposo');

    abrirModal(confirmar, e.submitter ?? document.activeElement);
});

if (confirmar) {
    prepararModal(confirmar);

    const aceptar = confirmar.querySelector<HTMLButtonElement>('[data-confirmar-aceptar]');
    aceptar?.addEventListener('click', () => {
        if (!pendiente || aceptar.dataset.estado) return;
        cambiarEstado(aceptar, 'cargando');
        // Se envía directo: sin volver a disparar el evento submit (ya se confirmó)
        HTMLFormElement.prototype.submit.call(pendiente);
    });

    // Esc o Cancelar mientras se envía no deben dejar el botón en "cargando" si el envío no salió
    confirmar.addEventListener('close', () => {
        if (aceptar && aceptar.dataset.estado !== 'cargando') pendiente = null;
    });
}
