{{-- Página de error sin sesión: tarjeta con el logo sobre el fondo oscuro del inicio de sesión.
     Recibe $titulo, $mensaje y $codigo. El botón lleva al inicio: si no hay sesión, de ahí pasa al login. --}}
<main class="error-invitado">
    <img src="{{ asset('img/logo-iz-arco.png') }}" alt="Inversiones Zambrano #1" class="error-invitado-logo" width="112" height="112">
    <h1>{{ $titulo }}</h1>
    <p class="error-invitado-mensaje">{{ $mensaje }}</p>
    <x-boton :href="url('/')" icono="inicio">Ir al inicio</x-boton>
    <p class="error-codigo">Código del error: {{ $codigo }}</p>
</main>
