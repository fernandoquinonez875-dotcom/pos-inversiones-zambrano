<?php

namespace Database\Seeders;

use App\Models\CierreCaja;
use App\Services\CierreCajaService;
use Illuminate\Database\Seeder;

class CierreCajaSeeder extends Seeder
{
    // Se usa el servicio para que los totales salgan de las facturas reales del día.
    public function run(CierreCajaService $servicio): void
    {
        if (CierreCaja::withTrashed()->exists()) {
            return;
        }

        // días atrás, responsable, fondo, ajuste al contado (negativo = faltante), observaciones
        $cierres = [
            [6, 'Administradora General', 500, 0, null],
            [5, 'Carlos Mejía', 500, -50, 'Faltaron L 50; se revisará con el responsable.'],
            [4, 'Administradora General', 500, 0, null],
            [3, 'Carlos Mejía', 500, 20, 'Sobró L 20: un cliente no esperó su cambio.'],
            [2, 'Administradora General', 500, 0, null],
            [1, 'Administradora General', 500, -5.5, null],
        ];

        foreach ($cierres as [$diasAtras, $responsable, $fondo, $ajuste, $observaciones]) {
            $cierre = $servicio->abrir([
                'fecha' => now()->subDays($diasAtras)->toDateString(),
                'responsable' => $responsable,
                'fondo_inicial' => $fondo,
                'observaciones' => $observaciones,
            ]);

            $esperado = $servicio->resumen($cierre)['efectivo_esperado'];
            $servicio->cerrar($cierre->id, ['efectivo_contado' => $esperado + $ajuste]);
        }

        // La caja de hoy queda abierta para seguir vendiendo.
        $servicio->abrir([
            'fecha' => now()->toDateString(),
            'responsable' => 'Administradora General',
            'fondo_inicial' => 500,
            'observaciones' => null,
        ]);
    }
}
