// Diferencia de referencia. El servidor vuelve a calcularla al cerrar la caja.
import { dinero } from './formato';

document.querySelectorAll<HTMLElement>('[data-cierre]').forEach((contenedor) => {
    const campo = contenedor.querySelector<HTMLInputElement>('[data-esperado]');
    const importe = contenedor.querySelector<HTMLElement>('[data-cierre-importe]');
    const estado = contenedor.querySelector<HTMLElement>('[data-cierre-estado]');
    if (!campo || !importe || !estado) return;

    const esperado = Number(campo.dataset.esperado);

    function mostrar(): void {
        if (!campo || !importe || !estado) return;
        const contado = campo.valueAsNumber;
        const vacio = campo.value === '' && !campo.validity.badInput;
        const valido = !vacio && campo.validity.valid && Number.isFinite(contado) && Number.isFinite(esperado);
        const diferencia = valido ? (Math.round(contado * 100) - Math.round(esperado * 100)) / 100 : 0;
        const tipo = diferencia < 0 ? 'faltante' : diferencia > 0 ? 'sobrante' : 'cuadrado';
        const colores = { faltante: 'peligro', sobrante: 'atencion', cuadrado: 'exito' };

        importe.textContent = valido ? dinero(diferencia) : '—';
        importe.classList.toggle('cifra-larga', valido && Math.abs(diferencia) >= 1000000);
        estado.className = 'badge badge-' + (valido ? colores[tipo] : 'neutro');
        estado.textContent = valido ? tipo[0].toUpperCase() + tipo.slice(1) : vacio ? 'Sin contar' : 'Revisa el monto';
    }

    campo.addEventListener('input', mostrar);
    window.addEventListener('pageshow', mostrar);
    mostrar();
});
