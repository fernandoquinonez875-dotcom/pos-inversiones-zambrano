<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Tabla de apoyo: guarda cada cambio del precio de venta.
class HistorialPrecio extends Model
{
    protected $table = 'historial_precios';

    public $timestamps = false;

    protected $fillable = ['producto_id', 'precio_anterior', 'precio_nuevo', 'fecha'];

    protected function casts(): array
    {
        return [
            'precio_anterior' => 'decimal:2',
            'precio_nuevo' => 'decimal:2',
            'fecha' => 'datetime',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}
