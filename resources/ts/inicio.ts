const contadores = document.querySelectorAll<HTMLElement>('[data-conteo]');
const movimientoReducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!movimientoReducido) {
    const entero = new Intl.NumberFormat('en-US');
    const dinero = new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    contadores.forEach((elemento) => {
        const valorFinal = Number(elemento.dataset.valor);
        const esDinero = elemento.dataset.formato === 'dinero';

        if (!Number.isFinite(valorFinal) || valorFinal <= 0) {
            return;
        }

        const inicio = performance.now();
        const actualizar = (ahora: number): void => {
            const avance = Math.min((ahora - inicio) / 500, 1);
            const suavizado = 1 - (1 - avance) ** 3;
            const valor = valorFinal * suavizado;
            const texto = esDinero
                ? `L. ${dinero.format(valor)}`
                : entero.format(Math.round(valor));

            elemento.textContent = texto;

            if (avance < 1) {
                requestAnimationFrame(actualizar);
            } else if (esDinero) {
                elemento.textContent = `L. ${dinero.format(valorFinal)}`;
            } else {
                elemento.textContent = entero.format(valorFinal);
            }
        };

        requestAnimationFrame(actualizar);
    });
}
