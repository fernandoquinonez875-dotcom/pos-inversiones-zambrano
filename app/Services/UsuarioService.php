<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Reglas de los usuarios. Recibe datos ya validados.
class UsuarioService
{
    // Una cuenta creada desde el login nace pendiente: no puede entrar hasta que la aprueben.
    // El estado lo pone aquí el servidor; nunca viene del formulario.
    public function registrarSolicitud(array $datos): User
    {
        return DB::transaction(function () use ($datos) {
            $usuario = new User();
            $usuario->name = $datos['name'];
            $usuario->username = $datos['username'];
            $usuario->email = $datos['email'];
            $usuario->password = Hash::make($datos['password']);
            $usuario->estado = 'pendiente';
            $usuario->save();

            return $usuario;
        });
    }

    public function crearUsuario(array $datos): User
    {
        return DB::transaction(function () use ($datos) {
            $usuario = new User();
            $usuario->name = $datos['name'];
            $usuario->username = $datos['username'];
            $usuario->email = $datos['email'];
            $usuario->password = Hash::make($datos['password']);
            $usuario->estado = 'activo';
            $usuario->save();

            return $usuario;
        });
    }

    public function aprobarSolicitud(int $id): User
    {
        return DB::transaction(function () use ($id) {
            $usuario = User::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($usuario->estado !== 'pendiente') {
                throw new \DomainException('Solo se pueden aprobar solicitudes pendientes.');
            }

            $usuario->estado = 'activo';
            $usuario->save();

            return $usuario;
        });
    }

    public function rechazarSolicitud(int $id): void
    {
        DB::transaction(function () use ($id) {
            $usuario = User::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($usuario->estado !== 'pendiente') {
                throw new \DomainException('Solo se pueden rechazar solicitudes pendientes.');
            }

            $usuario->delete();
        });
    }

    public function cambiarContrasena(User $usuario, string $contrasena): void
    {
        DB::transaction(function () use ($usuario, $contrasena) {
            $usuario->password = Hash::make($contrasena);
            // Cambiar la contraseña invalida las sesiones abiertas en otros navegadores
            $usuario->setRememberToken(Str::random(60));
            $usuario->save();
        });
    }
}
