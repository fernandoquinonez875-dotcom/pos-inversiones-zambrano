@extends('layouts.invitado')

@section('titulo', 'Crear cuenta')

@section('contenido')
    <x-tarjeta-acceso titulo="Crear cuenta">
        <p class="acceso-indicacion">
            La cuenta no se activa sola. Un administrador revisa la solicitud antes de darte acceso.
        </p>

        <form method="POST" action="{{ route('registro.store') }}" class="acceso-form" novalidate>
            @csrf

            <x-campo-acceso nombre="name" etiqueta="Nombre completo" icono="usuario"
                            maxlength="100" autocomplete="name" required autofocus />

            <x-campo-acceso nombre="username" etiqueta="Usuario" icono="usuario"
                            maxlength="50" autocomplete="username" autocapitalize="none" spellcheck="false"
                            ayuda="Letras, números, guiones y guiones bajos." required />

            <x-campo-acceso nombre="email" etiqueta="Correo" icono="correo" tipo="email"
                            maxlength="150" autocomplete="email" autocapitalize="none" spellcheck="false" required />

            <x-campo-acceso nombre="password" etiqueta="Contraseña" icono="candado" tipo="password"
                            maxlength="100" autocomplete="new-password"
                            ayuda="Mínimo 8 caracteres." ver required />

            <x-campo-acceso nombre="password_confirmation" etiqueta="Repite la contraseña" icono="candado"
                            tipo="password" maxlength="100" autocomplete="new-password" ver required />

            <x-boton tipo="submit" class="boton-acceso" ancho brillo liquido>
                Enviar solicitud
            </x-boton>
        </form>

        <x-slot:pie>
            <a class="acceso-registro" href="{{ route('login') }}">
                Ya tengo cuenta <x-icono nombre="flecha-derecha" :tamano="16" />
            </a>
        </x-slot:pie>
    </x-tarjeta-acceso>
@endsection
