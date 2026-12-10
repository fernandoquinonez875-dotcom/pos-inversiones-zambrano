<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Database\Seeders\UsuarioApiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FacturaStockTest extends TestCase
{
    use RefreshDatabase;

    private Producto $producto;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UsuarioApiSeeder::class);
        Sanctum::actingAs(User::where('username', 'admin')->first());

        $categoria = new Categoria();
        $categoria->nombre = 'Granos';
        $categoria->save();

        $this->producto = new Producto();
        $this->producto->codigo = 'T001';
        $this->producto->nombre = 'Arroz de prueba';
        $this->producto->categoria_id = $categoria->id;
        $this->producto->unidad_medida = 'libra';
        $this->producto->precio_costo = 10;
        $this->producto->precio_venta = 15;
        $this->producto->existencia_actual = 5;
        $this->producto->existencia_minima = 1;
        $this->producto->save();
    }

    private function vender(float $cantidad)
    {
        return $this->postJson('/api/facturas', [
            'metodo_pago' => 'efectivo',
            'detalles' => [
                ['producto_id' => $this->producto->id, 'cantidad' => $cantidad],
            ],
        ]);
    }

    public function test_no_se_vende_mas_de_la_existencia(): void
    {
        $this->vender(6)->assertStatus(422);

        $this->assertEquals(5, $this->producto->fresh()->existencia_actual);
    }

    public function test_emitir_descuenta_y_anular_devuelve_la_existencia(): void
    {
        // El total lo calcula el servidor con el precio del sistema
        $factura = $this->vender(2)
            ->assertStatus(201)
            ->assertJson(['total' => '30.00', 'estado' => 'emitida'])
            ->json();

        $this->assertEquals(3, $this->producto->fresh()->existencia_actual);

        $this->postJson("/api/facturas/{$factura['id']}/anular")->assertOk();
        $this->assertEquals(5, $this->producto->fresh()->existencia_actual);

        // Anular dos veces no vuelve a sumar
        $this->postJson("/api/facturas/{$factura['id']}/anular")->assertStatus(422);
        $this->assertEquals(5, $this->producto->fresh()->existencia_actual);
    }

    public function test_con_la_caja_cerrada_la_factura_ya_no_se_toca(): void
    {
        $factura = $this->vender(1)->assertStatus(201)->json();

        // Cuadre: fondo 500 + venta en efectivo 15 = 515
        $cierre = $this->postJson('/api/cierres-caja', [
            'fecha' => now()->toDateString(),
            'responsable' => 'Administradora General',
            'fondo_inicial' => 500,
        ])->assertStatus(201)->json();

        $this->postJson("/api/cierres-caja/{$cierre['id']}/cerrar", ['efectivo_contado' => 515])
            ->assertOk()
            ->assertJson(['efectivo_esperado' => '515.00', 'diferencia' => '0.00']);

        // La API rechaza el cambio y la vista ya no ofrece los botones
        $this->postJson("/api/facturas/{$factura['id']}/anular")->assertStatus(422);

        $usuario = User::where('username', 'admin')->first();

        $this->actingAs($usuario)->get("/facturas/{$factura['id']}")
            ->assertOk()
            ->assertSee('la factura no se puede editar, anular ni eliminar')
            ->assertDontSee('Eliminar factura');

        $this->actingAs($usuario)->get("/facturas/{$factura['id']}/editar")
            ->assertRedirect("/facturas/{$factura['id']}");
    }
}
