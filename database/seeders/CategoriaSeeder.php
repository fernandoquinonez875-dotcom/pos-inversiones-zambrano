<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $nombres = [
            'Granos básicos',
            'Lácteos y huevos',
            'Bebidas',
            'Aseo y limpieza',
            'Enlatados y salsas',
            'Panadería y galletas',
            'Abarrotes varios',
        ];

        foreach ($nombres as $nombre) {
            // Si ya existe no se repite (el nombre es único).
            if (! Categoria::withTrashed()->where('nombre', $nombre)->exists()) {
                $categoria = new Categoria();
                $categoria->nombre = $nombre;
                $categoria->save();
            }
        }
    }
}
