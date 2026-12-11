{{-- Ventana para crear una categoría sin salir de la pantalla. Se abre con data-abrir-modal="modal-categoria".
     Si el servidor rechaza el nombre, la ventana se abre sola con el error.
     data-conservar-borrador: antes de enviar se guarda lo escrito en el producto, porque la página se recarga. --}}
<x-modal id="modal-categoria" titulo="Nueva categoría" mensaje="Queda disponible de inmediato en la lista de categorías."
         :data-abrir-al-cargar="$errors->categoria->any()">
    <form method="POST" action="{{ route('categorias.store') }}" id="form-categoria" novalidate
          data-conservar-borrador="form-producto" data-seleccionar-en="categoria_id">
        @csrf
        <x-campo etiqueta="Nombre de la categoría" nombre="nombre_categoria" bolsa="categoria" :obligatorio="true">
            <input type="text" id="nombre_categoria" name="nombre_categoria" maxlength="100" required autofocus
                   value="{{ old('nombre_categoria') }}">
        </x-campo>
    </form>

    <x-slot:acciones>
        <x-boton variante="secundario" data-cerrar-modal>Cancelar</x-boton>
        <x-boton tipo="submit" form="form-categoria">Guardar categoría</x-boton>
    </x-slot:acciones>
</x-modal>
