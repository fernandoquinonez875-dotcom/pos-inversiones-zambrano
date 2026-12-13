<?php

namespace App\Http\Requests\Usuario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', Rule::in(['activo', 'pendiente'])],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', Rule::in([10, 15, 25, 50])],
        ];
    }

    public function attributes(): array
    {
        return [
            'q' => 'búsqueda',
            'estado' => 'estado',
            'per_page' => 'registros por página',
        ];
    }
}
