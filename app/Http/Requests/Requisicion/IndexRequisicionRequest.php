<?php

namespace App\Http\Requests\Requisicion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexRequisicionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $fechaHasta = ['nullable', 'date'];
        if ($this->filled('fecha_desde')) {
            $fechaHasta[] = 'after_or_equal:fecha_desde';
        }

        return [
            'q' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', Rule::in(['pendiente', 'enviada', 'recibida', 'cancelada'])],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => $fechaHasta,
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', Rule::in([10, 15, 25, 50])],
        ];
    }

    public function attributes(): array
    {
        return [
            'q' => 'búsqueda',
            'fecha_desde' => 'fecha desde',
            'fecha_hasta' => 'fecha hasta',
            'per_page' => 'registros por página',
        ];
    }
}
