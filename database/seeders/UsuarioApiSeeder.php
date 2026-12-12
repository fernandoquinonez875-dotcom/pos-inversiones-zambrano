<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioApiSeeder extends Seeder
{
    // Usuarios de demostración: se buscan por correo y se actualizan o se crean.
    public function run(): void
    {
        $this->guardar('admin@zambrano.com', [
            'name' => 'Administradora General',
            'username' => 'admin',
            'password' => Hash::make('12345678'),
            'estado' => 'activo',
        ]);

        // Solicitud de cuenta sin aprobar: sirve para ver la pantalla de usuarios.
        // Con el estado pendiente no puede iniciar sesión ni por la web ni por la API.
        $this->guardar('marlon.ayala@zambrano.com', [
            'name' => 'Marlon Ayala',
            'username' => 'mayala',
            'password' => Hash::make('12345678'),
            'estado' => 'pendiente',
        ]);
    }

    private function guardar(string $correo, array $datos): void
    {
        $usuario = User::firstOrNew(['email' => $correo]);
        $usuario->fill(collect($datos)->except('estado')->all());
        $usuario->estado = $datos['estado'];
        $usuario->save();
    }
}
