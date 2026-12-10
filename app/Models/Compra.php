<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Compra extends ModelBase
{
    protected $table = 'compras';

    // total, estado y fecha_recepcion los pone el servidor, no el cliente.
    protected $fillable = ['numero_documento', 'proveedor', 'fecha'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date:Y-m-d',
            'total' => 'decimal:2',
            'fecha_recepcion' => 'datetime',
        ];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleCompra::class, 'compra_id');
    }

    public function estaPendiente(): bool
    {
        return $this->estado === 'pendiente';
    }
}
