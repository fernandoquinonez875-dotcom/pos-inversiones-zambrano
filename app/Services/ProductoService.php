<?php

namespace App\Services;

use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Reglas de negocio de productos. Recibe datos ya validados.
class ProductoService
{
    public function crear(array $datos): Producto
    {
        return DB::transaction(function () use ($datos) {
            $datos['existencia_actual'] = $datos['existencia_actual'] ?? 0;

            $producto = new Producto();
            $producto->fill($datos);
            $producto->save();

            return $producto;
        });
    }

    public function actualizar(int $id, array $datos): Producto
    {
        return DB::transaction(function () use ($id, $datos) {
            // Se bloquea la fila para que nadie más la cambie al mismo tiempo.
            $producto = Producto::lockForUpdate()->findOrFail($id);

            $producto->fill($datos);
            $producto->save();

            return $producto;
        });
    }

    // Devuelve 'eliminado' o 'desactivado' (si el producto ya tiene ventas).
    public function eliminar(int $id): string
    {
        return DB::transaction(function () use ($id) {
            $producto = Producto::lockForUpdate()->findOrFail($id);

            if ($this->tieneVentas($producto)) {
                $producto->estado = 'inactivo';
                $producto->save();

                return 'desactivado';
            }

            $producto->delete();

            return 'eliminado';
        });
    }

    public function restaurar(int $id): Producto
    {
        return DB::transaction(function () use ($id) {
            $producto = Producto::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $producto->restore();

            return $producto;
        });
    }

    // La tabla de líneas de factura se crea en el módulo de Facturación.
    // Mientras no exista, ningún producto tiene ventas.
    private function tieneVentas(Producto $producto): bool
    {
        if (! Schema::hasTable('detalle_facturas')) {
            return false;
        }

        return DB::table('detalle_facturas')->where('producto_id', $producto->id)->exists();
    }
}
