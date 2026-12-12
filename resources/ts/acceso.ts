// Pantalla de acceso: mostrar u ocultar la contraseña, pausar el color de las formas
// y, después de demasiados intentos, mantener el botón deshabilitado con una cuenta regresiva.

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

// ---------- Foco en el primer campo con error ----------

// Al volver del servidor con un 422, el cursor se pone donde está el problema.
const primerError = document.querySelector<HTMLInputElement>('.acceso-pastilla[data-error] input');
if (primerError) primerError.focus();

// ---------- Pausar el color de las formas ----------

// El color se mueve solo mientras la pantalla se está viendo y no se está enviando nada.
// Con la pestaña oculta no se ve, y gastar trabajo del navegador ahí no tiene sentido.
const cuerpo = document.querySelector<HTMLElement>('.pagina-invitado');

if (cuerpo) {
    let enviando = false;

    const revisar = (): void => {
        cuerpo.toggleAttribute('data-quieto', enviando || document.hidden);
    };

    document.addEventListener('visibilitychange', revisar);
    document.addEventListener('submit', () => {
        enviando = true;
        revisar();
    });
    // Si el navegador vuelve atrás, la página se reutiliza y el color debe seguir
    window.addEventListener('pageshow', () => {
        enviando = false;
        revisar();
    });

    revisar();
}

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
