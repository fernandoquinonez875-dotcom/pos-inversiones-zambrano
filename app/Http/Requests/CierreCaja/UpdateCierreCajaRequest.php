<?php

namespace App\Http\Requests\CierreCaja;

use Illuminate\Foundation\Http\FormRequest;

// La fecha no se cambia. Si el cierre ya está cerrado, el servicio
// solo acepta cambios en las observaciones.
class UpdateCierreCajaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'responsable' => ['sometimes', 'required', 'string', 'max:100'],
            'fondo_inicial' => ['sometimes', 'required', 'numeric', 'min:0', 'max:9999999999.99'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'fondo_inicial' => 'fondo inicial',
        ];
    }
}
