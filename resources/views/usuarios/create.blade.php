@extends('layouts.app')

@section('titulo', 'Nuevo usuario')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Nuevo usuario</h1>
    </div>

    <div class="formulario">
        <form method="POST" action="{{ route('usuarios.store') }}" novalidate>
            @csrf
            <p class="nota-obligatorios">Los campos marcados con <span class="campo-obligatorio" aria-hidden="true">*</span> son obligatorios.</p>

            <x-grupo-campos titulo="Datos de acceso" descripcion="El usuario creado tendrá acceso activo inmediatamente.">
                <x-campo etiqueta="Nombre" nombre="name" :obligatorio="true" class="campo-completo">
                    <input type="text" id="name" name="name" maxlength="100" value="{{ old('name') }}" required autofocus>
                </x-campo>

                <x-campo etiqueta="Usuario" nombre="username" :obligatorio="true" ayuda="Letras, números, guiones y guiones bajos.">
                    <input type="text" id="username" name="username" maxlength="50" value="{{ old('username') }}" required>
                </x-campo>

                <x-campo etiqueta="Correo" nombre="email" :obligatorio="true">
                    <input type="email" id="email" name="email" maxlength="150" value="{{ old('email') }}" required>
                </x-campo>
            </x-grupo-campos>

            <x-grupo-campos titulo="Contraseña" descripcion="Debe tener al menos 8 caracteres.">
                <x-campo etiqueta="Contraseña" nombre="password" :obligatorio="true">
                    <input type="password" id="password" name="password" maxlength="100" required>
                </x-campo>

                <x-campo etiqueta="Confirmar contraseña" nombre="password_confirmation" :obligatorio="true">
                    <input type="password" id="password_confirmation" name="password_confirmation" maxlength="100" required>
                </x-campo>
            </x-grupo-campos>

            <div class="formulario-acciones">
                <x-boton :href="route('usuarios.index')" variante="secundario">Cancelar</x-boton>
                <x-boton tipo="submit">Crear usuario</x-boton>
            </div>
        </form>
    </div>
@endsection
