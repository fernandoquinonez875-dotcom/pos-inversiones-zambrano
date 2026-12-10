<?php

namespace App\Models;

use App\Models\Concerns\FormatoCantidad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Línea de una factura. La auditoría y la papelera van en el encabezado.
class DetalleFactura extends Model
{
    use FormatoCantidad;

    protected $table = 'detalle_facturas';

    protected $fillable = ['producto_id', 'cantidad'];

    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:2',
            'precio_unitario' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class, 'factura_id');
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
