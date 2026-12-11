// Pantalla de acceso: mostrar u ocultar la contraseña y, después de demasiados intentos,
// mantener el botón deshabilitado con una cuenta regresiva.

import { cambiarEstado } from './boton';

// ---------- Mostrar u ocultar la contraseña ----------

document.querySelectorAll<HTMLButtonElement>('[data-ver-clave]').forEach((boton) => {
    const campo = boton.parentElement?.querySelector<HTMLInputElement>('input');
    if (!campo) return;

    boton.addEventListener('click', () => {
        const mostrar = campo.type === 'password';
        campo.type = mostrar ? 'text' : 'password';

        const texto = mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña';
        boton.setAttribute('aria-pressed', String(mostrar));
        boton.setAttribute('aria-label', texto);
        boton.dataset.tooltip = texto;
        boton.querySelector('[data-icono-mostrar]')?.toggleAttribute('hidden', mostrar);
        boton.querySelector('[data-icono-ocultar]')?.toggleAttribute('hidden', !mostrar);

        // El cursor vuelve al final del campo para seguir escribiendo
        campo.focus();
        const fin = campo.value.length;
        campo.setSelectionRange(fin, fin);
    });
});

// ---------- Espera después de demasiados intentos ----------

const formulario = document.querySelector<HTMLFormElement>('form[data-espera]');

if (formulario) {
    const boton = formulario.querySelector<HTMLButtonElement>('button[type="submit"]');
    const texto = formulario.querySelector<HTMLElement>('[data-espera-texto]');
    let segundos = Math.max(1, Number.parseInt(formulario.dataset.espera ?? '60', 10) || 60);

    const pintar = (): void => {
        if (texto) texto.textContent = `Podrás intentarlo de nuevo en ${segundos} s.`;
    };

    if (boton) {
        boton.disabled = true;
        boton.setAttribute('aria-disabled', 'true');
        pintar();

        const reloj = window.setInterval(() => {
            segundos -= 1;
            if (segundos > 0) {
                pintar();
                return;
            }
            window.clearInterval(reloj);
            boton.disabled = false;
            cambiarEstado(boton, 'reposo');
            const listo = 'Ya puedes intentarlo de nuevo.';
            if (texto) texto.textContent = listo;
            const anuncio = formulario.querySelector<HTMLElement>('[data-espera-anuncio]');
            if (anuncio) anuncio.textContent = listo;
        }, 1000);
    }
}
