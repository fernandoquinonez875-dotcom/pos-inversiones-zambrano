<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RestablecerRequest;
use App\Http\Requests\Auth\SolicitarEnlaceRequest;
use App\Models\User;
use App\Services\UsuarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

// Recuperar la contraseña. Usa el sistema de enlaces de Laravel: token de un solo uso,
// guardado en password_reset_tokens, con la vigencia de config/auth.php (60 minutos).
class ContrasenaController extends Controller
{
    // La misma respuesta exista o no el correo, para no decir quién tiene cuenta.
    private const RESPUESTA = 'Si el correo existe, te enviamos un enlace para cambiar la contraseña.';

    public function __construct(private UsuarioService $servicio) {}

    public function solicitar()
    {
        return view('auth.olvide');
    }

    public function enviarEnlace(SolicitarEnlaceRequest $request): RedirectResponse
    {
        // Solo las cuentas activas reciben enlace: una solicitud pendiente no entra por aquí.
        Password::sendResetLink([
            'email' => $request->validated()['email'],
            'estado' => 'activo',
        ]);

        return back()->with('enviado', self::RESPUESTA);
    }

    public function formulario(Request $request, string $token)
    {
        return view('auth.restablecer', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function restablecer(RestablecerRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $resultado = Password::reset(
            [
                'email' => $datos['email'],
                'password' => $datos['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $datos['token'],
                'estado' => 'activo',
            ],
            function (User $usuario, string $contrasena) {
                $this->servicio->cambiarContrasena($usuario, $contrasena);
            }
        );

        if ($resultado !== Password::PasswordReset) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'El enlace ya se usó o venció. Pide uno nuevo.']);
        }

        return redirect()->route('login')
            ->with('solicitud', 'Tu contraseña cambió. Ya puedes iniciar sesión.');
    }
}
