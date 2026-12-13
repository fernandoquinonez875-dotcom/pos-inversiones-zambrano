<?php

namespace App\Queries;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UsuarioQuery
{
    public function listar(array $filtros): LengthAwarePaginator
    {
        $consulta = User::query();

        if (! empty($filtros['q'])) {
            $texto = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);

            $consulta->where(function ($sub) use ($texto) {
                $sub->where('name', 'like', "%{$texto}%")
                    ->orWhere('username', 'like', "%{$texto}%")
                    ->orWhere('email', 'like', "%{$texto}%");
            });
        }

        if (! empty($filtros['estado'])) {
            $consulta->where('estado', $filtros['estado']);
        }

        return $consulta
            ->orderByRaw("CASE WHEN estado = 'pendiente' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate($filtros['per_page'] ?? 10)
            ->withQueryString();
    }
}
