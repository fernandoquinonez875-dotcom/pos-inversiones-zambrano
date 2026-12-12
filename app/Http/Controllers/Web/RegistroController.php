<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegistroRequest;
use App\Services\UsuarioService;
use Illuminate\Http\RedirectResponse;

// Crear cuenta desde el login. No da acceso: deja una solicitud pendiente de aprobación.
class RegistroController extends Controller
{
    public function __construct(private UsuarioService $servicio) {}

    public function create()
    {
        return view('auth.registro');
    }

    public function store(RegistroRequest $request): RedirectResponse
    {
        $this->servicio->registrarSolicitud($request->validated());

        return redirect()->route('login')
            ->with('solicitud', 'Tu solicitud fue enviada. Un administrador debe aprobarla.');
    }
}
