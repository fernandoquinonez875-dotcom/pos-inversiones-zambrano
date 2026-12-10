<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Escriba su usuario.',
            'username.max' => 'El usuario no puede pasar de 50 caracteres.',
            'password.required' => 'Escriba su contraseña.',
            'password.max' => 'La contraseña no puede pasar de 100 caracteres.',
        ];
    }
}
