<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Requisicion;
use App\Services\RequisicionService;
use Illuminate\Database\Seeder;

class RequisicionSeeder extends Seeder
{
    // Se usa el servicio para que los estados y la existencia queden como en el sistema real.
    public function run(RequisicionService $servicio): void
    {
        // Si ya hay requisiciones no se vuelven a crear (el número es automático).
        if (Requisicion::withTrashed()->exists()) {
            return;
        }

        $productos = Producto::pluck('id', 'codigo');

        // días atrás, solicitado por, observaciones, estado final, [código => [solicitada, recibida]]
        $requisiciones = [
            [20, 'Administradora General', 'Reposición semanal de granos', 'recibida', ['P001' => [50, 50], 'P003' => [40, 40], 'P004' => [30, 30]]],
            [16, 'Carlos Mejía', null, 'recibida', ['P011' => [6, 6], 'P013' => [10, 8]]],
            [12, 'Administradora General', 'La bodega no tenía todo el cloro', 'recibida', ['P021' => [20, 12], 'P018' => [24, 24]]],
            [9, 'Carlos Mejía', null, 'cancelada', ['P017' => [12, null]]],
            [6, 'Administradora General', 'Pedido para fin de mes', 'enviada', ['P002' => [40, null], 'P009' => [30, null]]],
            [4, 'Carlos Mejía', null, 'enviada', ['P025' => [100, null]]],
            [2, 'Administradora General', 'Urgente: galletas agotadas', 'pendiente', ['P028' => [36, null], 'P026' => [24, null]]],
            [0, 'Carlos Mejía', null, 'pendiente', ['P012' => [12, null], 'P010' => [24, null]]],
        ];

        foreach ($requisiciones as [$diasAtras, $solicitante, $observaciones, $estado, $lineas]) {
            $detalles = [];
            foreach ($lineas as $codigo => [$solicitada]) {
                $detalles[] = ['producto_id' => $productos[$codigo], 'cantidad_solicitada' => $solicitada];
            }

            $requisicion = $servicio->crear([
                'fecha_solicitud' => now()->subDays($diasAtras)->toDateString(),
                'solicitado_por' => $solicitante,
                'observaciones' => $observaciones,
                'detalles' => $detalles,
            ]);

            if (in_array($estado, ['enviada', 'recibida'], true)) {
                $servicio->enviar($requisicion->id);
            }

            if ($estado === 'recibida') {
                $recibidas = [];
                foreach ($requisicion->detalles()->get() as $detalle) {
                    $codigo = $productos->search($detalle->producto_id);
                    $recibidas[] = ['id' => $detalle->id, 'cantidad_recibida' => $lineas[$codigo][1]];
                }
                $servicio->recibir($requisicion->id, $recibidas);
            }

            if ($estado === 'cancelada') {
                $servicio->cancelar($requisicion->id);
            }
        }
    }
}
