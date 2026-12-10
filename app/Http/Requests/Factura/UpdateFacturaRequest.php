<?php

namespace App\Http\Requests\Factura;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Una factura emitida no cambia sus productos ni sus montos:
// solo se corrige el nombre del cliente y el método de pago.
class UpdateFacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente' => ['nullable', 'string', 'max:150'],
            'metodo_pago' => ['required', Rule::in(['efectivo', 'transferencia'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'metodo_pago' => 'método de pago',
        ];
    }
}
