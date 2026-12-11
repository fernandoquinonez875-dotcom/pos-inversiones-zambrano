{{-- Ventana modal con <dialog>. Se abre con un botón data-abrir-modal="id" y se cierra con Esc,
     con data-cerrar-modal o al hacer clic fuera. Los botones van en el slot "acciones". --}}
@props(['id', 'titulo', 'mensaje' => null, 'icono' => null, 'peligro' => false])

<dialog id="{{ $id }}" {{ $attributes->merge(['class' => 'modal'.($peligro ? ' modal-peligro' : '')]) }}
        aria-labelledby="{{ $id }}-titulo" @if ($mensaje) aria-describedby="{{ $id }}-mensaje" @endif>
    <div class="modal-cuerpo">
        @if ($icono)
            <span class="modal-icono"><x-icono :nombre="$icono" :tamano="22" /></span>
        @endif
        <h2 class="modal-titulo" id="{{ $id }}-titulo">{{ $titulo }}</h2>
        <p class="modal-mensaje" id="{{ $id }}-mensaje" @if (! $mensaje) hidden @endif>{{ $mensaje }}</p>
        @if ($slot->isNotEmpty())
            <div class="modal-contenido">{{ $slot }}</div>
        @endif
    </div>
    @isset($acciones)
        <div class="modal-acciones">{{ $acciones }}</div>
    @endisset
</dialog>
