// Listado de un módulo: búsqueda mientras se escribe, filtros y paginación sin recargar la página.
// Se pide al servidor solo el resultado (el controlador lo devuelve cuando la petición es AJAX).
// Sin JavaScript todo sigue funcionando: el formulario y los enlaces recargan la página.

const ESPERA_BUSQUEDA = 300;
// El skeleton solo aparece si la respuesta tarda; así no parpadea en respuestas rápidas
const ESPERA_SKELETON = 150;

function prepararListado(raiz: HTMLElement): void {
    const formulario = raiz.querySelector<HTMLFormElement>('[data-listado-filtros]');
    const resultado = raiz.querySelector<HTMLElement>('[data-listado-resultado]');
    const plantillaCargando = raiz.querySelector<HTMLTemplateElement>('template[data-listado-cargando]');
    const plantillaError = raiz.querySelector<HTMLTemplateElement>('template[data-listado-error]');
    const plantillaErrorCampo = raiz.querySelector<HTMLTemplateElement>('template[data-listado-error-campo]');
    const anuncio = raiz.querySelector<HTMLElement>('[data-listado-anuncio]');
    if (!formulario || !resultado) return;

    // Con JavaScript la tabla se actualiza sola: el botón Buscar ya no hace falta
    formulario.querySelectorAll<HTMLElement>('[data-solo-sin-js]').forEach((el) => {
        el.hidden = true;
    });

    let controlador: AbortController | null = null;
    let esperaBusqueda: number | undefined;
    let esperaSkeleton: number | undefined;
    let ultimaUrl = window.location.href;
    // Último resultado bueno: se vuelve a él si un filtro no es válido
    let ultimoResultado = resultado.innerHTML;

    // URL con los filtros que tienen valor
    const urlConFiltros = (): string => {
        const parametros = new URLSearchParams();
        new FormData(formulario).forEach((valor, clave) => {
            if (typeof valor === 'string' && valor.trim() !== '') parametros.append(clave, valor.trim());
        });
        const texto = parametros.toString();
        return formulario.action + (texto ? `?${texto}` : '');
    };

    // Skeleton con tantas filas como había, y la altura anterior para que nada salte
    const mostrarCargando = (): void => {
        if (!plantillaCargando) return;
        const filas = resultado.querySelectorAll('.tabla tbody tr').length || 5;
        const tablaActual = resultado.querySelector<HTMLTableElement>('.tabla');
        const anchos = Array.from(resultado.querySelectorAll<HTMLElement>('.tabla thead th'), (th) => th.offsetWidth);
        resultado.style.minHeight = `${resultado.offsetHeight}px`;

        const copia = plantillaCargando.content.cloneNode(true) as DocumentFragment;
        const cuerpo = copia.querySelector('tbody');
        if (cuerpo) {
            const modelo = Array.from(cuerpo.rows);
            modelo.slice(filas).forEach((fila) => fila.remove());
            for (let i = modelo.length; i < filas; i++) cuerpo.append(modelo[i % modelo.length].cloneNode(true));
        }

        // Las columnas del skeleton toman el ancho de las reales para que nada se mueva
        const tablaCopia = copia.querySelector<HTMLTableElement>('.tabla');
        const encabezados = copia.querySelectorAll<HTMLElement>('thead th');
        if (tablaActual && tablaCopia && encabezados.length === anchos.length) {
            tablaCopia.style.tableLayout = 'fixed';
            tablaCopia.style.width = `${tablaActual.offsetWidth}px`;
            encabezados.forEach((th, i) => {
                th.style.width = `${anchos[i]}px`;
            });
        }
        resultado.replaceChildren(copia);
    };

    const mostrarError = (): void => {
        if (!plantillaError) return;
        resultado.replaceChildren(plantillaError.content.cloneNode(true));
    };

    // Errores de los filtros (por ejemplo "Hasta" antes que "Desde"): debajo de cada campo, como en un formulario
    const quitarErroresCampos = (): void => {
        formulario.querySelectorAll('.campo[data-error]').forEach((campo) => {
            campo.removeAttribute('data-error');
            campo.querySelector('.campo-error')?.remove();
            const control = campo.querySelector('input, select');
            control?.removeAttribute('aria-invalid');
            control?.removeAttribute('aria-describedby');
        });
    };

    // Devuelve false si algún error no corresponde a un campo visible
    const mostrarErroresCampos = (errores: Record<string, string[]>): boolean => {
        if (!plantillaErrorCampo) return false;
        const mensajes: string[] = [];
        for (const [nombre, lista] of Object.entries(errores)) {
            const control = formulario.querySelector<HTMLElement>(`[name="${CSS.escape(nombre)}"]`);
            const campo = control?.closest('.campo');
            if (!control || !campo) return false;

            const error = plantillaErrorCampo.content.firstElementChild!.cloneNode(true) as HTMLElement;
            error.id = `${control.id}-error`;
            error.querySelector('span')!.textContent = lista[0];
            campo.append(error);
            campo.setAttribute('data-error', '');
            control.setAttribute('aria-invalid', 'true');
            control.setAttribute('aria-describedby', error.id);
            mensajes.push(lista[0]);
        }
        if (anuncio) anuncio.textContent = mensajes.join(' ');
        return mensajes.length > 0;
    };

    // Lectores de pantalla: "Mostrando 1-10 de 48 productos" o el título del estado vacío
    const anunciar = (): void => {
        const resumen = resultado.querySelector<HTMLElement>('[data-listado-resumen]');
        const origen = resumen?.querySelector('.estado-titulo') ?? resumen;
        if (anuncio) anuncio.textContent = origen?.textContent?.replace(/\s+/g, ' ').trim() ?? '';
    };

    // Al cambiar de página el foco va a la tabla, para seguir con el teclado desde ahí
    const enfocarResultado = (): void => {
        const destino = resultado.querySelector<HTMLElement>('.tabla-contenedor[tabindex]') ?? resultado;
        if (destino === resultado) resultado.tabIndex = -1;
        destino.focus({ preventScroll: true });
        if (raiz.getBoundingClientRect().top < 0) raiz.scrollIntoView({ block: 'start' });
    };

    const cargar = async (url: string, enfocar = false): Promise<void> => {
        window.clearTimeout(esperaBusqueda);
        window.clearTimeout(esperaSkeleton);
        // Si ya había una petición en camino se cancela: solo cuenta la última
        controlador?.abort();
        const actual = new AbortController();
        controlador = actual;
        ultimaUrl = url;

        raiz.setAttribute('aria-busy', 'true');
        esperaSkeleton = window.setTimeout(mostrarCargando, ESPERA_SKELETON);

        try {
            const respuesta = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: actual.signal,
            });

            // Sesión vencida: se navega normal para que el servidor lleve al inicio de sesión
            if (respuesta.status === 401 || respuesta.status === 419 || respuesta.redirected) {
                window.location.href = respuesta.redirected ? respuesta.url : url;
                return;
            }
            // Filtro no válido: se queda la tabla anterior y el error se ve debajo del campo
            if (respuesta.status === 422) {
                const datos = (await respuesta.json()) as { errors?: Record<string, string[]> };
                window.clearTimeout(esperaSkeleton);
                quitarErroresCampos();
                if (!mostrarErroresCampos(datos.errors ?? {})) throw new Error('Filtro no válido');
                // Solo si el skeleton o un error ya ocuparon su lugar
                if (resultado.querySelector('.tabla-cargando, .estado-error')) resultado.innerHTML = ultimoResultado;
                return;
            }
            if (!respuesta.ok) throw new Error(`Respuesta ${respuesta.status}`);

            const html = await respuesta.text();
            window.clearTimeout(esperaSkeleton);
            quitarErroresCampos();
            resultado.innerHTML = html;
            ultimoResultado = html;
            history.replaceState(history.state, '', url);
            anunciar();
            if (enfocar) enfocarResultado();
        } catch {
            if (actual.signal.aborted) return;
            window.clearTimeout(esperaSkeleton);
            mostrarError();
        } finally {
            if (controlador === actual) {
                raiz.removeAttribute('aria-busy');
                resultado.style.minHeight = '';
            }
        }
    };

    // Deja los filtros como al entrar sin criterios
    const limpiarFiltros = (): void => {
        Array.from(formulario.elements).forEach((campo) => {
            if (campo instanceof HTMLSelectElement) campo.selectedIndex = 0;
            else if (campo instanceof HTMLInputElement && campo.type === 'checkbox') campo.checked = false;
            else if (campo instanceof HTMLInputElement && campo.type !== 'hidden') campo.value = '';
        });
    };

    // Rango de fechas: el calendario de "hasta" no deja escoger antes de "desde", y al revés
    const desde = formulario.querySelector<HTMLInputElement>('[data-rango="desde"]');
    const hasta = formulario.querySelector<HTMLInputElement>('[data-rango="hasta"]');
    const ajustarRango = (): void => {
        if (!desde || !hasta) return;
        hasta.min = desde.value;
        desde.max = hasta.value;
    };

    // Si "hasta" quedó antes que "desde" se avisa aquí mismo y no se consulta al servidor
    const rangoValido = (): boolean => {
        if (!desde?.value || !hasta?.value || hasta.value >= desde.value) return true;
        quitarErroresCampos();
        mostrarErroresCampos({ [hasta.name]: [hasta.dataset.rangoMensaje ?? 'Revisa las fechas.'] });
        return false;
    };

    const aplicarFiltros = (): void => {
        if (rangoValido()) void cargar(urlConFiltros());
    };

    formulario.addEventListener('submit', (e) => {
        e.preventDefault();
        aplicarFiltros();
    });

    // Búsqueda mientras se escribe, con una pequeña espera
    formulario.addEventListener('input', (e) => {
        if ((e.target as HTMLInputElement).name !== 'q') return;
        window.clearTimeout(esperaBusqueda);
        esperaBusqueda = window.setTimeout(aplicarFiltros, ESPERA_BUSQUEDA);
    });

    // Los filtros se aplican apenas cambian
    formulario.addEventListener('change', (e) => {
        if ((e.target as HTMLInputElement).name === 'q') return;
        ajustarRango();
        aplicarFiltros();
    });

    raiz.addEventListener('click', (e) => {
        // Ctrl o clic central abren en otra pestaña como cualquier enlace
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const objetivo = e.target as Element;

        const limpiar = objetivo.closest<HTMLAnchorElement>('a[data-listado-limpiar]');
        if (limpiar) {
            e.preventDefault();
            limpiarFiltros();
            ajustarRango();
            void cargar(limpiar.href);
            formulario.querySelector<HTMLInputElement>('input[name="q"]')?.focus();
            return;
        }

        const pagina = objetivo.closest<HTMLAnchorElement>('.paginacion a');
        if (pagina) {
            e.preventDefault();
            void cargar(pagina.href, true);
            return;
        }

        if (objetivo.closest('[data-reintentar]')) void cargar(ultimaUrl);
    });
}

document.querySelectorAll<HTMLElement>('[data-listado]').forEach(prepararListado);
