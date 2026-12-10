<?php

namespace App\Http\Requests\Requisicion;

use Illuminate\Foundation\Http\FormRequest;

class RecibirRequisicionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Que no pase de lo solicitado lo revisa el servicio, porque necesita leer cada línea.
    public function rules(): array
    {
        return [
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id' => ['required', 'integer', 'distinct'],
            'detalles.*.cantidad_recibida' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }

    public function attributes(): array
    {
        return [
            'detalles' => 'productos',
            'detalles.*.id' => 'línea',
            'detalles.*.cantidad_recibida' => 'cantidad recibida',
        ];
    }
}
