<?php

namespace App\Http\Requests\Producto;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'categoria_id' => ['nullable', 'integer'],
            'estado' => ['nullable', Rule::in(['activo', 'inactivo'])],
            'existencia_baja' => ['nullable', 'boolean'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', Rule::in([10, 15, 25, 50])],
        ];
    }

    public function attributes(): array
    {
        return [
            'q' => 'búsqueda',
            'categoria_id' => 'categoría',
            'existencia_baja' => 'existencia baja',
            'per_page' => 'registros por página',
        ];
    }
}
