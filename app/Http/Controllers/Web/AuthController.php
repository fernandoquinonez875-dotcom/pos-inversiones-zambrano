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

        if (! Auth::attempt(['username' => $datos['username'], 'password' => $datos['password']])) {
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
