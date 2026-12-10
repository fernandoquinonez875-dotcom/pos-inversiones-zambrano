<?php

namespace Database\Seeders;

use App\Models\Compra;
use App\Models\Producto;
use App\Services\CompraService;
use Illuminate\Database\Seeder;

class CompraSeeder extends Seeder
{
    // Se usa el servicio para que los totales y la existencia queden igual que en el sistema real.
    public function run(CompraService $servicio): void
    {
        $productos = Producto::pluck('id', 'codigo');

        // documento, proveedor, días atrás, recibida, [código => [cantidad, costo]]
        $compras = [
            ['F-1001', 'Distribuidora La Económica', 28, true, ['P001' => [100, 11.50], 'P002' => [50, 19.50], 'P004' => [80, 13.75]]],
            ['F-1002', 'Lácteos del Valle', 25, true, ['P010' => [24, 27.50], 'P012' => [20, 21.00], 'P014' => [12, 29.00]]],
            ['A-552', 'Embotelladora Central', 21, true, ['P015' => [48, 31.00], 'P016' => [96, 6.50]]],
            ['F-1010', 'Distribuidora La Económica', 18, true, ['P006' => [24, 57.00], 'P009' => [40, 10.75], 'P007' => [25, 12.80]]],
            ['C-0087', 'Productos de Limpieza Honduras', 14, true, ['P019' => [20, 37.00], 'P021' => [24, 17.50], 'P018' => [36, 11.80]]],
            ['F-1021', 'Distribuidora La Económica', 10, true, ['P022' => [48, 23.50], 'P024' => [48, 16.75]]],
            ['B-330', 'Panificadora San José', 7, true, ['P027' => [12, 37.50], 'P026' => [30, 8.90]]],
            ['A-561', 'Embotelladora Central', 5, false, ['P017' => [24, 23.80], 'P015' => [24, 31.50]]],
            ['F-1030', 'Distribuidora La Económica', 3, false, ['P003' => [60, 7.90], 'P005' => [30, 6.80]]],
            ['C-0091', 'Productos de Limpieza Honduras', 2, false, ['P020' => [24, 35.50]]],
            ['B-341', 'Panificadora San José', 1, false, ['P028' => [36, 9.80]]],
            ['F-1002', 'Granos del Norte', 0, false, ['P001' => [200, 11.25], 'P002' => [100, 19.00]]],
        ];

        foreach ($compras as [$documento, $proveedor, $diasAtras, $recibir, $lineas]) {
            $yaExiste = Compra::withTrashed()
                ->where('proveedor', $proveedor)
                ->where('numero_documento', $documento)
                ->exists();
            if ($yaExiste) {
                continue;
            }

            $detalles = [];
            foreach ($lineas as $codigo => [$cantidad, $costo]) {
                $detalles[] = ['producto_id' => $productos[$codigo], 'cantidad' => $cantidad, 'costo_unitario' => $costo];
            }

            $compra = $servicio->crear([
                'numero_documento' => $documento,
                'proveedor' => $proveedor,
                'fecha' => now()->subDays($diasAtras)->toDateString(),
                'detalles' => $detalles,
            ]);

            if ($recibir) {
                $servicio->recibir($compra->id);
            }
        }
    }
}
