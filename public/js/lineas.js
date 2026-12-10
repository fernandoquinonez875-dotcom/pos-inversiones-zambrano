// Líneas de detalle (productos de una compra, factura o requisición):
// agregar y quitar filas, y calcular subtotales y total de referencia.
// El total que vale es el que calcula el servidor al guardar.
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-lineas]').forEach(function (caja) {
        var cuerpo = caja.querySelector('[data-lineas-cuerpo]');
        var plantilla = caja.querySelector('template[data-plantilla]');
        var botonAgregar = caja.querySelector('[data-agregar-linea]');
        var totalTexto = caja.querySelector('[data-total]');
        var siguiente = parseInt(caja.dataset.siguiente, 10) || cuerpo.children.length;

        function numero(valor) {
            var n = parseFloat(valor);
            return isNaN(n) ? 0 : n;
        }

        function recalcular() {
            var total = 0;
            cuerpo.querySelectorAll('[data-linea]').forEach(function (fila) {
                var cantidad = fila.querySelector('[data-cantidad]');
                var precio = fila.querySelector('[data-precio]');
                var subtotal = fila.querySelector('[data-subtotal]');
                if (!cantidad || !precio || !subtotal) {
                    return;
                }
                var valor = Math.round(numero(cantidad.value) * numero(precio.value) * 100) / 100;
                subtotal.textContent = valor.toFixed(2);
                total += valor;
            });
            if (totalTexto) {
                totalTexto.textContent = total.toFixed(2);
            }
        }

        botonAgregar.addEventListener('click', function () {
            var html = plantilla.innerHTML.replace(/__I__/g, siguiente);
            siguiente++;
            cuerpo.insertAdjacentHTML('beforeend', html);
            recalcular();
        });

        cuerpo.addEventListener('click', function (e) {
            var boton = e.target.closest('[data-quitar-linea]');
            if (!boton) {
                return;
            }
            // Siempre queda al menos una fila.
            if (cuerpo.querySelectorAll('[data-linea]').length > 1) {
                boton.closest('[data-linea]').remove();
                recalcular();
            }
        });

        // Al escoger un producto se sugiere su precio (si el campo se puede editar).
        cuerpo.addEventListener('change', function (e) {
            if (e.target.matches('[data-producto]')) {
                var opcion = e.target.selectedOptions[0];
                var precio = e.target.closest('[data-linea]').querySelector('[data-precio]');
                if (opcion && opcion.dataset.precio !== undefined && precio) {
                    precio.value = opcion.dataset.precio;
                }
            }
            recalcular();
        });

        cuerpo.addEventListener('input', recalcular);
        recalcular();
    });
});
