<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $datos = $request->validated();

        $usuario = User::where('username', $datos['username'])->first();

        // Mismo mensaje si falla el usuario, la contraseña o la cuenta está pendiente,
        // para no dar pistas.
        if (! $usuario || ! $usuario->estaActivo() || ! Hash::check($datos['password'], $usuario->password)) {
            return response()->json(['message' => 'Credenciales incorrectas.'], 401);
        }

        $vence = now()->addHours(2);
        $token = $usuario->createToken('api', ['*'], $vence)->plainTextToken;

        return response()->json([
            'token' => $token,
            'tipo' => 'Bearer',
            'vence_en' => $vence->toDateTimeString(),
        ]);
    }

    public function logout(Request $request)
    {
        // Se revoca solo el token con el que se hizo la petición.
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada.']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
