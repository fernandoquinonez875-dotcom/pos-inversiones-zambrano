{{-- Toast. Tipos: exito, error, aviso, info. El error usa role="alert" y no se cierra solo.
     toast.ts crea los mismos elementos cuando el aviso nace en el navegador. --}}
@props(['tipo' => 'exito'])

<div {{ $attributes->merge(['class' => 'toast toast-'.$tipo]) }} role="{{ $tipo === 'error' ? 'alert' : 'status' }}" data-tipo="{{ $tipo }}">
    <x-icono :nombre="$tipo" :tamano="20" class="toast-icono" />
    <p class="toast-mensaje">{{ $slot }}</p>
    <button type="button" class="boton-icono" aria-label="Cerrar aviso" data-tooltip="Cerrar aviso" data-cerrar-toast>
        <x-icono nombre="cerrar" :tamano="18" />
    </button>
</div>
