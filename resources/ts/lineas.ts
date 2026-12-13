// Líneas de detalle de compras y requisiciones (componente x-lineas): agregar y quitar productos,
// mostrar la unidad, sugerir el costo y calcular subtotales y total de referencia.
// El total que vale es el que calcula el servidor al guardar.
// Agregar o quitar una línea no se anima: es algo que se hace muchas veces seguidas.
// Facturación usa su propia pantalla (venta.ts).

import { centavos, dinero, numero } from './formato';

const ESPERA_ANUNCIO = 600;

function prepararLineas(raiz: HTMLElement): void {
    const cuerpo = raiz.querySelector<HTMLTableSectionElement>('[data-lineas-cuerpo]');
    const plantilla = raiz.querySelector<HTMLTemplateElement>('template[data-plantilla]');
    const agregar = raiz.querySelector<HTMLButtonElement>('[data-agregar-linea]');
    const limite = raiz.querySelector<HTMLElement>('[data-lineas-limite]');
    const totalTexto = raiz.querySelector<HTMLElement>('[data-total]');
    const anuncio = raiz.querySelector<HTMLElement>('[data-lineas-anuncio]');
    if (!cuerpo || !plantilla || !agregar) return;

    const maximo = Number(raiz.dataset.maximo) || 100;
    let siguiente = Number(raiz.dataset.siguiente) || cuerpo.rows.length;
    let esperaAnuncio: number | undefined;

    const filas = (): HTMLTableRowElement[] => Array.from(cuerpo.querySelectorAll<HTMLTableRowElement>('[data-linea]'));
    const productoDe = (fila: Element) => fila.querySelector<HTMLSelectElement>('select[data-producto]');

    const anunciar = (texto: string, demora = 0): void => {
        window.clearTimeout(esperaAnuncio);
        esperaAnuncio = window.setTimeout(() => {
            if (anuncio) anuncio.textContent = texto;
        }, demora);
    };

    // Subtotal de cada línea y total. Se redondea a centavos igual que el servidor
    const recalcular = (anunciarTotal = false): void => {
        let total = 0;
        for (const fila of filas()) {
            const cantidad = fila.querySelector<HTMLInputElement>('[data-cantidad]');
            const precio = fila.querySelector<HTMLInputElement>('[data-precio]');
            const subtotal = fila.querySelector<HTMLElement>('[data-subtotal]');
            if (!cantidad || !precio || !subtotal) continue;
            const valor = centavos(numero(cantidad.value) * numero(precio.value));
            subtotal.textContent = dinero(valor);
            total += valor;
        }
        if (!totalTexto) return;
        totalTexto.textContent = dinero(centavos(total));
        // Se anuncia cuando la persona deja de escribir, no en cada tecla
        if (anunciarTotal) anunciar(`Total: ${totalTexto.textContent}`, ESPERA_ANUNCIO);
    };

    // Un producto escogido en una línea no aparece disponible en las demás (el servidor tampoco lo acepta)
    const marcarElegidos = (): void => {
        const listas = filas().map(productoDe).filter((s): s is HTMLSelectElement => s !== null);
        const elegidos = new Set(listas.map((s) => s.value).filter(Boolean));
        for (const lista of listas) {
            for (const opcion of Array.from(lista.options)) {
                if (opcion.value) opcion.disabled = elegidos.has(opcion.value) && opcion.value !== lista.value;
            }
        }
    };

    // Siempre queda al menos una línea, y no se pasa del máximo que acepta el servidor
    const actualizarBotones = (): void => {
        const lista = filas();
        for (const fila of lista) {
            const quitar = fila.querySelector<HTMLButtonElement>('[data-quitar-linea]');
            if (quitar) quitar.disabled = lista.length === 1;
        }
        const lleno = lista.length >= maximo;
        agregar.disabled = lleno;
        if (limite) limite.hidden = !lleno;
    };

    // La unidad va en el sufijo de la cantidad (las opciones de la lista también llevan data-unidad)
    const mostrarUnidad = (fila: Element): void => {
        const unidad = fila.querySelector<HTMLElement>('.sufijo[data-unidad]');
        if (unidad) unidad.textContent = productoDe(fila)?.selectedOptions[0]?.dataset.unidad ?? '';
    };

    // El nombre completo del producto se puede consultar con el mouse o con el teclado.
    const describirProducto = (fila: Element): void => {
        const lista = productoDe(fila);
        if (!lista?.hasAttribute('data-producto-ayuda')) return;
        if (lista.value) lista.dataset.tooltip = lista.selectedOptions[0]?.textContent?.trim() ?? '';
        else delete lista.dataset.tooltip;
    };

    // Se sugiere el último costo del producto, salvo que la persona ya haya escrito otro
    const sugerirCosto = (fila: Element): void => {
        const precio = fila.querySelector<HTMLInputElement>('input[data-precio]');
        const costo = productoDe(fila)?.selectedOptions[0]?.dataset.costo;
        if (!precio || costo === undefined) return;
        if (precio.value === '' || precio.value === precio.dataset.sugerido) {
            precio.value = costo;
            precio.dataset.sugerido = costo;
        }
    };

    agregar.addEventListener('click', () => {
        if (filas().length >= maximo) return;
        cuerpo.insertAdjacentHTML('beforeend', plantilla.innerHTML.replace(/__I__/g, String(siguiente++)));
        marcarElegidos();
        actualizarBotones();
        recalcular();
        // Se sigue escribiendo en la línea nueva
        productoDe(cuerpo.lastElementChild!)?.focus();
        anunciar(`Línea agregada. ${filas().length} productos.`);
    });

    cuerpo.addEventListener('click', (e) => {
        const boton = (e.target as Element).closest<HTMLButtonElement>('[data-quitar-linea]');
        const fila = boton?.closest<HTMLTableRowElement>('[data-linea]');
        const lista = filas();
        if (!boton || !fila || boton.disabled || lista.length <= 1) return;

        // El foco pasa a la línea que ocupa su lugar (o a la anterior si era la última)
        const posicion = lista.indexOf(fila);
        const destino = lista[posicion + 1] ?? lista[posicion - 1];
        fila.remove();
        marcarElegidos();
        actualizarBotones();
        recalcular();
        const siguienteQuitar = destino.querySelector<HTMLButtonElement>('[data-quitar-linea]');
        if (siguienteQuitar && !siguienteQuitar.disabled) siguienteQuitar.focus();
        else productoDe(destino)?.focus();
        anunciar(`Producto quitado. Quedan ${filas().length}.`);
    });

    cuerpo.addEventListener('change', (e) => {
        const objetivo = e.target as Element;
        const fila = objetivo.closest('[data-linea]');
        if (fila && objetivo.matches('select[data-producto]')) {
            mostrarUnidad(fila);
            describirProducto(fila);
            sugerirCosto(fila);
            marcarElegidos();
        }
        recalcular(true);
    });

    cuerpo.addEventListener('input', () => recalcular(true));

    marcarElegidos();
    actualizarBotones();
    recalcular();
}

document.querySelectorAll<HTMLElement>('.lineas[data-lineas]').forEach(prepararLineas);
