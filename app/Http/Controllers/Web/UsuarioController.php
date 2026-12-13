<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Usuario\IndexUsuarioRequest;
use App\Http\Requests\Usuario\StoreUsuarioRequest;
use App\Models\User;
use App\Queries\UsuarioQuery;
use App\Services\UsuarioService;
use Illuminate\Http\RedirectResponse;
use DomainException;

class UsuarioController extends Controller
{
    public function __construct(
        private UsuarioQuery $consulta,
        private UsuarioService $servicio
    ) {
    }

    public function index(IndexUsuarioRequest $request)
    {
        $usuarios = $this->consulta->listar($request->validated());

        if ($request->ajax()) {
            return view('usuarios._tabla', ['usuarios' => $usuarios]);
        }

        return view('usuarios.index', [
            'usuarios' => $usuarios,
            'filtros' => $request->validated(),
        ]);
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(StoreUsuarioRequest $request): RedirectResponse
    {
        $usuario = $this->servicio->crearUsuario($request->validated());

        return redirect()->route('usuarios.index')
            ->with('exito', 'Usuario activo creado correctamente.');
    }

    public function aprobar(int $id): RedirectResponse
    {
        try {
            $usuario = $this->servicio->aprobarSolicitud($id);
        } catch (DomainException $excepcion) {
            return back()->withErrors(['general' => $excepcion->getMessage()]);
        }

        return back()->with('exito', "Solicitud de {$usuario->name} aprobada. Ya puede iniciar sesión.");
    }

    public function rechazar(int $id): RedirectResponse
    {
        try {
            $this->servicio->rechazarSolicitud($id);
        } catch (DomainException $excepcion) {
            return back()->withErrors(['general' => $excepcion->getMessage()]);
        }

        return back()->with('exito', 'Solicitud rechazada.');
    }
}
