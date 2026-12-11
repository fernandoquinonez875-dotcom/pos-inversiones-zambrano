{{-- Mensajes que deja el servidor después de una acción. Se muestran como toasts;
     sin JavaScript quedan visibles en la esquina igual. --}}
<div class="toasts" id="toasts" data-sprite="{{ asset('img/iconos.svg') }}">
    @if (session('exito'))
        <x-toast tipo="exito">{{ session('exito') }}</x-toast>
    @endif
    @if (session('error'))
        <x-toast tipo="error">{{ session('error') }}</x-toast>
    @endif
    {{-- Errores de reglas de negocio (por ejemplo, una compra ya recibida) --}}
    @error('general')
        <x-toast tipo="error">{{ $message }}</x-toast>
    @enderror
</div>
