<?php

namespace App\Http\Requests\Producto;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // unique cuenta también los borrados: el código sigue reservado
            'codigo' => ['required', 'string', 'max:30', 'unique:productos,codigo'],
            'nombre' => ['required', 'string', 'max:150'],
            'categoria_id' => ['required', 'integer', Rule::exists('categorias', 'id')->whereNull('deleted_at')],
            'unidad_medida' => ['required', Rule::in(['unidad', 'libra', 'caja'])],
            'precio_costo' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'precio_venta' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'existencia_actual' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'existencia_minima' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.unique' => 'Ese código ya está en uso (puede estar en la papelera).',
        ];
    }

    public function attributes(): array
    {
        return [
            'codigo' => 'código',
            'categoria_id' => 'categoría',
            'unidad_medida' => 'unidad de medida',
            'precio_costo' => 'precio de costo',
            'precio_venta' => 'precio de venta',
            'existencia_actual' => 'existencia actual',
            'existencia_minima' => 'existencia mínima',
        ];
    }
}
