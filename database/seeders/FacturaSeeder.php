<?php

namespace Database\Seeders;

use App\Models\Factura;
use App\Models\Producto;
use App\Services\FacturaService;
use Illuminate\Database\Seeder;

class FacturaSeeder extends Seeder
{
    // Se emite con el servicio para que la existencia baje igual que en el sistema real.
    public function run(FacturaService $servicio): void
    {
        if (Factura::withTrashed()->exists()) {
            return;
        }

        $productos = Producto::pluck('id', 'codigo');

        // días atrás, hora, cliente, método, anular, [código => cantidad]
        $ventas = [
            [6, '08:15', null, 'efectivo', false, ['P001' => 5, 'P004' => 3, 'P016' => 2]],
            [6, '10:40', 'María Rodríguez', 'transferencia', false, ['P006' => 1, 'P008' => 1]],
            [6, '16:05', null, 'efectivo', false, ['P015' => 2, 'P026' => 4]],
            [5, '09:00', null, 'efectivo', false, ['P002' => 4, 'P003' => 3, 'P005' => 1]],
            [5, '11:30', 'José Hernández', 'efectivo', true, ['P010' => 2]],
            [5, '17:20', null, 'transferencia', false, ['P019' => 1, 'P020' => 2]],
            [4, '08:45', null, 'efectivo', false, ['P001' => 10, 'P022' => 3]],
            [4, '13:10', 'Pulpería La Esquina', 'transferencia', false, ['P015' => 6, 'P016' => 12, 'P025' => 20]],
            [3, '09:25', null, 'efectivo', false, ['P011' => 1, 'P014' => 1, 'P027' => 1]],
            [3, '15:50', null, 'efectivo', false, ['P009' => 3, 'P023' => 2, 'P024' => 2]],
            [2, '10:05', 'Ana Martínez', 'efectivo', false, ['P013' => 2.5, 'P012' => 1]],
            [2, '18:30', null, 'transferencia', true, ['P006' => 2]],
            [1, '08:20', null, 'efectivo', false, ['P001' => 3, 'P002' => 2, 'P004' => 2.5]],
            [1, '12:45', null, 'efectivo', false, ['P018' => 2, 'P021' => 1]],
            [1, '16:15', 'Carlos Mejía', 'transferencia', false, ['P007' => 5, 'P010' => 3]],
            [0, '08:30', null, 'efectivo', false, ['P016' => 4, 'P026' => 2]],
            [0, '09:45', null, 'efectivo', false, ['P003' => 5, 'P005' => 2, 'P025' => 6]],
            [0, '11:10', 'Lucía Flores', 'transferencia', false, ['P008' => 2, 'P014' => 1]],
        ];

        foreach ($ventas as [$diasAtras, $hora, $cliente, $metodo, $anular, $lineas]) {
            $detalles = [];
            foreach ($lineas as $codigo => $cantidad) {
                $detalles[] = ['producto_id' => $productos[$codigo], 'cantidad' => $cantidad];
            }

            $factura = $servicio->emitir([
                'cliente' => $cliente,
                'metodo_pago' => $metodo,
                'detalles' => $detalles,
            ]);

            // Solo para los datos de demostración: se reparte la fecha en días anteriores.
            [$horas, $minutos] = explode(':', $hora);
            $factura->fecha = now()->subDays($diasAtras)->setTime((int) $horas, (int) $minutos);
            $factura->saveQuietly();

            if ($anular) {
                $servicio->anular($factura->id);
            }
        }
    }
}
