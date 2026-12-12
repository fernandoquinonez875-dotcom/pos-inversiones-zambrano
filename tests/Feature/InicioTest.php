<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\CierreCaja;
use App\Models\Compra;
use App\Models\Factura;
use App\Models\Producto;
use App\Models\Requisicion;
use App\Models\User;
use App\Queries\InicioQuery;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InicioTest extends TestCase
{
    private int $numero = 0;

    protected function setUp(): void
    {
        parent::setUp();

        // Estas pruebas solo crean tablas en una base temporal en memoria.
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));
        foreach (glob(database_path('migrations/*.php')) as $archivo) {
            (require $archivo)->up();
        }

        $this->travelTo(Carbon::parse('2026-12-12 12:00:00'));
        $this->actingAs(User::factory()->create(['username' => 'prueba']));
    }

    private function factura(array $datos = []): Factura
    {
        return Factura::forceCreate(array_merge([
            'numero_factura' => 'FAC-PRUEBA-'.++$this->numero,
            'fecha' => now(),
            'cliente' => 'Consumidor final',
            'metodo_pago' => 'efectivo',
            'subtotal' => 10,
            'total' => 10,
            'estado' => 'emitida',
        ], $datos));
    }

    public function test_inicio_sin_movimientos_entrega_ceros_y_listas_vacias(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewHas('fecha', fn ($fecha) => $fecha->toDateString() === '2026-12-12')
            ->assertViewHas('ventas', ['efectivo' => 0.0, 'transferencias' => 0.0, 'facturas' => 0, 'total' => 0.0])
            ->assertViewHas('contadoresMenu', ['productos' => 0, 'compras' => 0, 'requisiciones' => 0])
            ->assertViewHas('caja', fn ($caja) => $caja === null)
            ->assertViewHas('ultimasFacturas', fn ($facturas) => $facturas->isEmpty())
            ->assertDontSee('class="contador"', false);
    }

    public function test_ventas_solo_suman_emitidas_de_hoy_fuera_de_la_papelera(): void
    {
        $this->factura(['fecha' => '2026-12-12 00:00:00', 'total' => 100.10]);
        $this->factura(['fecha' => '2026-12-12 23:59:59', 'total' => 25.20]);
        $this->factura(['total' => 15.30, 'metodo_pago' => 'transferencia']);
        $this->factura(['total' => 900, 'estado' => 'anulada']);
        $this->factura(['fecha' => '2026-12-11 23:59:59', 'total' => 1000]);
        $this->factura(['fecha' => '2026-12-13 00:00:00', 'total' => 2000]);
        $this->factura(['total' => 3000])->delete();

        $ventas = app(InicioQuery::class)->resumen()['ventas'];
        $this->assertSame(3, $ventas['facturas']);
        $this->assertSame(125.30, $ventas['efectivo']);
        $this->assertSame(15.30, $ventas['transferencias']);
        $this->assertSame(140.60, $ventas['total']);
    }

    public function test_contadores_respetan_minimos_estados_y_papelera(): void
    {
        $categoria = Categoria::create(['nombre' => 'Granos']);
        foreach ([[0, 1, 'activo'], [1, 1, 'inactivo'], [2, 1, 'activo'], [0, 1, 'activo']] as $indice => [$actual, $minima, $estado]) {
            $producto = Producto::create([
                'codigo' => 'PRUEBA-'.$indice, 'nombre' => 'Producto '.$indice, 'categoria_id' => $categoria->id,
                'unidad_medida' => 'unidad', 'precio_costo' => 1, 'precio_venta' => 2,
                'existencia_actual' => $actual, 'existencia_minima' => $minima, 'estado' => $estado,
            ]);
            if ($indice === 3) {
                $producto->delete();
            }
        }
        foreach (['pendiente', 'recibida', 'pendiente'] as $indice => $estado) {
            $compra = Compra::forceCreate(['numero_documento' => 'C-'.$indice, 'proveedor' => 'Proveedor', 'fecha' => now(), 'total' => 10, 'estado' => $estado]);
            if ($indice === 2) {
                $compra->delete();
            }
        }
        foreach (['pendiente', 'enviada', 'recibida', 'cancelada', 'pendiente'] as $indice => $estado) {
            $requisicion = Requisicion::forceCreate(['fecha_solicitud' => now(), 'solicitado_por' => 'Administradora', 'estado' => $estado]);
            if ($indice === 4) {
                $requisicion->delete();
            }
        }

        $this->assertSame(['productos' => 2, 'compras' => 1, 'requisiciones' => 1], app(InicioQuery::class)->contadores());
        $this->get('/productos')->assertOk()->assertSee('2 productos con existencia baja')->assertSee('1 compra pendiente')->assertSee('1 requisición pendiente');
        Compra::create(['numero_documento' => 'C-NUEVA', 'proveedor' => 'Proveedor', 'fecha' => now(), 'estado' => 'pendiente']);
        $this->get('/productos')->assertOk()->assertSee('2 compras pendientes');
    }

    public function test_caja_de_hoy_distingue_abierta_cerrada_y_papelera(): void
    {
        CierreCaja::create(['fecha' => '2026-12-11', 'responsable' => 'Administradora', 'fondo_inicial' => 500, 'estado' => 'abierto']);
        $this->assertNull(app(InicioQuery::class)->resumen()['caja']);

        $caja = CierreCaja::create(['fecha' => '2026-12-12', 'responsable' => 'Administradora', 'fondo_inicial' => 500, 'estado' => 'abierto']);
        $this->assertSame($caja->id, app(InicioQuery::class)->resumen()['caja']->id);
        $this->assertTrue(app(InicioQuery::class)->resumen()['caja']->estaAbierto());
        $caja->estado = 'cerrado';
        $caja->save();
        $this->assertFalse(app(InicioQuery::class)->resumen()['caja']->estaAbierto());
        $caja->delete();
        $this->assertTrue(app(InicioQuery::class)->resumen()['caja']->trashed());
    }

    public function test_ultimas_facturas_tienen_orden_estable_y_limite(): void
    {
        $ayer = $this->factura(['fecha' => '2026-12-11 10:00:00']);
        $emitidas = collect();
        for ($i = 0; $i < 6; $i++) {
            $emitidas->push($this->factura());
        }
        $anulada = $this->factura(['estado' => 'anulada']);
        $this->factura()->delete();

        $ultimas = app(InicioQuery::class)->resumen()['ultimasFacturas'];
        $this->assertSame(5, $ultimas->count());
        $this->assertSame([$anulada->id, ...$emitidas->reverse()->take(4)->pluck('id')->all()], $ultimas->pluck('id')->all());
        $this->assertSame('anulada', $ultimas->first()->estado);
        $this->assertFalse($ultimas->contains('id', $ayer->id));
    }

    public function test_inicio_no_repite_las_consultas_de_contadores(): void
    {
        DB::enableQueryLog();
        $this->get('/')->assertOk();
        $consultas = collect(DB::getQueryLog())->pluck('query');
        foreach (['productos', 'compras', 'requisiciones'] as $tabla) {
            $this->assertCount(1, $consultas->filter(fn ($sql) => str_contains($sql, 'count(*)') && str_contains($sql, '"'.$tabla.'"')));
        }

        DB::flushQueryLog();
        $this->get('/productos', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();
        $this->assertEmpty(collect(DB::getQueryLog())->filter(fn ($consulta) => str_contains($consulta['query'], '"compras"') || str_contains($consulta['query'], '"requisiciones"')));
    }

    public function test_contador_muestra_99_mas_y_conserva_cantidad_accesible(): void
    {
        for ($i = 0; $i < 100; $i++) {
            Requisicion::create(['fecha_solicitud' => now(), 'solicitado_por' => 'Administradora', 'estado' => 'pendiente']);
        }
        $this->get('/')->assertOk()->assertSee('99+')->assertSee('100 requisiciones pendientes');
    }

    public function test_inicio_exige_sesion_y_login_no_consulta_contadores(): void
    {
        Auth::logout();
        DB::enableQueryLog();
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $this->assertEmpty(collect(DB::getQueryLog())->filter(fn ($consulta) => preg_match('/"(productos|compras|requisiciones|facturas|cierres_caja)"/', $consulta['query'])));
    }
}
