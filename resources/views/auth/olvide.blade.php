@extends('layouts.invitado')

@section('titulo', 'Recuperar contraseña')

@section('contenido')
    <x-tarjeta-acceso titulo="Recuperar contraseña">
        <p class="acceso-indicacion">
            Escribe tu correo y te enviamos un enlace para poner una contraseña nueva.
        </p>

        @if (session('enviado'))
            <p class="acceso-aviso" role="status">
                <x-icono nombre="info" :tamano="20" />
                <span>{{ session('enviado') }}</span>
            </p>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="acceso-form" novalidate>
            @csrf

            <x-campo-acceso nombre="email" etiqueta="Correo" icono="correo" tipo="email"
                            maxlength="150" autocomplete="email" autocapitalize="none" spellcheck="false"
                            required autofocus />

            <x-boton tipo="submit" class="boton-acceso" ancho brillo liquido>
                Enviar enlace
            </x-boton>
        </form>

        <x-slot:pie>
            <a class="acceso-registro" href="{{ route('login') }}">
                Volver a iniciar sesión <x-icono nombre="flecha-derecha" :tamano="16" />
            </a>
        </x-slot:pie>
    </x-tarjeta-acceso>
@endsection
