{{-- Líneas de detalle editables (los productos de una compra o de una requisición).
     lineas.ts agrega y quita filas y calcula los subtotales. Slots:
     encabezado (celdas th de las columnas), el principal (las filas), plantilla (una fila vacía con __I__
     en lugar del índice), pie (opcional, dentro de la tabla) y resumen (debajo de la tabla).
     siguiente: índice para la próxima fila. error: mensaje general de la lista (por ejemplo "Agregue al menos un producto"). --}}
@props(['titulo', 'descripcion' => null, 'siguiente', 'error' => null, 'maximo' => 100])

<section {{ $attributes->class(['lineas']) }} data-lineas data-siguiente="{{ $siguiente }}" data-maximo="{{ $maximo }}" aria-labelledby="lineas-titulo">
    <header class="lineas-cabecera">
        <h2 id="lineas-titulo">{{ $titulo }}</h2>
        @if ($descripcion)
            <p>{{ $descripcion }}</p>
        @endif
    </header>

    @if ($error)
        <p class="lineas-error" role="alert">
            <x-icono nombre="error" :tamano="18" />
            <span>{{ $error }}</span>
        </p>
    @endif

    <div class="lineas-contenedor">
        <table class="tabla tabla-editable">
            <thead>
                <tr>
                    {{ $encabezado }}
                    <th scope="col" class="col-quitar"><span class="solo-lector">Quitar</span></th>
                </tr>
            </thead>
            <tbody data-lineas-cuerpo>
                {{ $slot }}
            </tbody>
            @isset($pie)
                <tfoot>{{ $pie }}</tfoot>
            @endisset
        </table>
    </div>

    @isset($resumen)
        <div class="lineas-resumen">{{ $resumen }}</div>
    @endisset

    <template data-plantilla>{{ $plantilla }}</template>

    <div class="lineas-acciones">
        <x-boton variante="secundario" icono="agregar" data-agregar-linea>Agregar producto</x-boton>
        <p class="lineas-limite" data-lineas-limite hidden>Se llegó al máximo de {{ $maximo }} productos.</p>
    </div>

    {{-- Lo que cambia sin recargar (total, línea agregada o quitada) se anuncia aquí --}}
    <p class="solo-lector" aria-live="polite" data-lineas-anuncio></p>
</section>
