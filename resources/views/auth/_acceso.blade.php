{{-- Inicio de sesión. La usan el login y las páginas de sesión expirada (419) y demasiados intentos (429).
     Recibe opcionalmente: $aviso (texto), $tipoAviso (info | atencion), $espera (segundos con el botón deshabilitado)
     y $usuario (para conservar lo escrito cuando no hay old(), como en el 429). --}}
@php
    $aviso = $aviso ?? session('solicitud');
    $tipoAviso = $tipoAviso ?? 'info';
    $espera = $espera ?? null;
    $usuario = $usuario ?? old('username');
    $mensajeError = $errors->first('username') ?: $errors->first('password');
    // Si ya escribió el usuario, el foco va a la contraseña; si no, al usuario
    $foco = filled($usuario) ? 'password' : 'username';
@endphp

<x-tarjeta-acceso titulo="Iniciar sesión">
    @if ($aviso)
        <p class="acceso-aviso acceso-aviso-{{ $tipoAviso }}" role="status">
            <x-icono :nombre="$tipoAviso === 'atencion' ? 'aviso' : 'info'" :tamano="20" />
            <span>{{ $aviso }}</span>
        </p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="acceso-form"
          @if ($espera) data-espera="{{ $espera }}" @endif novalidate>
        @csrf

        <div class="acceso-campo">
            <label for="username" class="acceso-etiqueta">Usuario</label>
            <div class="acceso-pastilla" @if ($mensajeError) data-error @endif>
                <x-icono nombre="usuario" :tamano="20" class="acceso-pastilla-icono" />
                <input type="text" id="username" name="username" value="{{ $usuario }}" maxlength="50"
                       autocomplete="username" autocapitalize="none" spellcheck="false" required
                       @if ($mensajeError) aria-invalid="true" aria-describedby="acceso-error" @endif
                       @if ($foco === 'username') autofocus @endif>
            </div>
        </div>

        <div class="acceso-campo">
            <label for="password" class="acceso-etiqueta">Contraseña</label>
            <div class="acceso-pastilla" @if ($mensajeError) data-error @endif>
                <x-icono nombre="candado" :tamano="20" class="acceso-pastilla-icono" />
                <input type="password" id="password" name="password" maxlength="100"
                       autocomplete="current-password" required
                       @if ($mensajeError) aria-invalid="true" aria-describedby="acceso-error" @endif
                       @if ($foco === 'password') autofocus @endif>
                <button type="button" class="acceso-ver-clave" data-ver-clave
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

        <x-boton tipo="submit" class="boton-acceso" ancho brillo liquido>
            Iniciar sesión
        </x-boton>
        {{-- La cuenta regresiva se ve pero no se lee cada segundo; solo se anuncia cuando termina --}}
        <p class="acceso-espera" data-espera-texto aria-hidden="true"></p>
        <p class="solo-lector" data-espera-anuncio aria-live="polite"></p>

        <a class="acceso-enlace" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
    </form>

    <x-slot:pie>
        <a class="acceso-registro" href="{{ route('registro') }}">
            Crear cuenta <x-icono nombre="flecha-derecha" :tamano="16" />
        </a>
    </x-slot:pie>
</x-tarjeta-acceso>
