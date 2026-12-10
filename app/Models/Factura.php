<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Factura extends ModelBase
{
    protected $table = 'facturas';

    // Número, fecha, montos y estado los pone el servidor.
    protected $fillable = ['cliente', 'metodo_pago'];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'fecha_anulacion' => 'datetime',
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleFactura::class, 'factura_id');
    }

    public function estaEmitida(): bool
    {
        return $this->estado === 'emitida';
    }
}
