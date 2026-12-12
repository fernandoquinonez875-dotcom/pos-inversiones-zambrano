{{-- Tarjeta de las pantallas sin sesión: una mitad decorativa y la otra con el contenido.
     La usan el login, crear cuenta y las dos pantallas de recuperar la contraseña.
     Cada forma tiene un color base y, dentro, manchas que se desplazan despacio:
     lo que se mueve es el color, la forma queda quieta. --}}
@props(['titulo'])

<main class="acceso">
    <div class="acceso-tarjeta">
        <div class="acceso-deco" aria-hidden="true">
            <span class="acceso-anillo"></span>
            <span class="liquido liquido-grande"></span>
            <span class="liquido liquido-circulo"></span>
            <span class="liquido liquido-pastilla"></span>
            <span class="liquido liquido-naranja"></span>
        </div>

        <section class="acceso-formulario">
            <div class="acceso-contenido">
                <img class="acceso-logo" src="{{ asset('img/logo-iz-arco-login.png') }}"
                     alt="Inversiones Zambrano #1" width="472" height="346">

                <h1>{{ $titulo }}</h1>

                {{ $slot }}
            </div>

            @isset($pie)
                {{ $pie }}
            @endisset
        </section>
    </div>
</main>
