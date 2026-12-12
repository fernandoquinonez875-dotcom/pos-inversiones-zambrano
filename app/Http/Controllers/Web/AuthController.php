<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        // El estado va en las credenciales: una solicitud pendiente no entra,
        // y recibe el mismo mensaje que una contraseña mala.
        $credenciales = [
            'username' => $datos['username'],
            'password' => $datos['password'],
            'estado' => 'activo',
        ];

        if (! Auth::attempt($credenciales)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Credenciales incorrectas.']);
        }

        // Se renueva la sesión al entrar para evitar fijación de sesión.
        $request->session()->regenerate();

        return redirect()->intended(route('inicio'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
