// Búsqueda y paginación sin recargar la página: pide solo la tabla al servidor.
document.addEventListener('DOMContentLoaded', function () {
    var formulario = document.querySelector('[data-listado-form]');
    var contenedor = document.getElementById('listado');
    if (!formulario || !contenedor) {
        return;
    }

    var temporizador;

    function urlConFiltros() {
        var params = new URLSearchParams(new FormData(formulario));
        Array.from(params.keys()).forEach(function (clave) {
            if (params.get(clave) === '') {
                params.delete(clave);
            }
        });
        var texto = params.toString();
        return formulario.action + (texto ? '?' + texto : '');
    }

    function cargar(url) {
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (respuesta) {
                if (!respuesta.ok) {
                    window.location = url;
                    return null;
                }
                return respuesta.text();
            })
            .then(function (html) {
                if (html !== null) {
                    contenedor.innerHTML = html;
                    history.replaceState(null, '', url);
                }
            });
    }

    formulario.addEventListener('submit', function (e) {
        e.preventDefault();
        cargar(urlConFiltros());
    });

    // Mientras se escribe se espera un momento antes de buscar.
    formulario.addEventListener('input', function (e) {
        if (e.target.name === 'q') {
            clearTimeout(temporizador);
            temporizador = setTimeout(function () {
                cargar(urlConFiltros());
            }, 400);
        }
    });

    formulario.addEventListener('change', function (e) {
        if (e.target.name !== 'q') {
            cargar(urlConFiltros());
        }
    });

    contenedor.addEventListener('click', function (e) {
        var enlace = e.target.closest('.paginacion a');
        if (enlace) {
            e.preventDefault();
            cargar(enlace.href);
        }
    });
});
