<?php

namespace App\Queries;

use App\Models\CierreCaja;
use App\Models\Compra;
use App\Models\Factura;
use App\Models\Producto;
use App\Models\Requisicion;
use App\Services\CierreCajaService;

class InicioQuery
{
    public function __construct(private CierreCajaService $cierreCaja) {}

    public function resumen(): array
    {
        $fecha = now()->startOfDay();
        $ventas = $this->cierreCaja->calcularTotales($fecha->toDateString());
        $ventas['total'] = round($ventas['efectivo'] + $ventas['transferencias'], 2);

        return [
            'fecha' => $fecha,
            'ventas' => $ventas,
            'contadoresMenu' => $this->contadores(),
            // Una caja en la papelera sigue reservando su fecha.
            'caja' => CierreCaja::withTrashed()->where('fecha', $fecha->toDateString())->first(),
            'ultimasFacturas' => Factura::orderByDesc('fecha')
                ->orderByDesc('id')
                ->limit(5)
                ->get(['id', 'numero_factura', 'fecha', 'cliente', 'metodo_pago', 'total', 'estado']),
        ];
    }

    public function contadores(): array
    {
        return [
            'productos' => Producto::whereColumn('existencia_actual', '<=', 'existencia_minima')->count(),
            'compras' => Compra::where('estado', 'pendiente')->count(),
            'requisiciones' => Requisicion::where('estado', 'pendiente')->count(),
        ];
    }
}
