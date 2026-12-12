// Pantalla "Nueva factura": búsqueda de productos con teclado y ticket con el total.
// Flujo: escribir, flechas para elegir, Enter agrega y lleva a la cantidad; Enter en la cantidad vuelve a buscar.
// Precio, subtotales y total solo se muestran: el servidor los calcula de nuevo al emitir.
// Agregar productos o cambiar cantidades no se anima (se hace cientos de veces al día):
// solo se resalta la fila 150 ms para ver dónde quedó.

import { cantidad as formatoCantidad, centavos, dinero, numero } from './formato';

type Producto = {
    id: number;
    codigo: string;
    nombre: string;
    unidad: string;
    unidades: string;
    precio: number;
    existencia: number;
};

const MAX_RESULTADOS = 50;
const MAX_LINEAS = 100; // lo mismo que acepta el servidor
const ESPERA_ANUNCIO = 600;
// Lo más grande que guarda la base de datos en un subtotal o total: decimal(12,2)
const MAXIMO_MONTO = 9_999_999_999.99;
// Con espacio que no se corta: "L." no queda separado de la cifra al cambiar de línea
const MAXIMO_TEXTO = dinero(MAXIMO_MONTO).replace(/\s/, '\u00a0');

// Sin tildes ni mayúsculas, para que "cafe" encuentre "Café"
function normalizar(texto: string): string {
    return texto.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
}

function unidadPara(producto: Producto, valor: number): string {
    return valor === 1 ? producto.unidad : producto.unidades;
}

function nuevo<K extends keyof HTMLElementTagNameMap>(etiqueta: K, clase: string, texto = ''): HTMLElementTagNameMap[K] {
    const elemento = document.createElement(etiqueta);
    elemento.className = clase;
    elemento.textContent = texto;
    return elemento;
}

function prepararVenta(formulario: HTMLFormElement): void {
    const datos = document.getElementById('catalogo-venta');
    const buscar = formulario.querySelector<HTMLInputElement>('[data-buscar]');
    const resultados = formulario.querySelector<HTMLUListElement>('[data-resultados]');
    const pie = formulario.querySelector<HTMLElement>('[data-resultados-pie]');
    const lista = formulario.querySelector<HTMLOListElement>('[data-lineas]');
    const vacio = formulario.querySelector<HTMLElement>('[data-ticket-vacio]');
    const plantilla = formulario.querySelector<HTMLTemplateElement>('template[data-plantilla-linea]');
    const cuenta = formulario.querySelector<HTMLElement>('[data-cuenta]');
    const totalTexto = formulario.querySelector<HTMLElement>('[data-total]');
    const emitir = formulario.querySelector<HTMLButtonElement>('[data-emitir]');
    const motivo = formulario.querySelector<HTMLElement>('[data-motivo]');
    const anuncio = formulario.querySelector<HTMLElement>('[data-anuncio]');
    const cliente = formulario.querySelector<HTMLInputElement>('#cliente');
    if (!datos || !buscar || !resultados || !pie || !lista || !vacio || !plantilla || !totalTexto || !emitir || !motivo) return;

    const catalogo = JSON.parse(datos.textContent || '[]') as Producto[];
    const porId = new Map(catalogo.map((p) => [p.id, p]));
    const indice = catalogo.map((p) => ({ producto: p, texto: normalizar(`${p.codigo} ${p.nombre}`), codigo: normalizar(p.codigo), nombre: normalizar(p.nombre) }));
    const notaOriginal = motivo.textContent?.trim() ?? '';
    let siguiente = Number(datos.dataset.siguiente) || 1;
    let visibles: Producto[] = [];
    let activo = 0;
    let esperaAnuncio: number | undefined;

    const lineas = (): HTMLLIElement[] => Array.from(lista.querySelectorAll<HTMLLIElement>('[data-linea]'));
    const productoDe = (linea: Element): Producto | undefined =>
        porId.get(Number(linea.querySelector<HTMLInputElement>('[data-producto]')?.value));
    const cantidadDe = (linea: Element): HTMLInputElement => linea.querySelector<HTMLInputElement>('[data-cantidad]')!;
    const lineaDe = (id: number): HTMLLIElement | undefined =>
        lineas().find((l) => l.querySelector<HTMLInputElement>('[data-producto]')?.value === String(id));
    const enTicket = (id: number): number => {
        const linea = lineaDe(id);
        return linea ? Math.max(0, numero(cantidadDe(linea).value)) : 0;
    };

    const anunciar = (texto: string, demora = 0): void => {
        window.clearTimeout(esperaAnuncio);
        esperaAnuncio = window.setTimeout(() => {
            if (anuncio) anuncio.textContent = texto;
        }, demora);
    };

    // ---------- Resultados de la búsqueda ----------

    const opcion = (producto: Producto, posicion: number): HTMLLIElement => {
        const quedan = Math.max(0, centavos(producto.existencia - enTicket(producto.id)));
        const item = nuevo('li', 'venta-resultado');
        item.id = `producto-${producto.id}`;
        item.setAttribute('role', 'option');
        item.dataset.posicion = String(posicion);

        const existencia = quedan > 0
            ? nuevo('span', 'resultado-existencia', `Quedan ${formatoCantidad(quedan)} ${unidadPara(producto, quedan)}`)
            : nuevo('span', 'resultado-existencia resultado-agotado', 'Todo lo que hay ya está en el ticket');

        item.append(
            nuevo('span', 'resultado-nombre recortar', producto.nombre),
            nuevo('span', 'resultado-precio', dinero(producto.precio)),
            nuevo('span', 'resultado-codigo recortar', producto.codigo),
            existencia,
        );
        return item;
    };

    const marcarActivo = (): void => {
        const items = Array.from(resultados.children) as HTMLElement[];
        items.forEach((item, n) => item.setAttribute('aria-selected', String(n === activo)));
        const elegido = items[activo];
        if (elegido) {
            buscar.setAttribute('aria-activedescendant', elegido.id);
            elegido.scrollIntoView({ block: 'nearest' });
        } else {
            buscar.removeAttribute('aria-activedescendant');
        }
    };

    const pintarResultados = (encontrados: number): void => {
        resultados.replaceChildren(...visibles.map(opcion));
        const consulta = buscar.value.trim();
        if (!catalogo.length) pie.textContent = '';
        else if (!encontrados) pie.textContent = `No hay productos con «${consulta}». Prueba con el código o parte del nombre.`;
        else if (encontrados > MAX_RESULTADOS) pie.textContent = `Se muestran ${MAX_RESULTADOS} de ${encontrados}. Escribe más para afinar la búsqueda.`;
        else if (consulta) pie.textContent = encontrados === 1 ? '1 producto encontrado' : `${encontrados} productos encontrados`;
        else pie.textContent = encontrados === 1 ? '1 producto disponible' : `${encontrados} productos disponibles`;
        pie.classList.toggle('venta-resultados-pie-vacio', encontrados === 0 && catalogo.length > 0);
        resultados.hidden = visibles.length === 0;
        marcarActivo();
    };

    // Cuál va primero: código exacto, después lo que empieza con lo escrito y luego el resto (por nombre)
    const buscarProductos = (conservarActivo = false): void => {
        const consulta = normalizar(buscar.value);
        const palabras = consulta.split(/\s+/).filter(Boolean);
        const rango = (e: (typeof indice)[number]): number => {
            if (e.codigo === consulta) return 0;
            if (e.codigo.startsWith(consulta) || e.nombre.startsWith(consulta)) return 1;
            return 2;
        };
        const encontrados = indice.filter((e) => palabras.every((p) => e.texto.includes(p)));
        if (consulta) encontrados.sort((a, b) => rango(a) - rango(b));
        visibles = encontrados.slice(0, MAX_RESULTADOS).map((e) => e.producto);
        if (!conservarActivo) activo = 0;
        activo = Math.min(activo, Math.max(visibles.length - 1, 0));
        pintarResultados(encontrados.length);
    };

    // ---------- Ticket ----------

    const resaltar = (linea: Element): void => {
        const capa = linea.querySelector<HTMLElement>('.ticket-resalte');
        if (!capa) return;
        capa.getAnimations().forEach((a) => a.cancel());
        capa.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 150, easing: 'ease-out' });
    };

    const mostrarError = (linea: Element, texto: string): void => {
        const caja = linea.querySelector<HTMLElement>('[data-error-linea]');
        const control = cantidadDe(linea);
        if (!caja) return;
        caja.hidden = texto === '';
        const mensaje = caja.querySelector('[data-error-texto]');
        if (mensaje) mensaje.textContent = texto;
        if (texto) {
            control.setAttribute('aria-invalid', 'true');
            control.setAttribute('aria-describedby', caja.id);
        } else {
            control.removeAttribute('aria-invalid');
            control.removeAttribute('aria-describedby');
        }
    };

    // El mismo control que hace el servidor: cantidad mayor que 0 y no más de lo que hay
    const revisar = (linea: Element): string => {
        const producto = productoDe(linea);
        const texto = cantidadDe(linea).value.trim();
        const valor = Number(texto);
        if (!producto) return 'Este producto ya no tiene existencia. Quítalo del ticket.';
        if (texto === '' || !Number.isFinite(valor) || valor <= 0) return 'Escribe una cantidad mayor que 0.';
        if (valor > producto.existencia) {
            return `Solo hay ${formatoCantidad(producto.existencia)} ${unidadPara(producto, producto.existencia)}.`;
        }
        if (centavos(valor * producto.precio) > MAXIMO_MONTO) return `El subtotal pasa del máximo que acepta el sistema (${MAXIMO_TEXTO}).`;
        return '';
    };

    const actualizar = (): void => {
        let total = 0;
        let conError = 0;
        const todas = lineas();

        for (const linea of todas) {
            const producto = productoDe(linea);
            const valor = Math.max(0, numero(cantidadDe(linea).value));
            const subtotal = producto ? centavos(valor * producto.precio) : 0;
            total += subtotal;

            const celda = linea.querySelector('[data-subtotal]');
            if (celda) celda.textContent = dinero(subtotal);
            const unidad = linea.querySelector('[data-unidad]');
            if (unidad && producto) unidad.textContent = unidadPara(producto, valor);

            // El error que mandó el servidor se queda hasta que se cambie esa cantidad
            const propio = revisar(linea);
            const servidor = linea.hasAttribute('data-error-servidor')
                ? linea.querySelector('[data-error-texto]')?.textContent?.trim() ?? ''
                : '';
            const error = propio || servidor;
            mostrarError(linea, error);
            if (error) conError++;
        }

        totalTexto.textContent = dinero(centavos(total));
        // Una cifra muy larga se achica para que quepa en una línea
        const largo = totalTexto.textContent.length;
        totalTexto.classList.toggle('ticket-total-largo', largo > 13 && largo <= 16);
        totalTexto.classList.toggle('ticket-total-muy-largo', largo > 16);

        if (cuenta) cuenta.textContent = todas.length === 1 ? '1 producto' : `${todas.length} productos`;
        vacio.hidden = todas.length > 0;

        // Emitir solo se puede con productos y sin cantidades marcadas; se dice por qué
        let razon = '';
        if (!todas.length) razon = 'Agrega al menos un producto para emitir.';
        else if (conError === 1) razon = 'Corrige la cantidad marcada en el ticket.';
        else if (conError > 1) razon = `Corrige las ${conError} cantidades marcadas en el ticket.`;
        else if (centavos(total) > MAXIMO_MONTO) razon = `El total pasa del máximo que acepta el sistema (${MAXIMO_TEXTO}). Divide la venta en dos facturas.`;

        if (emitir.dataset.estado === undefined) {
            if (razon) emitir.setAttribute('aria-disabled', 'true');
            else emitir.removeAttribute('aria-disabled');
        }
        motivo.textContent = razon || notaOriginal;
        motivo.classList.toggle('ticket-nota-aviso', razon !== '' && todas.length > 0);
    };

    const crearLinea = (producto: Producto): HTMLLIElement => {
        const base = plantilla.content.querySelector<HTMLLIElement>('[data-linea]')!;
        const linea = base.cloneNode(true) as HTMLLIElement;
        const clave = String(siguiente++);
        for (const elemento of [linea, ...Array.from(linea.querySelectorAll('*'))]) {
            for (const atributo of Array.from(elemento.attributes)) {
                if (atributo.value.includes('__I__')) atributo.value = atributo.value.replace(/__I__/g, clave);
            }
        }

        linea.querySelector<HTMLInputElement>('[data-producto]')!.value = String(producto.id);
        linea.querySelector('[data-nombre]')!.textContent = producto.nombre;
        linea.querySelector('[data-quitar-linea]')?.setAttribute('aria-label', `Quitar ${producto.nombre}`);
        const etiqueta = linea.querySelector('[data-etiqueta-cantidad]');
        if (etiqueta) etiqueta.textContent = `Cantidad de ${producto.nombre}`;
        linea.querySelector('[data-precio]')!.textContent = dinero(producto.precio);

        const campo = cantidadDe(linea);
        // Se empieza con 1, o con lo que haya si es menos (por ejemplo, media libra)
        campo.value = String(Math.min(1, producto.existencia));
        campo.max = String(producto.existencia);
        return linea;
    };

    const volverABuscar = (): void => {
        buscar.value = '';
        buscarProductos();
        buscar.focus();
    };

    const agregar = (producto: Producto): void => {
        let linea = lineaDe(producto.id);
        if (!linea) {
            if (lineas().length >= MAX_LINEAS) {
                pie.textContent = `El ticket llegó al máximo de ${MAX_LINEAS} productos.`;
                anunciar(pie.textContent);
                return;
            }
            linea = crearLinea(producto);
            lista.append(linea);
            actualizar();
            buscarProductos(true);
            anunciar(`${producto.nombre} agregado. Total: ${totalTexto.textContent}.`);
        } else {
            anunciar(`${producto.nombre} ya está en el ticket. Cambia la cantidad.`);
        }

        resaltar(linea);
        linea.scrollIntoView({ block: 'nearest' });
        const campo = cantidadDe(linea);
        campo.focus();
        campo.select();
    };

    // ---------- Eventos ----------

    buscar.addEventListener('input', () => buscarProductos());

    buscar.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            if (!visibles.length) return;
            activo = e.key === 'ArrowDown' ? Math.min(activo + 1, visibles.length - 1) : Math.max(activo - 1, 0);
            marcarActivo();
        } else if (e.key === 'Enter') {
            e.preventDefault();
            const elegido = visibles[activo];
            if (elegido) agregar(elegido);
            else anunciar(pie.textContent ?? '');
        } else if (e.key === 'Escape' && buscar.value !== '') {
            e.preventDefault();
            volverABuscar();
        }
    });

    // Con el mouse: el clic agrega sin que la búsqueda pierda lo escrito
    resultados.addEventListener('mousedown', (e) => e.preventDefault());
    resultados.addEventListener('click', (e) => {
        const item = (e.target as Element).closest<HTMLElement>('.venta-resultado');
        if (!item) return;
        activo = Number(item.dataset.posicion);
        const elegido = visibles[activo];
        if (elegido) agregar(elegido);
    });

    lista.addEventListener('keydown', (e) => {
        const objetivo = e.target as Element;
        if (!objetivo.matches('[data-cantidad]')) return;
        if (e.key === 'Enter' || e.key === 'Escape') {
            e.preventDefault();
            volverABuscar();
        }
    });

    lista.addEventListener('input', (e) => {
        const linea = (e.target as Element).closest('[data-linea]');
        linea?.removeAttribute('data-error-servidor');
        actualizar();
        buscarProductos(true);
        anunciar(`Total: ${totalTexto.textContent}`, ESPERA_ANUNCIO);
    });

    lista.addEventListener('click', (e) => {
        const boton = (e.target as Element).closest('[data-quitar-linea]');
        const linea = boton?.closest<HTMLLIElement>('[data-linea]');
        if (!linea) return;

        // El foco pasa al Quitar de la línea que ocupa su lugar; si no queda ninguna, a la búsqueda
        const todas = lineas();
        const posicion = todas.indexOf(linea);
        const destino = todas[posicion + 1] ?? todas[posicion - 1];
        const nombre = linea.querySelector('[data-nombre]')?.textContent ?? 'Producto';
        linea.remove();
        actualizar();
        buscarProductos(true);
        if (destino) destino.querySelector<HTMLElement>('[data-quitar-linea]')?.focus();
        else buscar.focus();
        anunciar(`${nombre} quitado. Total: ${totalTexto.textContent}.`);
    });

    // Enter en un campo no emite la factura: solo el botón lo hace
    formulario.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter' || !(e.target instanceof HTMLInputElement)) return;
        if (e.target.matches('[data-buscar], [data-cantidad]')) return;
        e.preventDefault();
        if (e.target === cliente) emitir.focus();
    });

    // Se registra en el formulario: corre antes que boton.ts, que escucha en el documento
    formulario.addEventListener('submit', (e) => {
        if (formulario.dataset.enviando !== undefined) return;
        actualizar();
        if (emitir.getAttribute('aria-disabled') !== 'true') return;

        e.preventDefault();
        const primera = formulario.querySelector<HTMLInputElement>('[data-cantidad][aria-invalid="true"]');
        if (primera) {
            primera.focus();
            primera.select();
        } else {
            buscar.focus();
        }
        anunciar(motivo.textContent ?? '');
    });

    // ---------- Inicio ----------

    if (!catalogo.length) buscar.disabled = true;

    // Líneas que volvieron con error del servidor (por ejemplo, otra venta se llevó la existencia)
    for (const linea of lineas()) {
        const caja = linea.querySelector<HTMLElement>('[data-error-linea]');
        if (caja && !caja.hidden) linea.setAttribute('data-error-servidor', '');
    }

    buscarProductos();
    actualizar();

    // Si el servidor devolvió errores, el foco va al primero; si no, a la búsqueda
    const conError = formulario.querySelector<HTMLInputElement>('input[aria-invalid="true"]');
    if (conError) {
        conError.focus();
        conError.select();
    } else if (!buscar.disabled) {
        buscar.focus();
    }
}

const formularioVenta = document.querySelector<HTMLFormElement>('form[data-venta]');
if (formularioVenta) prepararVenta(formularioVenta);
