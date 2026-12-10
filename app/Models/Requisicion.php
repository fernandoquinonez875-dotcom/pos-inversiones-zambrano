<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Requisicion extends ModelBase
{
    protected $table = 'requisiciones';

    // numero_requisicion, estado y fecha_entrega los pone el servidor.
    protected $fillable = ['fecha_solicitud', 'solicitado_por', 'observaciones'];

    protected function casts(): array
    {
        return [
            'fecha_solicitud' => 'date:Y-m-d',
            'fecha_entrega' => 'date:Y-m-d',
        ];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleRequisicion::class, 'requisicion_id');
    }

    public function estaPendiente(): bool
    {
        return $this->estado === 'pendiente';
    }

    public function estaEnviada(): bool
    {
        return $this->estado === 'enviada';
    }

    // Se puede cancelar mientras no se haya recibido.
    public function sePuedeCancelar(): bool
    {
        return in_array($this->estado, ['pendiente', 'enviada'], true);
    }

    public function getColorEstadoAttribute(): string
    {
        return match ($this->estado) {
            'pendiente' => 'etiqueta-amarilla',
            'enviada' => 'etiqueta-azul',
            'recibida' => 'etiqueta-verde',
            default => 'etiqueta-gris',
        };
    }
}
