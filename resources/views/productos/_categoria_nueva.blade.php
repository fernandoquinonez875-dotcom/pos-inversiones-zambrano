{{-- Formulario pequeño para crear una categoría sin salir de la pantalla --}}
<details class="caja-categoria tarjeta" @if ($errors->categoria->any()) open @endif>
    <summary>¿Falta una categoría? Crearla aquí</summary>

    <form method="POST" action="{{ route('categorias.store') }}">
        @csrf
        <input type="text" name="nombre_categoria" maxlength="100" placeholder="Nombre de la categoría"
               value="{{ old('nombre_categoria') }}" required>
        <button type="submit" class="boton">Guardar categoría</button>
    </form>

    @if ($errors->categoria->has('nombre_categoria'))
        <div class="error-campo">{{ $errors->categoria->first('nombre_categoria') }}</div>
    @endif
</details>
