<?php

namespace App\Models;

class CierreCaja extends ModelBase
{
    protected $table = 'cierres_caja';

    // Los totales, la diferencia y el estado los calcula el servidor.
    protected $fillable = ['fecha', 'responsable', 'fondo_inicial', 'observaciones'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date:Y-m-d',
            'fondo_inicial' => 'decimal:2',
            'total_efectivo' => 'decimal:2',
            'total_transferencias' => 'decimal:2',
            'efectivo_esperado' => 'decimal:2',
            'efectivo_contado' => 'decimal:2',
            'diferencia' => 'decimal:2',
            'fecha_cierre' => 'datetime',
        ];
    }

    public function estaAbierto(): bool
    {
        return $this->estado === 'abierto';
    }

    // cuadrado, faltante o sobrante (solo cuando ya está cerrado)
    public function getTipoDiferenciaAttribute(): ?string
    {
        if ($this->estaAbierto() || $this->diferencia === null) {
            return null;
        }

        $diferencia = (float) $this->diferencia;

        if ($diferencia < 0) {
            return 'faltante';
        }

        return $diferencia > 0 ? 'sobrante' : 'cuadrado';
    }

    public function getColorDiferenciaAttribute(): string
    {
        return match ($this->tipo_diferencia) {
            'faltante' => 'etiqueta-roja',
            'sobrante' => 'etiqueta-azul',
            'cuadrado' => 'etiqueta-verde',
            default => 'etiqueta-gris',
        };
    }
}
