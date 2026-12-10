<?php

namespace App\Services;

use App\Models\DetalleFactura;
use App\Models\Factura;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Reglas de negocio de ventas. Recibe datos ya validados.
// Emitir descuenta existencia; anular o eliminar la devuelve (una sola vez).
class FacturaService
{
    public function __construct(private CierreCajaService $cierres)
    {
    }

    public function emitir(array $datos): Factura
    {
        return DB::transaction(function () use ($datos) {
            // No se vende si la caja de hoy ya se cerró.
            $this->cierres->exigirCajaAbierta(now()->toDateString());

            $ids = array_map(fn ($linea) => (int) $linea['producto_id'], $datos['detalles']);

            // Se bloquean los productos (en orden de id) antes de revisar la existencia:
            // así dos ventas al mismo tiempo no pueden vender la misma mercadería.
            $productos = Producto::whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineas = $this->calcularLineas($datos['detalles'], $productos);
            $subtotal = round(array_sum(array_column($lineas, 'subtotal')), 2);

            $factura = new Factura();
            $factura->cliente = $this->nombreCliente($datos['cliente'] ?? null);
            $factura->metodo_pago = $datos['metodo_pago'];
            $factura->fecha = now();
            $factura->subtotal = $subtotal;
            $factura->total = $subtotal; // sin impuesto ni descuento en esta fase
            $factura->estado = 'emitida';
            $factura->save();

            // El número sale del id, así nunca se repite.
            $factura->numero_factura = 'FAC-' . str_pad($factura->id, 6, '0', STR_PAD_LEFT);
            $factura->saveQuietly();

            foreach ($lineas as $linea) {
                $detalle = new DetalleFactura();
                $detalle->factura_id = $factura->id;
                $detalle->producto_id = $linea['producto']->id;
                $detalle->cantidad = $linea['cantidad'];
                $detalle->precio_unitario = $linea['precio_unitario'];
                $detalle->subtotal = $linea['subtotal'];
                $detalle->save();

                $producto = $linea['producto'];
                $producto->existencia_actual = round((float) $producto->existencia_actual - $linea['cantidad'], 2);
                $producto->save();
            }

            return $factura;
        });
    }

    // Solo se corrige el cliente y el método de pago; los productos y montos no cambian.
    public function actualizar(int $id, array $datos): Factura
    {
        return DB::transaction(function () use ($id, $datos) {
            $factura = Factura::lockForUpdate()->findOrFail($id);
            $this->exigirEmitida($factura, 'No se puede editar una factura anulada.');
            $this->cierres->exigirCajaAbierta($factura->fecha->toDateString());

            $factura->cliente = $this->nombreCliente($datos['cliente'] ?? null);
            $factura->metodo_pago = $datos['metodo_pago'];
            $factura->save();

            return $factura;
        });
    }

    public function anular(int $id): Factura
    {
        return DB::transaction(function () use ($id) {
            // Se bloquea y se revisa el estado antes de devolver: así se devuelve una sola vez.
            $factura = Factura::lockForUpdate()->findOrFail($id);
            $this->exigirEmitida($factura, 'Esta factura ya está anulada.');
            $this->cierres->exigirCajaAbierta($factura->fecha->toDateString());

            $this->marcarAnulada($factura);

            return $factura;
        });
    }

    // Si estaba emitida, primero se anula (devuelve la existencia) y luego va a la papelera.
    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id) {
            $factura = Factura::lockForUpdate()->findOrFail($id);
            $this->cierres->exigirCajaAbierta($factura->fecha->toDateString());

            if ($factura->estaEmitida()) {
                $this->marcarAnulada($factura);
            }

            $factura->delete();
        });
    }

    // Vuelve de la papelera como anulada: la existencia no se toca.
    public function restaurar(int $id): Factura
    {
        return DB::transaction(function () use ($id) {
            $factura = Factura::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $factura->restore();

            return $factura;
        });
    }

    // Revisa cada línea con el producto ya bloqueado y calcula los montos.
    private function calcularLineas(array $detalles, $productos): array
    {
        $lineas = [];
        $errores = [];

        foreach ($detalles as $clave => $detalle) {
            $producto = $productos->get((int) $detalle['producto_id']);
            $cantidad = round((float) $detalle['cantidad'], 2);

            if (! $producto) {
                $errores["detalles.$clave.producto_id"] = 'Ese producto ya no está disponible.';
                continue;
            }

            if ($producto->estado !== 'activo') {
                $errores["detalles.$clave.producto_id"] = "{$producto->nombre} está inactivo y no se puede vender.";
                continue;
            }

            if ($cantidad > (float) $producto->existencia_actual) {
                $errores["detalles.$clave.cantidad"] = "{$producto->nombre}: solo hay {$producto->existencia_texto} ({$producto->unidad_medida}) en existencia.";
                continue;
            }

            // El precio es el de venta actual del producto, no el que mande el cliente.
            $precio = (float) $producto->precio_venta;

            $lineas[] = [
                'producto' => $producto,
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'subtotal' => round($cantidad * $precio, 2),
            ];
        }

        if (! empty($errores)) {
            throw ValidationException::withMessages($errores);
        }

        return $lineas;
    }

    // Devuelve la existencia de cada producto y marca la factura como anulada.
    private function marcarAnulada(Factura $factura): void
    {
        $detalles = $factura->detalles()->get();

        $productos = Producto::withTrashed()
            ->whereIn('id', $detalles->pluck('producto_id'))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($detalles as $detalle) {
            $producto = $productos[$detalle->producto_id];
            $producto->existencia_actual = round((float) $producto->existencia_actual + (float) $detalle->cantidad, 2);
            $producto->save();
        }

        $factura->estado = 'anulada';
        $factura->fecha_anulacion = now();
        $factura->save();
    }

    private function nombreCliente(?string $cliente): string
    {
        $cliente = trim((string) $cliente);

        return $cliente === '' ? 'Consumidor final' : $cliente;
    }

    private function exigirEmitida(Factura $factura, string $mensaje): void
    {
        if (! $factura->estaEmitida()) {
            throw ValidationException::withMessages(['general' => $mensaje]);
        }
    }
}
