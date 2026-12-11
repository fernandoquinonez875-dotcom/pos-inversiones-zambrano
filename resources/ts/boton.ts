// Estados del botón que envía al servidor: reposo, cargando y éxito.
// Al enviar un formulario, su botón (con data-accion) pasa a "cargando": muestra el indicador,
// conserva su ancho y no deja enviar dos veces. Si el navegador vuelve atrás, todo regresa a reposo.

export type EstadoBoton = 'reposo' | 'cargando' | 'exito';

export function cambiarEstado(boton: HTMLElement, estado: EstadoBoton): void {
    if (estado === 'reposo') {
        delete boton.dataset.estado;
        boton.removeAttribute('aria-busy');
        boton.removeAttribute('aria-disabled');
        return;
    }
    boton.dataset.estado = estado;
    boton.setAttribute('aria-busy', estado === 'cargando' ? 'true' : 'false');
    boton.setAttribute('aria-disabled', 'true');
}

// Para acciones que terminan sin recargar la página: check durante 700 ms y vuelve a reposo
export function mostrarExito(boton: HTMLElement, duracion = 700): Promise<void> {
    cambiarEstado(boton, 'exito');
    return new Promise((resolver) => {
        window.setTimeout(() => {
            cambiarEstado(boton, 'reposo');
            resolver();
        }, duracion);
    });
}

document.addEventListener('submit', (e) => {
    const formulario = e.target as HTMLFormElement;
    // Envío cancelado por otro código, o formulario que primero pide confirmación (lo maneja modal.ts)
    if (e.defaultPrevented || formulario.dataset.confirmar !== undefined) return;

    if (formulario.dataset.enviando !== undefined) {
        e.preventDefault();
        return;
    }

    const boton = e.submitter;
    if (boton instanceof HTMLButtonElement && boton.hasAttribute('data-accion')) {
        formulario.dataset.enviando = '';
        cambiarEstado(boton, 'cargando');
    }
});

window.addEventListener('pageshow', (e) => {
    if (!e.persisted) return;
    document.querySelectorAll<HTMLElement>('[data-estado]').forEach((b) => cambiarEstado(b, 'reposo'));
    document.querySelectorAll<HTMLFormElement>('form[data-enviando]').forEach((f) => delete f.dataset.enviando);
});
