<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UsuarioApiSeeder::class);

        // Se inicia sesión para que created_by quede con el usuario administrador.
        Auth::login(User::where('username', 'admin')->first());

        $this->call([
            CategoriaSeeder::class,
            ProductoSeeder::class,
            CompraSeeder::class,
            RequisicionSeeder::class,
            FacturaSeeder::class,
            CierreCajaSeeder::class,
        ]);
    }
}
