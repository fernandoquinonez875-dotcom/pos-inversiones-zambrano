<?php

namespace App\Http\Requests\Compra;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCompraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'numero_documento' => ['required', 'string', 'max:50', $this->reglaNumeroUnico()],
            'proveedor' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date', 'before_or_equal:today'],

            // Líneas de la compra
            'detalles' => ['required', 'array', 'min:1', 'max:100'],
            'detalles.*.producto_id' => ['required', 'integer', 'distinct', Rule::exists('productos', 'id')->whereNull('deleted_at')],
            'detalles.*.cantidad' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'detalles.*.costo_unitario' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }

    // El mismo proveedor no puede repetir el número (también cuenta lo que está en la papelera).
    protected function reglaNumeroUnico()
    {
        return Rule::unique('compras', 'numero_documento')
            ->where('proveedor', (string) $this->input('proveedor'));
    }

    public function messages(): array
    {
        return [
            'numero_documento.unique' => 'Ese proveedor ya tiene una compra con ese número de documento (puede estar en la papelera).',
            'detalles.required' => 'Agregue al menos un producto a la compra.',
            'detalles.min' => 'Agregue al menos un producto a la compra.',
            'detalles.*.producto_id.distinct' => 'Un producto no puede repetirse en la misma compra.',
            'fecha.before_or_equal' => 'La fecha no puede ser futura.',
        ];
    }

    public function attributes(): array
    {
        return [
            'numero_documento' => 'número de documento',
            'detalles' => 'productos',
            'detalles.*.producto_id' => 'producto',
            'detalles.*.cantidad' => 'cantidad',
            'detalles.*.costo_unitario' => 'costo unitario',
        ];
    }
}
