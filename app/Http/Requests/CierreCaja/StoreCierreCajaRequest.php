<?php

namespace App\Http\Requests\CierreCaja;

use Illuminate\Foundation\Http\FormRequest;

class StoreCierreCajaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // unique cuenta también los borrados: la fecha sigue reservada
            'fecha' => ['required', 'date', 'before_or_equal:today', 'unique:cierres_caja,fecha'],
            'responsable' => ['required', 'string', 'max:100'],
            'fondo_inicial' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.unique' => 'Ya existe un cierre para esa fecha (puede estar en la papelera).',
            'fecha.before_or_equal' => 'No se puede abrir la caja de una fecha futura.',
        ];
    }

    public function attributes(): array
    {
        return [
            'fondo_inicial' => 'fondo inicial',
        ];
    }
}
