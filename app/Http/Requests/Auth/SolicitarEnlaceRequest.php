<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class SolicitarEnlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // No se comprueba que el correo exista: la respuesta es la misma exista o no.
        return [
            'email' => ['required', 'string', 'email', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'correo',
        ];
    }
}
