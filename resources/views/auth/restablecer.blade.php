@extends('layouts.invitado')

@section('titulo', 'Contraseña nueva')

@section('contenido')
    <x-tarjeta-acceso titulo="Contraseña nueva">
        <p class="acceso-indicacion">
            Escribe la contraseña que vas a usar de ahora en adelante.
        </p>

        <form method="POST" action="{{ route('password.update') }}" class="acceso-form" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <x-campo-acceso nombre="email" etiqueta="Correo" icono="correo" tipo="email"
                            :valor="old('email', $email)" maxlength="150" autocomplete="email"
                            autocapitalize="none" spellcheck="false" required />

            <x-campo-acceso nombre="password" etiqueta="Contraseña nueva" icono="candado" tipo="password"
                            maxlength="100" autocomplete="new-password"
                            ayuda="Mínimo 8 caracteres." ver required autofocus />

            <x-campo-acceso nombre="password_confirmation" etiqueta="Repite la contraseña" icono="candado"
                            tipo="password" maxlength="100" autocomplete="new-password" ver required />

            <x-boton tipo="submit" class="boton-acceso" ancho brillo liquido>
                Guardar contraseña
            </x-boton>
        </form>

        <x-slot:pie>
            <a class="acceso-registro" href="{{ route('login') }}">
                Volver a iniciar sesión <x-icono nombre="flecha-derecha" :tamano="16" />
            </a>
        </x-slot:pie>
    </x-tarjeta-acceso>
@endsection
