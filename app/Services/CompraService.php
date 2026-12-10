<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Reglas de negocio de compras. Recibe datos ya validados.
class CompraService
{
    public function crear(array $datos): Compra
    {
        return DB::transaction(function () use ($datos) {
            $lineas = $this->calcularLineas($datos['detalles']);

            $compra = new Compra();
            $this->asignarEncabezado($compra, $datos);
            $compra->estado = 'pendiente';
            $compra->total = $this->sumarTotal($lineas);
            $compra->save();

            $this->guardarLineas($compra, $lineas);

            return $compra;
        });
    }

    public function actualizar(int $id, array $datos): Compra
    {
        return DB::transaction(function () use ($id, $datos) {
            $compra = Compra::lockForUpdate()->findOrFail($id);
            $this->exigirPendiente($compra, 'No se puede editar una compra que ya fue recibida.');

            $lineas = $this->calcularLineas($datos['detalles']);

            $this->asignarEncabezado($compra, $datos);
            $compra->total = $this->sumarTotal($lineas);
            $compra->save();

            // Se quitan las líneas anteriores una por una y se guardan las nuevas.
            foreach ($compra->detalles as $detalle) {
                $detalle->delete();
            }
            $this->guardarLineas($compra, $lineas);

            return $compra;
        });
    }

    // Suma la mercadería al inventario. Solo se puede hacer una vez.
    public function recibir(int $id): Compra
    {
        return DB::transaction(function () use ($id) {
            // Se bloquea la compra: si dos personas presionan "recibir" a la vez,
            // la segunda espera y luego ve que ya no está pendiente.
            $compra = Compra::lockForUpdate()->findOrFail($id);
            $this->exigirPendiente($compra, 'Esta compra ya fue recibida.');

            $detalles = $compra->detalles()->get();

            // Se bloquean los productos en orden de id para evitar bloqueos cruzados.
            $productos = Producto::withTrashed()
                ->whereIn('id', $detalles->pluck('producto_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($productos as $producto) {
                if ($producto->trashed()) {
                    throw ValidationException::withMessages([
                        'general' => "El producto {$producto->codigo} - {$producto->nombre} está en la papelera. Restáurelo antes de recibir la compra.",
                    ]);
                }
            }

            foreach ($detalles as $detalle) {
                $producto = $productos[$detalle->producto_id];
                $producto->existencia_actual = round((float) $producto->existencia_actual + (float) $detalle->cantidad, 2);
                $producto->precio_costo = $detalle->costo_unitario;
                $producto->save();
            }

            $compra->estado = 'recibida';
            $compra->fecha_recepcion = now();
            $compra->save();

            return $compra;
        });
    }

    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id) {
            $compra = Compra::lockForUpdate()->findOrFail($id);
            $this->exigirPendiente($compra, 'No se puede eliminar una compra que ya fue recibida.');

            $compra->delete();
        });
    }

    public function restaurar(int $id): Compra
    {
        return DB::transaction(function () use ($id) {
            $compra = Compra::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $compra->restore();

            return $compra;
        });
    }

    private function asignarEncabezado(Compra $compra, array $datos): void
    {
        $compra->numero_documento = $datos['numero_documento'];
        $compra->proveedor = $datos['proveedor'];
        $compra->fecha = $datos['fecha'];
    }

    // El subtotal lo calcula el servidor: cantidad x costo, redondeado a 2 decimales.
    private function calcularLineas(array $detalles): array
    {
        $lineas = [];

        foreach ($detalles as $detalle) {
            $lineas[] = [
                'producto_id' => (int) $detalle['producto_id'],
                'cantidad' => round((float) $detalle['cantidad'], 2),
                'costo_unitario' => round((float) $detalle['costo_unitario'], 2),
                'subtotal' => round((float) $detalle['cantidad'] * (float) $detalle['costo_unitario'], 2),
            ];
        }

        return $lineas;
    }

    private function sumarTotal(array $lineas): float
    {
        return round(array_sum(array_column($lineas, 'subtotal')), 2);
    }

    private function guardarLineas(Compra $compra, array $lineas): void
    {
        foreach ($lineas as $linea) {
            $detalle = new DetalleCompra();
            $detalle->compra_id = $compra->id;
            $detalle->producto_id = $linea['producto_id'];
            $detalle->cantidad = $linea['cantidad'];
            $detalle->costo_unitario = $linea['costo_unitario'];
            $detalle->subtotal = $linea['subtotal'];
            $detalle->save();
        }
    }

    private function exigirPendiente(Compra $compra, string $mensaje): void
    {
        if (! $compra->estaPendiente()) {
            throw ValidationException::withMessages(['general' => $mensaje]);
        }
    }
}
