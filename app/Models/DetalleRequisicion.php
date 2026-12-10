<?php

namespace App\Models;

use App\Models\Concerns\FormatoCantidad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Línea de una requisición. La auditoría y la papelera van en el encabezado.
class DetalleRequisicion extends Model
{
    use FormatoCantidad;

    protected $table = 'detalle_requisiciones';

    protected $fillable = ['producto_id', 'cantidad_solicitada'];

    protected function casts(): array
    {
        return [
            'cantidad_solicitada' => 'decimal:2',
            'cantidad_recibida' => 'decimal:2',
        ];
    }

    public function requisicion(): BelongsTo
    {
        return $this->belongsTo(Requisicion::class, 'requisicion_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id')->withTrashed();
    }

    public function getCantidadSolicitadaTextoAttribute(): string
    {
        return $this->sinCerosFinales($this->cantidad_solicitada);
    }

    public function getCantidadRecibidaTextoAttribute(): string
    {
        return $this->cantidad_recibida === null ? '—' : $this->sinCerosFinales($this->cantidad_recibida);
    }
}
