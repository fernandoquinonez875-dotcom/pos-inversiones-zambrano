<?php

namespace App\Http\Requests\Categoria;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100', 'unique:categorias,nombre'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.unique' => 'Esa categoría ya existe (puede estar borrada).',
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre de la categoría',
        ];
    }
}
