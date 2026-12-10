<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = Categoria::pluck('id', 'nombre');

        // codigo, nombre, categoría, unidad, costo, venta, existencia, mínima
        $productos = [
            ['P001', 'Arroz blanco', 'Granos básicos', 'libra', 12.00, 15.00, 120, 30],
            ['P002', 'Frijol rojo', 'Granos básicos', 'libra', 20.00, 25.00, 80, 25],
            ['P003', 'Maíz amarillo', 'Granos básicos', 'libra', 8.00, 11.00, 60, 20],
            ['P004', 'Azúcar', 'Granos básicos', 'libra', 14.00, 18.00, 90, 30],
            ['P005', 'Sal fina', 'Abarrotes varios', 'unidad', 7.00, 10.00, 40, 10],
            ['P006', 'Aceite vegetal 900 ml', 'Abarrotes varios', 'unidad', 58.00, 70.00, 24, 10],
            ['P007', 'Harina de trigo', 'Abarrotes varios', 'libra', 13.00, 17.00, 35, 15],
            ['P008', 'Café molido 400 g', 'Abarrotes varios', 'unidad', 62.00, 78.00, 18, 8],
            ['P009', 'Pasta espagueti', 'Abarrotes varios', 'unidad', 11.00, 15.00, 50, 15],
            ['P010', 'Leche entera 1 litro', 'Lácteos y huevos', 'unidad', 28.00, 35.00, 30, 12],
            ['P011', 'Huevos (cartón de 30)', 'Lácteos y huevos', 'caja', 105.00, 125.00, 12, 5],
            ['P012', 'Crema', 'Lácteos y huevos', 'unidad', 22.00, 30.00, 6, 8],
            ['P013', 'Queso seco', 'Lácteos y huevos', 'libra', 55.00, 70.00, 15, 6],
            ['P014', 'Mantequilla', 'Lácteos y huevos', 'unidad', 30.00, 38.00, 20, 8],
            ['P015', 'Gaseosa 2 litros', 'Bebidas', 'unidad', 32.00, 40.00, 36, 12],
            ['P016', 'Agua purificada 600 ml', 'Bebidas', 'unidad', 7.00, 12.00, 70, 24],
            ['P017', 'Jugo de naranja 1 litro', 'Bebidas', 'unidad', 24.00, 32.00, 14, 10],
            ['P018', 'Jabón de baño', 'Aseo y limpieza', 'unidad', 12.00, 17.00, 45, 15],
            ['P019', 'Detergente en polvo 1 kg', 'Aseo y limpieza', 'unidad', 38.00, 48.00, 22, 10],
            ['P020', 'Papel higiénico (4 rollos)', 'Aseo y limpieza', 'unidad', 36.00, 45.00, 28, 10],
            ['P021', 'Cloro 1 litro', 'Aseo y limpieza', 'unidad', 18.00, 25.00, 4, 8],
            ['P022', 'Atún en lata', 'Enlatados y salsas', 'unidad', 24.00, 30.00, 48, 20],
            ['P023', 'Salsa de tomate', 'Enlatados y salsas', 'unidad', 15.00, 21.00, 33, 12],
            ['P024', 'Sardina en lata', 'Enlatados y salsas', 'unidad', 17.00, 23.00, 40, 15],
            ['P025', 'Consomé de pollo', 'Enlatados y salsas', 'unidad', 3.00, 5.00, 100, 40],
            ['P026', 'Galletas saladas', 'Panadería y galletas', 'unidad', 9.00, 13.00, 55, 20],
            ['P027', 'Pan molde', 'Panadería y galletas', 'unidad', 38.00, 48.00, 10, 6],
            ['P028', 'Galletas de chocolate', 'Panadería y galletas', 'unidad', 10.00, 15.00, 3, 12],
        ];

        foreach ($productos as [$codigo, $nombre, $categoria, $unidad, $costo, $venta, $existencia, $minima]) {
            // Si el código ya existe (incluso borrado) no se repite.
            if (Producto::withTrashed()->where('codigo', $codigo)->exists()) {
                continue;
            }

            $producto = new Producto();
            $producto->codigo = $codigo;
            $producto->nombre = $nombre;
            $producto->categoria_id = $categorias[$categoria];
            $producto->unidad_medida = $unidad;
            $producto->precio_costo = $costo;
            $producto->precio_venta = $venta;
            $producto->existencia_actual = $existencia;
            $producto->existencia_minima = $minima;
            $producto->estado = 'activo';
            $producto->save();
        }
    }
}
