<?php

namespace App\Http\Requests\Producto;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // La existencia actual no se edita aquí: solo cambia con compras, requisiciones y ventas.
    public function rules(): array
    {
        return [
            'codigo' => ['required', 'string', 'max:30', Rule::unique('productos', 'codigo')->ignore($this->route('id'))],
            'nombre' => ['required', 'string', 'max:150'],
            'categoria_id' => ['required', 'integer', Rule::exists('categorias', 'id')->whereNull('deleted_at')],
            'unidad_medida' => ['required', Rule::in(['unidad', 'libra', 'caja'])],
            'precio_costo' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'precio_venta' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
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
            'existencia_minima' => 'existencia mínima',
        ];
    }
}
