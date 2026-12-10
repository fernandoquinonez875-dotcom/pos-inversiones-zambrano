<?php

namespace App\Services;

use App\Models\DetalleRequisicion;
use App\Models\Producto;
use App\Models\Requisicion;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Reglas de negocio de requisiciones a la bodega. Recibe datos ya validados.
// Estados: pendiente -> enviada -> recibida; pendiente o enviada -> cancelada.
class RequisicionService
{
    public function crear(array $datos): Requisicion
    {
        return DB::transaction(function () use ($datos) {
            $requisicion = new Requisicion();
            $this->asignarEncabezado($requisicion, $datos);
            $requisicion->estado = 'pendiente';
            $requisicion->save();

            // El número sale del id, así nunca se repite.
            $requisicion->numero_requisicion = 'REQ-' . str_pad($requisicion->id, 5, '0', STR_PAD_LEFT);
            $requisicion->saveQuietly();

            $this->guardarLineas($requisicion, $datos['detalles']);

            return $requisicion;
        });
    }

    public function actualizar(int $id, array $datos): Requisicion
    {
        return DB::transaction(function () use ($id, $datos) {
            $requisicion = Requisicion::lockForUpdate()->findOrFail($id);
            $this->exigirEstado($requisicion, ['pendiente'], 'Solo se pueden editar las requisiciones pendientes.');

            $this->asignarEncabezado($requisicion, $datos);
            $requisicion->save();

            foreach ($requisicion->detalles as $detalle) {
                $detalle->delete();
            }
            $this->guardarLineas($requisicion, $datos['detalles']);

            return $requisicion;
        });
    }

    // La bodega despachó el pedido.
    public function enviar(int $id): Requisicion
    {
        return DB::transaction(function () use ($id) {
            $requisicion = Requisicion::lockForUpdate()->findOrFail($id);
            $this->exigirEstado($requisicion, ['pendiente'], 'Solo se puede marcar como enviada una requisición pendiente.');

            $requisicion->estado = 'enviada';
            $requisicion->save();

            return $requisicion;
        });
    }

    // Llegó el pedido: la existencia sube según la cantidad recibida de cada línea.
    // $lineas: [['id' => id de la línea, 'cantidad_recibida' => número], ...]
    public function recibir(int $id, array $lineas): Requisicion
    {
        return DB::transaction(function () use ($id, $lineas) {
            // Se bloquea y se revisa el estado antes de tocar el stock: así se aplica una sola vez.
            $requisicion = Requisicion::lockForUpdate()->findOrFail($id);

            if ($requisicion->estado === 'pendiente') {
                throw ValidationException::withMessages(['general' => 'Primero marque la requisición como enviada.']);
            }
            $this->exigirEstado($requisicion, ['enviada'], 'Esta requisición ya fue recibida o está cancelada.');

            $detalles = $requisicion->detalles()->get()->keyBy('id');
            $recibidas = $this->revisarCantidades($detalles, $lineas);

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
                        'general' => "El producto {$producto->codigo} - {$producto->nombre} está en la papelera. Restáurelo antes de recibir.",
                    ]);
                }
            }

            foreach ($detalles as $detalle) {
                $cantidad = $recibidas[$detalle->id];

                $detalle->cantidad_recibida = $cantidad;
                $detalle->save();

                $producto = $productos[$detalle->producto_id];
                $producto->existencia_actual = round((float) $producto->existencia_actual + $cantidad, 2);
                $producto->save();
            }

            $requisicion->estado = 'recibida';
            $requisicion->fecha_entrega = now()->toDateString();
            $requisicion->save();

            return $requisicion;
        });
    }

    public function cancelar(int $id): Requisicion
    {
        return DB::transaction(function () use ($id) {
            $requisicion = Requisicion::lockForUpdate()->findOrFail($id);
            $this->exigirEstado($requisicion, ['pendiente', 'enviada'], 'Solo se pueden cancelar requisiciones pendientes o enviadas.');

            $requisicion->estado = 'cancelada';
            $requisicion->save();

            return $requisicion;
        });
    }

    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id) {
            $requisicion = Requisicion::lockForUpdate()->findOrFail($id);
            $this->exigirEstado($requisicion, ['pendiente'], 'Solo se pueden eliminar las requisiciones pendientes.');

            $requisicion->delete();
        });
    }

    public function restaurar(int $id): Requisicion
    {
        return DB::transaction(function () use ($id) {
            $requisicion = Requisicion::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $requisicion->restore();

            return $requisicion;
        });
    }

    // Revisa que vengan todas las líneas, que sean de esta requisición
    // y que ninguna pase de lo solicitado. Devuelve [id de línea => cantidad].
    private function revisarCantidades($detalles, array $lineas): array
    {
        $recibidas = [];
        $errores = [];

        foreach ($lineas as $clave => $linea) {
            $detalle = $detalles->get((int) $linea['id']);

            if (! $detalle) {
                $errores["detalles.$clave.id"] = 'Esa línea no pertenece a esta requisición.';
                continue;
            }

            $cantidad = round((float) $linea['cantidad_recibida'], 2);
            if ($cantidad > (float) $detalle->cantidad_solicitada) {
                $errores["detalles.$clave.cantidad_recibida"] = "No puede ser mayor que lo solicitado ({$detalle->cantidad_solicitada_texto}).";
                continue;
            }

            $recibidas[$detalle->id] = $cantidad;
        }

        if (empty($errores) && count($recibidas) !== $detalles->count()) {
            $errores['general'] = 'Indique la cantidad recibida de todos los productos de la requisición.';
        }

        if (empty($errores) && array_sum($recibidas) <= 0) {
            $errores['general'] = 'Debe recibir al menos un producto. Si no llegó nada, cancele la requisición.';
        }

        if (! empty($errores)) {
            throw ValidationException::withMessages($errores);
        }

        return $recibidas;
    }

    private function asignarEncabezado(Requisicion $requisicion, array $datos): void
    {
        $requisicion->fecha_solicitud = $datos['fecha_solicitud'];
        $requisicion->solicitado_por = $datos['solicitado_por'];
        $requisicion->observaciones = $datos['observaciones'] ?? null;
    }

    private function guardarLineas(Requisicion $requisicion, array $lineas): void
    {
        foreach ($lineas as $linea) {
            $detalle = new DetalleRequisicion();
            $detalle->requisicion_id = $requisicion->id;
            $detalle->producto_id = (int) $linea['producto_id'];
            $detalle->cantidad_solicitada = round((float) $linea['cantidad_solicitada'], 2);
            $detalle->save();
        }
    }

    private function exigirEstado(Requisicion $requisicion, array $permitidos, string $mensaje): void
    {
        if (! in_array($requisicion->estado, $permitidos, true)) {
            throw ValidationException::withMessages(['general' => $mensaje]);
        }
    }
}
