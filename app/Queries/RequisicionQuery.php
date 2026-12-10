<?php

namespace App\Queries;

use App\Models\Requisicion;
use Illuminate\Pagination\LengthAwarePaginator;

// Búsqueda, filtros y paginación de requisiciones (la usan la web y la API).
class RequisicionQuery
{
    public function listar(array $filtros, bool $soloPapelera = false): LengthAwarePaginator
    {
        $consulta = Requisicion::withCount('detalles');

        if ($soloPapelera) {
            $consulta->onlyTrashed();
        }

        if (! empty($filtros['q'])) {
            $texto = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);

            $consulta->where(function ($sub) use ($texto) {
                $sub->where('numero_requisicion', 'like', "%{$texto}%")
                    ->orWhere('solicitado_por', 'like', "%{$texto}%");
            });
        }

        if (! empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
        }

        if (! empty($filtros['fecha_desde'])) {
            $consulta->whereDate('fecha_solicitud', '>=', $filtros['fecha_desde']);
        }

        if (! empty($filtros['fecha_hasta'])) {
            $consulta->whereDate('fecha_solicitud', '<=', $filtros['fecha_hasta']);
        }

        return $consulta
            ->orderByDesc('fecha_solicitud')
            ->orderByDesc('id')
            ->paginate($filtros['per_page'] ?? 10)
            ->withQueryString();
    }
}
