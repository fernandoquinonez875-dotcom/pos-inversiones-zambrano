<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioApiSeeder extends Seeder
{
    // Usuario de demostración: se busca por correo y se actualiza o se crea.
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@zambrano.com'],
            [
                'name' => 'Administradora General',
                'username' => 'admin',
                'password' => Hash::make('12345678'),
            ]
        );
    }
}
