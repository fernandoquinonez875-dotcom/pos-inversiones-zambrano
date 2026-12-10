<?php

namespace App\Models;

use App\Models\Concerns\FormatoCantidad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Línea de una compra. La auditoría y la papelera van en el encabezado (Compra).
class DetalleCompra extends Model
{
    use FormatoCantidad;

    protected $table = 'detalle_compras';

    protected $fillable = ['producto_id', 'cantidad', 'costo_unitario'];

    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:2',
            'costo_unitario' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id')->withTrashed();
    }

    public function getCantidadTextoAttribute(): string
    {
        return $this->sinCerosFinales($this->cantidad);
    }
}
