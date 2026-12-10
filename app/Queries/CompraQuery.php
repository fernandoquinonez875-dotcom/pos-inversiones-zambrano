<?php

namespace App\Queries;

use App\Models\Compra;
use Illuminate\Pagination\LengthAwarePaginator;

// Búsqueda, filtros y paginación de compras (la usan la web y la API).
class CompraQuery
{
    public function listar(array $filtros, bool $soloPapelera = false): LengthAwarePaginator
    {
        $consulta = Compra::withCount('detalles');

        if ($soloPapelera) {
            $consulta->onlyTrashed();
        }

        if (! empty($filtros['q'])) {
            $texto = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);

            $consulta->where(function ($sub) use ($texto) {
                $sub->where('numero_documento', 'like', "%{$texto}%")
                    ->orWhere('proveedor', 'like', "%{$texto}%");
            });
        }

        if (! empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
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
