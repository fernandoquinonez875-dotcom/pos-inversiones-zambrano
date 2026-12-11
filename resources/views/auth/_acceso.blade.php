{{-- Pantalla de acceso: marca a la izquierda y formulario a la derecha.
     La usan el login y las páginas de sesión expirada (419) y demasiados intentos (429).
     Recibe opcionalmente: $aviso (texto), $tipoAviso (info | atencion), $espera (segundos con el botón deshabilitado)
     y $usuario (para conservar lo escrito cuando no hay old(), como en el 429). --}}
@php
    $aviso = $aviso ?? null;
    $tipoAviso = $tipoAviso ?? 'info';
    $espera = $espera ?? null;
    $usuario = $usuario ?? old('username');
    $mensajeError = $errors->first('username') ?: $errors->first('password');
    // Si ya escribió el usuario, el foco va a la contraseña; si no, al usuario
    $foco = filled($usuario) ? 'password' : 'username';
@endphp

<main class="acceso">
    <section class="acceso-marca">
        {{-- Forma orgánica, círculos decorativos y logo en un mismo dibujo, para que no se desalineen --}}
        <svg class="acceso-dibujo" viewBox="0 0 600 800" preserveAspectRatio="xMaxYMid slice" role="img" aria-label="Inversiones Zambrano #1">
            <circle class="circulo-azul" cx="110" cy="150" r="64" />
            <circle class="circulo-rojo" cx="70" cy="590" r="28" />
            <path class="acceso-forma"
                  d="M600 24C520 16 424 56 372 136C318 220 344 300 300 372C252 452 168 504 186 606C204 708 326 762 448 772C522 778 570 790 600 800Z" />
            <circle class="circulo-azul" cx="540" cy="700" r="46" />
            <circle class="circulo-naranja" cx="236" cy="96" r="20" />
            <image href="{{ asset('img/logo-iz-arco-login.png') }}" x="282" y="314" width="236" height="173" />
        </svg>
        <p class="acceso-negocio">Inversiones Zambrano #1</p>
    </section>

    <section class="acceso-panel">
        <div class="acceso-contenido">
            <h1>Iniciar sesión</h1>
            <p class="acceso-indicacion">Ingresa con tu usuario y contraseña.</p>

            @if ($aviso)
                <p class="acceso-aviso acceso-aviso-{{ $tipoAviso }}" role="status">
                    <x-icono :nombre="$tipoAviso === 'atencion' ? 'aviso' : 'info'" :tamano="20" />
                    <span>{{ $aviso }}</span>
                </p>
            @endif

            <form method="POST" action="{{ route('login') }}" class="acceso-formulario"
                  @if ($espera) data-espera="{{ $espera }}" @endif novalidate>
                @csrf

                <div class="campo campo-oscuro">
                    <label for="username" class="campo-etiqueta">Usuario</label>
                    <input type="text" id="username" name="username" value="{{ $usuario }}" maxlength="50"
                           autocomplete="username" autocapitalize="none" spellcheck="false" required
                           @if ($mensajeError) aria-invalid="true" aria-describedby="acceso-error" @endif
                           @if ($foco === 'username') autofocus @endif>
                </div>

                <div class="campo campo-oscuro">
                    <label for="password" class="campo-etiqueta">Contraseña</label>
                    <div class="campo-clave">
                        <input type="password" id="password" name="password" maxlength="100" autocomplete="current-password" required
                               @if ($mensajeError) aria-invalid="true" aria-describedby="acceso-error" @endif
                               @if ($foco === 'password') autofocus @endif>
                        <button type="button" class="campo-clave-ver" data-ver-clave
                                aria-label="Mostrar contraseña" aria-pressed="false" data-tooltip="Mostrar contraseña">
                            <x-icono nombre="ver" :tamano="20" data-icono-mostrar />
                            <x-icono nombre="ocultar" :tamano="20" data-icono-ocultar hidden />
                        </button>
                    </div>
                </div>

                {{-- Mensaje genérico: no dice cuál de los dos campos falló --}}
                @if ($mensajeError)
                    <p class="acceso-error" id="acceso-error" role="alert">
                        <x-icono nombre="error" :tamano="18" />
                        <span>{{ $mensajeError }}</span>
                    </p>
                @endif

                <x-boton tipo="submit" class="boton-acceso" ancho brillo>
                    Iniciar sesión
                </x-boton>
                {{-- La cuenta regresiva se ve pero no se lee cada segundo; solo se anuncia cuando termina --}}
                <p class="acceso-espera" data-espera-texto aria-hidden="true"></p>
                <p class="solo-lector" data-espera-anuncio aria-live="polite"></p>
            </form>
        </div>
    </section>
</main>
