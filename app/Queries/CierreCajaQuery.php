<?php

namespace App\Queries;

use App\Models\CierreCaja;
use Illuminate\Pagination\LengthAwarePaginator;

// Búsqueda, filtros y paginación de cierres de caja (la usan la web y la API).
class CierreCajaQuery
{
    public function listar(array $filtros, bool $soloPapelera = false): LengthAwarePaginator
    {
        $consulta = CierreCaja::query();

        if ($soloPapelera) {
            $consulta->onlyTrashed();
        }

        if (! empty($filtros['q'])) {
            $texto = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);

            $consulta->where(function ($sub) use ($texto) {
                $sub->where('responsable', 'like', "%{$texto}%")
                    ->orWhere('observaciones', 'like', "%{$texto}%");
            });
        }

        if (! empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
        }

        // La diferencia solo existe en cierres ya cerrados.
        if (! empty($filtros['tipo_diferencia'])) {
            $consulta->where('estado', 'cerrado');

            match ($filtros['tipo_diferencia']) {
                'cuadrado' => $consulta->where('diferencia', 0),
                'faltante' => $consulta->where('diferencia', '<', 0),
                'sobrante' => $consulta->where('diferencia', '>', 0),
            };
        }

        if (! empty($filtros['fecha_desde'])) {
            $consulta->whereDate('fecha', '>=', $filtros['fecha_desde']);
        }

        if (! empty($filtros['fecha_hasta'])) {
            $consulta->whereDate('fecha', '<=', $filtros['fecha_hasta']);
        }

        return $consulta
            ->orderByDesc('fecha')
            ->paginate($filtros['per_page'] ?? 10)
            ->withQueryString();
    }
}
