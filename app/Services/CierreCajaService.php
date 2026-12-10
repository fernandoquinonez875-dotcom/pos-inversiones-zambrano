<?php

namespace App\Services;

use App\Models\CierreCaja;
use App\Models\Factura;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Reglas de negocio del cierre de caja. Recibe datos ya validados.
// Efectivo esperado = fondo inicial + ventas en efectivo del día (las transferencias no entran).
// Diferencia = efectivo contado - efectivo esperado.
class CierreCajaService
{
    public function abrir(array $datos): CierreCaja
    {
        try {
            return DB::transaction(function () use ($datos) {
                $cierre = new CierreCaja();
                $cierre->fecha = $datos['fecha'];
                $cierre->responsable = $datos['responsable'];
                $cierre->fondo_inicial = round((float) $datos['fondo_inicial'], 2);
                $cierre->observaciones = $datos['observaciones'] ?? null;
                $cierre->estado = 'abierto';
                $cierre->save();

                return $cierre;
            });
        } catch (UniqueConstraintViolationException) {
            // Dos personas abrieron la misma fecha a la vez: la base de datos frena a la segunda.
            throw ValidationException::withMessages(['fecha' => 'Ya existe un cierre para esa fecha.']);
        }
    }

    public function actualizar(int $id, array $datos): CierreCaja
    {
        return DB::transaction(function () use ($id, $datos) {
            $cierre = CierreCaja::lockForUpdate()->findOrFail($id);

            if (! $cierre->estaAbierto()) {
                // Cerrado: solo se aceptan cambios en las observaciones.
                $cambiaResponsable = array_key_exists('responsable', $datos) && $datos['responsable'] !== $cierre->responsable;
                $cambiaFondo = array_key_exists('fondo_inicial', $datos)
                    && round((float) $datos['fondo_inicial'], 2) !== round((float) $cierre->fondo_inicial, 2);

                if ($cambiaResponsable || $cambiaFondo) {
                    throw ValidationException::withMessages([
                        'general' => 'Un cierre ya cerrado solo permite cambiar las observaciones.',
                    ]);
                }
            } else {
                if (array_key_exists('responsable', $datos)) {
                    $cierre->responsable = $datos['responsable'];
                }
                if (array_key_exists('fondo_inicial', $datos)) {
                    $cierre->fondo_inicial = round((float) $datos['fondo_inicial'], 2);
                }
            }

            if (array_key_exists('observaciones', $datos)) {
                $cierre->observaciones = $datos['observaciones'];
            }

            $cierre->save();

            return $cierre;
        });
    }

    public function cerrar(int $id, array $datos): CierreCaja
    {
        return DB::transaction(function () use ($id, $datos) {
            // Bloqueo del cierre: una venta de ese día que esté en curso termina primero
            // y entra en la suma; las que vengan después ven la caja cerrada y se rechazan.
            $cierre = CierreCaja::lockForUpdate()->findOrFail($id);

            if (! $cierre->estaAbierto()) {
                throw ValidationException::withMessages(['general' => 'Este cierre ya está cerrado.']);
            }

            // Los totales se vuelven a calcular aquí, nunca se toman del cliente.
            $totales = $this->calcularTotales($cierre->fecha->toDateString());
            $esperado = round((float) $cierre->fondo_inicial + $totales['efectivo'], 2);
            $contado = round((float) $datos['efectivo_contado'], 2);

            $cierre->total_efectivo = $totales['efectivo'];
            $cierre->total_transferencias = $totales['transferencias'];
            $cierre->efectivo_esperado = $esperado;
            $cierre->efectivo_contado = $contado;
            $cierre->diferencia = round($contado - $esperado, 2);
            if (array_key_exists('observaciones', $datos)) {
                $cierre->observaciones = $datos['observaciones'];
            }
            $cierre->estado = 'cerrado';
            $cierre->fecha_cierre = now();
            $cierre->save();

            return $cierre;
        });
    }

    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id) {
            $cierre = CierreCaja::lockForUpdate()->findOrFail($id);

            if (! $cierre->estaAbierto()) {
                throw ValidationException::withMessages(['general' => 'Un cierre ya cerrado no se puede eliminar.']);
            }

            $cierre->delete();
        });
    }

    public function restaurar(int $id): CierreCaja
    {
        return DB::transaction(function () use ($id) {
            $cierre = CierreCaja::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $cierre->restore();

            return $cierre;
        });
    }

    // Suma las facturas emitidas del día por método de pago (las anuladas no cuentan).
    public function calcularTotales(string $fecha): array
    {
        $filas = Factura::whereDate('fecha', $fecha)
            ->where('estado', 'emitida')
            ->selectRaw('metodo_pago, SUM(total) as suma, COUNT(*) as cantidad')
            ->groupBy('metodo_pago')
            ->get()
            ->keyBy('metodo_pago');

        return [
            'efectivo' => round((float) ($filas['efectivo']->suma ?? 0), 2),
            'transferencias' => round((float) ($filas['transferencia']->suma ?? 0), 2),
            'facturas' => (int) $filas->sum('cantidad'),
        ];
    }

    // Resumen para mostrar: en vivo si está abierto, los montos guardados si ya se cerró.
    public function resumen(CierreCaja $cierre): array
    {
        if ($cierre->estaAbierto()) {
            $totales = $this->calcularTotales($cierre->fecha->toDateString());

            return [
                'ventas_efectivo' => $totales['efectivo'],
                'ventas_transferencia' => $totales['transferencias'],
                'efectivo_esperado' => round((float) $cierre->fondo_inicial + $totales['efectivo'], 2),
                'facturas' => $totales['facturas'],
                'en_vivo' => true,
            ];
        }

        return [
            'ventas_efectivo' => (float) $cierre->total_efectivo,
            'ventas_transferencia' => (float) $cierre->total_transferencias,
            'efectivo_esperado' => (float) $cierre->efectivo_esperado,
            'facturas' => $this->calcularTotales($cierre->fecha->toDateString())['facturas'],
            'en_vivo' => false,
        ];
    }

    // De una lista de fechas (Y-m-d), devuelve las que ya tienen la caja cerrada.
    // Las vistas de facturas la usan para no mostrar botones que se van a rechazar.
    public function fechasCerradas(iterable $fechas): array
    {
        return CierreCaja::where('estado', 'cerrado')
            ->whereIn('fecha', collect($fechas)->unique()->values())
            ->get(['fecha'])
            ->map(fn ($cierre) => $cierre->fecha->toDateString())
            ->all();
    }

    // La usa Facturación: si la caja de ese día está cerrada, no se permiten cambios.
    // sharedLock: varias ventas pueden revisar a la vez, pero esperan si alguien está cerrando.
    public function exigirCajaAbierta(string $fecha): void
    {
        $cierre = CierreCaja::where('fecha', $fecha)->sharedLock()->first();

        if ($cierre && ! $cierre->estaAbierto()) {
            $texto = $cierre->fecha->format('d/m/Y');

            throw ValidationException::withMessages([
                'general' => "La caja del {$texto} ya está cerrada: no se pueden hacer ventas ni cambios en sus facturas.",
            ]);
        }
    }
}
