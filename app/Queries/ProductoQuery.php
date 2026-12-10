<?php

namespace App\Queries;

use App\Models\Producto;
use Illuminate\Pagination\LengthAwarePaginator;

// Búsqueda, filtros y paginación de productos (la usan la web y la API).
class ProductoQuery
{
    public function listar(array $filtros, bool $soloPapelera = false): LengthAwarePaginator
    {
        $consulta = Producto::with('categoria');

        if ($soloPapelera) {
            $consulta->onlyTrashed();
        }

        if (! empty($filtros['q'])) {
            // Se escapan % y _ para que se busquen como texto normal.
            $texto = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);

            $consulta->where(function ($sub) use ($texto) {
                $sub->where('codigo', 'like', "%{$texto}%")
                    ->orWhere('nombre', 'like', "%{$texto}%");
            });
        }

        if (! empty($filtros['categoria_id'])) {
            $consulta->where('categoria_id', $filtros['categoria_id']);
        }

        if (! empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
        }

        // Existencia baja: la existencia actual es menor o igual a la mínima.
        if (! empty($filtros['existencia_baja'])) {
            $consulta->whereColumn('existencia_actual', '<=', 'existencia_minima');
        }

        return $consulta
            ->orderBy('nombre')
            ->paginate($filtros['per_page'] ?? 10)
            ->withQueryString();
    }
}
