<?php

namespace App\Http\Requests\Inicio;

use Illuminate\Foundation\Http\FormRequest;

class IndexInicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mes' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
        ];
    }

    public function attributes(): array
    {
        return [
            'mes' => 'mes',
        ];
    }
}
