<?php

namespace Tests\Feature;

use Database\Seeders\UsuarioApiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sin_sesion_redirige_al_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/productos')->assertRedirect('/login');
    }

    public function test_la_pantalla_de_login_carga(): void
    {
        $this->get('/login')->assertOk()->assertSee('Iniciar sesión');
    }

    public function test_login_web_correcto_entra_al_sistema(): void
    {
        $this->seed(UsuarioApiSeeder::class);

        $this->post('/login', ['username' => 'admin', 'password' => '12345678'])
            ->assertRedirect('/');

        $this->assertAuthenticated();
    }

    public function test_la_api_sin_token_responde_401(): void
    {
        $this->getJson('/api/productos')
            ->assertStatus(401)
            ->assertJson(['message' => 'No autenticado.']);
    }

    public function test_login_api_con_credenciales_incorrectas(): void
    {
        $this->seed(UsuarioApiSeeder::class);

        $this->postJson('/api/login', ['username' => 'admin', 'password' => 'otra-clave'])
            ->assertStatus(401)
            ->assertJson(['message' => 'Credenciales incorrectas.']);
    }

    public function test_login_api_devuelve_token_y_permite_consultar(): void
    {
        $this->seed(UsuarioApiSeeder::class);

        $token = $this->postJson('/api/login', ['username' => 'admin', 'password' => '12345678'])
            ->assertOk()
            ->assertJsonStructure(['token', 'tipo', 'vence_en'])
            ->json('token');

        $this->withToken($token)->getJson('/api/me')
            ->assertOk()
            ->assertJson(['username' => 'admin']);
    }
}
