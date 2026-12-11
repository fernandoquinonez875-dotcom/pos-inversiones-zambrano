// Conserva lo escrito en un formulario cuando otro formulario de la misma página recarga la página.
// Caso de uso: crear una categoría desde "Nuevo producto" sin perder los datos del producto.
// El formulario que se envía lleva data-conservar-borrador="id-del-otro-formulario" y, opcionalmente,
// data-seleccionar-en="campo" para dejar elegida la opción recién creada en esa lista.

const CLAVE = 'borrador-formulario';
// Solo se restaura si la página vuelve enseguida; un borrador viejo no debe aparecer otro día
const VIGENCIA = 60_000;

type Borrador = {
    ruta: string;
    formulario: string;
    valores: Record<string, string>;
    seleccionar?: { campo: string; texto: string };
    hora: number;
};

type Control = HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement;

// Campos que vale la pena guardar: los del usuario, no el token ni el método
function controles(formulario: HTMLFormElement): Control[] {
    return Array.from(formulario.elements).filter(
        (c): c is Control =>
            (c instanceof HTMLInputElement || c instanceof HTMLSelectElement || c instanceof HTMLTextAreaElement) &&
            c.name !== '' && !c.name.startsWith('_') && c.type !== 'hidden' && !c.hasAttribute('readonly'),
    );
}

document.addEventListener('submit', (e) => {
    const origen = e.target as HTMLFormElement;
    const destino = document.getElementById(origen.dataset.conservarBorrador ?? '');
    if (!(destino instanceof HTMLFormElement)) return;

    const valores: Record<string, string> = {};
    controles(destino).forEach((c) => {
        valores[c.name] = c instanceof HTMLInputElement && c.type === 'checkbox' ? (c.checked ? '1' : '') : c.value;
    });

    const texto = origen.querySelector<HTMLInputElement>('input[type="text"]')?.value.trim() ?? '';
    const borrador: Borrador = {
        ruta: window.location.pathname,
        formulario: destino.id,
        valores,
        seleccionar: origen.dataset.seleccionarEn && texto ? { campo: origen.dataset.seleccionarEn, texto } : undefined,
        hora: Date.now(),
    };
    sessionStorage.setItem(CLAVE, JSON.stringify(borrador));
});

function restaurar(): void {
    const guardado = sessionStorage.getItem(CLAVE);
    if (!guardado) return;
    sessionStorage.removeItem(CLAVE);

    let borrador: Borrador;
    try {
        borrador = JSON.parse(guardado) as Borrador;
    } catch {
        return;
    }
    if (borrador.ruta !== window.location.pathname || Date.now() - borrador.hora > VIGENCIA) return;

    const formulario = document.getElementById(borrador.formulario);
    if (!(formulario instanceof HTMLFormElement)) return;

    controles(formulario).forEach((c) => {
        if (!(c.name in borrador.valores)) return;
        const valor = borrador.valores[c.name];
        if (c instanceof HTMLInputElement && c.type === 'checkbox') c.checked = valor !== '';
        else c.value = valor;
    });

    // Si la opción nueva ya existe en la lista (se creó bien), queda elegida
    if (borrador.seleccionar) {
        const lista = formulario.elements.namedItem(borrador.seleccionar.campo);
        if (lista instanceof HTMLSelectElement) {
            const buscado = borrador.seleccionar.texto.toLocaleLowerCase('es');
            const opcion = Array.from(lista.options).find((o) => o.text.trim().toLocaleLowerCase('es') === buscado);
            if (opcion) lista.value = opcion.value;
        }
    }
}

restaurar();
