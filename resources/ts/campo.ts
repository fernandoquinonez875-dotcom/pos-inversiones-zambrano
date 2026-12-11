// Campos con error del servidor: se marcan como inválidos para lectores de pantalla,
// se asocian a su mensaje y el foco va al primer campo con error.
// Funciona con el componente x-campo y con los formularios anteriores (.error-campo).

function controlDe(caja: Element): HTMLElement | null {
    return caja.querySelector<HTMLElement>('input:not([type="hidden"]), select, textarea');
}

function describir(control: HTMLElement, ...ids: (string | undefined)[]): void {
    const lista = ids.filter((id): id is string => Boolean(id) && document.getElementById(id!) !== null);
    if (lista.length) control.setAttribute('aria-describedby', lista.join(' '));
}

const conError: HTMLElement[] = [];

document.querySelectorAll('.campo').forEach((campo) => {
    const control = controlDe(campo);
    if (!control) return;
    const ayuda = campo.querySelector('.campo-ayuda')?.id;
    const error = campo.querySelector('.campo-error')?.id;
    describir(control, error, ayuda);
    if (campo.hasAttribute('data-error')) {
        control.setAttribute('aria-invalid', 'true');
        conError.push(control);
    }
});

document.querySelectorAll<HTMLElement>('.error-campo').forEach((mensaje, i) => {
    const control = mensaje.parentElement ? controlDe(mensaje.parentElement) : null;
    if (!control) return;
    if (!mensaje.id) mensaje.id = `error-campo-${i}`;
    control.setAttribute('aria-invalid', 'true');
    describir(control, mensaje.id);
    conError.push(control);
});

// Primer campo con error según el orden de la página
conError.sort((a, b) => (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1));
conError[0]?.focus();
