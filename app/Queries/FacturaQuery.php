<?php

namespace App\Queries;

use App\Models\Factura;
use Illuminate\Pagination\LengthAwarePaginator;

// Búsqueda, filtros y paginación de facturas (la usan la web y la API).
class FacturaQuery
{
    public function listar(array $filtros, bool $soloPapelera = false): LengthAwarePaginator
    {
        $consulta = Factura::withCount('detalles');

        if ($soloPapelera) {
            $consulta->onlyTrashed();
        }

        if (! empty($filtros['q'])) {
            $texto = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);

            $consulta->where(function ($sub) use ($texto) {
                $sub->where('numero_factura', 'like', "%{$texto}%")
                    ->orWhere('cliente', 'like', "%{$texto}%");
            });
        }

        if (! empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
        }

        if (! empty($filtros['metodo_pago'])) {
            $consulta->where('metodo_pago', $filtros['metodo_pago']);
        }

        if (! empty($filtros['fecha_desde'])) {
            $consulta->whereDate('fecha', '>=', $filtros['fecha_desde']);
        }

        if (! empty($filtros['fecha_hasta'])) {
            $consulta->whereDate('fecha', '<=', $filtros['fecha_hasta']);
        }

        return $consulta
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate($filtros['per_page'] ?? 10)
            ->withQueryString();
    }
}
