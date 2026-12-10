<?php

namespace App\Http\Requests\Requisicion;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequisicionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha_solicitud' => ['required', 'date', 'before_or_equal:today'],
            'solicitado_por' => ['required', 'string', 'max:100'],
            'observaciones' => ['nullable', 'string', 'max:500'],

            'detalles' => ['required', 'array', 'min:1', 'max:100'],
            'detalles.*.producto_id' => ['required', 'integer', 'distinct', Rule::exists('productos', 'id')->whereNull('deleted_at')],
            'detalles.*.cantidad_solicitada' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'detalles.required' => 'Agregue al menos un producto a la requisición.',
            'detalles.min' => 'Agregue al menos un producto a la requisición.',
            'detalles.*.producto_id.distinct' => 'Un producto no puede repetirse en la misma requisición.',
            'fecha_solicitud.before_or_equal' => 'La fecha de solicitud no puede ser futura.',
        ];
    }

    public function attributes(): array
    {
        return [
            'fecha_solicitud' => 'fecha de solicitud',
            'solicitado_por' => 'solicitado por',
            'detalles' => 'productos',
            'detalles.*.producto_id' => 'producto',
            'detalles.*.cantidad_solicitada' => 'cantidad solicitada',
        ];
    }
}
