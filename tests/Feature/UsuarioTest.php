<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\UsuarioService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioTest extends TestCase
{
    use RefreshDatabase;

    private function crearUsuario(string $estado = 'activo', array $datos = []): User
    {
        $usuario = new User();
        $usuario->fill(array_merge([
            'name' => 'Administradora General',
            'username' => 'admin',
            'email' => 'admin@zambrano.com',
            'password' => Hash::make('12345678'),
        ], $datos));
        $usuario->estado = $estado;
        $usuario->save();

        return $usuario;
    }

    public function test_solo_los_usuarios_activos_inician_sesion(): void
    {
        $this->crearUsuario('activo');
        $this->crearUsuario('pendiente', [
            'name' => 'Marlon Ayala',
            'username' => 'mayala',
            'email' => 'marlon.ayala@zambrano.com',
        ]);

        $this->post('/login', ['username' => 'admin', 'password' => '12345678'])
            ->assertRedirect('/');

        $this->post('/logout');

        $this->post('/login', ['username' => 'mayala', 'password' => '12345678'])
            ->assertRedirect()
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_se_puede_crear_un_usuario_activo_desde_d9(): void
    {
        $administradora = $this->crearUsuario();

        $respuesta = $this->actingAs($administradora)->post('/usuarios', [
            'name' => 'Carlos Mejía',
            'username' => 'cmejia',
            'email' => 'carlos@zambrano.com',
            'password' => 'clave-segura',
            'password_confirmation' => 'clave-segura',
        ]);

        $respuesta->assertRedirect('/usuarios')
            ->assertSessionHas('exito');

        $usuario = User::where('username', 'cmejia')->firstOrFail();
        $this->assertSame('activo', $usuario->estado);
        $this->assertTrue(Hash::check('clave-segura', $usuario->password));
    }

    public function test_el_servicio_aprueba_y_rechaza_solo_solicitudes_pendientes(): void
    {
        $activa = $this->crearUsuario();
        $pendiente = $this->crearUsuario('pendiente', [
            'name' => 'Marlon Ayala',
            'username' => 'mayala',
            'email' => 'marlon.ayala@zambrano.com',
        ]);
        $servicio = app(UsuarioService::class);

        $aprobada = $servicio->aprobarSolicitud($pendiente->id);
        $this->assertSame('activo', $aprobada->estado);

        $this->expectException(\DomainException::class);
        $servicio->aprobarSolicitud($activa->id);
    }

    public function test_rechazar_elimina_la_solicitud_pendiente(): void
    {
        $administradora = $this->crearUsuario();
        $pendiente = $this->crearUsuario('pendiente', [
            'name' => 'Marlon Ayala',
            'username' => 'mayala',
            'email' => 'marlon.ayala@zambrano.com',
        ]);

        $this->actingAs($administradora)
            ->delete("/usuarios/{$pendiente->id}/rechazar")
            ->assertRedirect()
            ->assertSessionHas('exito');

        $this->assertDatabaseMissing('users', ['id' => $pendiente->id]);
    }

    public function test_la_creacion_rechaza_usuario_o_correo_duplicado(): void
    {
        $administradora = $this->crearUsuario();

        $this->actingAs($administradora)->post('/usuarios', [
            'name' => 'Otro Administrador',
            'username' => 'admin',
            'email' => 'admin@zambrano.com',
            'password' => 'clave-segura',
            'password_confirmation' => 'clave-segura',
        ])->assertSessionHasErrors(['username', 'email']);
    }

    public function test_los_listados_no_permiten_sin_sesion(): void
    {
        $this->get('/usuarios')->assertRedirect('/login');
        $this->get('/usuarios/crear')->assertRedirect('/login');
    }
}
