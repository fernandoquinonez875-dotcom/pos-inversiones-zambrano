<?php

namespace App\Models;

use App\Models\Concerns\FormatoCantidad;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends ModelBase
{
    use FormatoCantidad;

    protected $table = 'productos';

    protected $fillable = [
        'codigo',
        'nombre',
        'categoria_id',
        'unidad_medida',
        'precio_costo',
        'precio_venta',
        'existencia_actual',
        'existencia_minima',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'precio_costo' => 'decimal:2',
            'precio_venta' => 'decimal:2',
            'existencia_actual' => 'decimal:2',
            'existencia_minima' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        parent::booted();

        // Si cambió el precio de venta, se guarda el precio anterior y el nuevo.
        static::updating(function ($producto) {
            if ($producto->isDirty('precio_venta')) {
                HistorialPrecio::create([
                    'producto_id' => $producto->id,
                    'precio_anterior' => $producto->getOriginal('precio_venta'),
                    'precio_nuevo' => $producto->precio_venta,
                    'fecha' => now(),
                ]);
            }
        });
    }

    public function categoria(): BelongsTo
    {
        // withTrashed: el producto sigue mostrando su categoría aunque ya esté borrada.
        return $this->belongsTo(Categoria::class, 'categoria_id')->withTrashed();
    }

    public function historialPrecios(): HasMany
    {
        return $this->hasMany(HistorialPrecio::class, 'producto_id');
    }

    // Líneas de factura donde aparece el producto (sus ventas).
    public function detallesFactura(): HasMany
    {
        return $this->hasMany(DetalleFactura::class, 'producto_id');
    }

    public function getExistenciaTextoAttribute(): string
    {
        return $this->sinCerosFinales($this->existencia_actual);
    }

    public function getExistenciaMinimaTextoAttribute(): string
    {
        return $this->sinCerosFinales($this->existencia_minima);
    }

    public function getExistenciaBajaAttribute(): bool
    {
        return (float) $this->existencia_actual <= (float) $this->existencia_minima;
    }
}
