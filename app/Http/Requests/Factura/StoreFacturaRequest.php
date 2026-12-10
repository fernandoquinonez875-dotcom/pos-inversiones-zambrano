<?php

namespace App\Http\Requests\Factura;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // El precio no se recibe: lo pone el servidor. Que el producto esté activo
    // y que haya existencia lo revisa el servicio con la fila bloqueada.
    public function rules(): array
    {
        return [
            'cliente' => ['nullable', 'string', 'max:150'],
            'metodo_pago' => ['required', Rule::in(['efectivo', 'transferencia'])],

            'detalles' => ['required', 'array', 'min:1', 'max:100'],
            'detalles.*.producto_id' => ['required', 'integer', 'distinct', Rule::exists('productos', 'id')->whereNull('deleted_at')],
            'detalles.*.cantidad' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'detalles.required' => 'Agregue al menos un producto a la factura.',
            'detalles.min' => 'Agregue al menos un producto a la factura.',
            'detalles.*.producto_id.distinct' => 'Un producto no puede repetirse en la misma factura.',
        ];
    }

    public function attributes(): array
    {
        return [
            'metodo_pago' => 'método de pago',
            'detalles' => 'productos',
            'detalles.*.producto_id' => 'producto',
            'detalles.*.cantidad' => 'cantidad',
        ];
    }
}
