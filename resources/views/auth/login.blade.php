@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div class="login-caja tarjeta">
        <h1>{{ config('app.name') }}</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="username">Usuario</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" autofocus required>
            @error('username')
                <div class="error-campo">{{ $message }}</div>
            @enderror

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <div class="error-campo">{{ $message }}</div>
            @enderror

            <button type="submit" class="boton">Entrar</button>
        </form>
    </div>
@endsection
