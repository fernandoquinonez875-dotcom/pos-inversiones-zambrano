<?php

namespace App\Queries;

use App\Models\CierreCaja;
use App\Models\Compra;
use App\Models\Factura;
use App\Models\Producto;
use App\Models\Requisicion;
use App\Services\CierreCajaService;
use Illuminate\Support\Carbon;

class InicioQuery
{
    public function __construct(private CierreCajaService $cierreCaja) {}

    public function resumen(?string $mes = null): array
    {
        $fecha = now()->startOfDay();
        $ventas = $this->cierreCaja->calcularTotales($fecha->toDateString());
        $ventas['total'] = round($ventas['efectivo'] + $ventas['transferencias'], 2);
        $pagos = $mes === null
            ? [
                'efectivo' => $ventas['efectivo'],
                'transferencia' => $ventas['transferencias'],
                'total' => $ventas['total'],
                'facturas' => $ventas['facturas'],
            ]
            : $this->pagosDelMes($mes);

        return [
            'fecha' => $fecha,
            'ventas' => $ventas,
            'ventasSemana' => $this->ventasSemana($fecha),
            'pagos' => $pagos,
            'mesPagos' => $mes,
            'contadoresMenu' => $this->contadores(),
            'productosAgotandose' => Producto::whereColumn('existencia_actual', '<=', 'existencia_minima')
                ->orderBy('existencia_actual')
                ->orderBy('id')
                ->limit(5)
                ->get(['id', 'codigo', 'nombre', 'unidad_medida', 'existencia_actual', 'existencia_minima']),
            // Una caja en la papelera sigue reservando su fecha.
            'caja' => CierreCaja::withTrashed()->where('fecha', $fecha->toDateString())->first(),
            'ultimasFacturas' => Factura::orderByDesc('fecha')
                ->orderByDesc('id')
                ->limit(5)
                ->get(['id', 'numero_factura', 'fecha', 'cliente', 'metodo_pago', 'total', 'estado']),
        ];
    }

    private function ventasSemana(Carbon $fecha): array
    {
        $inicio = $fecha->copy()->subDays(6);
        $filas = Factura::where('estado', 'emitida')
            ->whereBetween('fecha', [$inicio->copy()->startOfDay(), $fecha->copy()->endOfDay()])
            ->selectRaw('DATE(fecha) as dia, SUM(total) as total, COUNT(*) as facturas')
            ->groupByRaw('DATE(fecha)')
            ->get()
            ->keyBy('dia');

        return collect(range(0, 6))
            ->map(function (int $offset) use ($inicio, $fecha, $filas): array {
                $dia = $inicio->copy()->addDays($offset);
                $fila = $filas->get($dia->toDateString());

                return [
                    'fecha' => $dia->toDateString(),
                    'etiqueta' => $dia->locale('es')->isoFormat('ddd'),
                    'total' => round((float) ($fila->total ?? 0), 2),
                    'facturas' => (int) ($fila->facturas ?? 0),
                    'esHoy' => $dia->isSameDay($fecha),
                ];
            })
            ->all();
    }

    private function pagosDelMes(string $mes): array
    {
        $inicio = Carbon::parse($mes.'-01')->startOfMonth();
        $fin = $inicio->copy()->endOfMonth();
        $filas = Factura::where('estado', 'emitida')
            ->whereBetween('fecha', [$inicio->copy()->startOfDay(), $fin->copy()->endOfDay()])
            ->selectRaw('metodo_pago, SUM(total) as suma, COUNT(*) as cantidad')
            ->groupBy('metodo_pago')
            ->get()
            ->keyBy('metodo_pago');

        $efectivo = round((float) ($filas['efectivo']->suma ?? 0), 2);
        $transferencia = round((float) ($filas['transferencia']->suma ?? 0), 2);

        return [
            'efectivo' => $efectivo,
            'transferencia' => $transferencia,
            'total' => round($efectivo + $transferencia, 2),
            'facturas' => (int) $filas->sum('cantidad'),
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
