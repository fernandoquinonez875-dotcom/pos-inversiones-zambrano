<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

// Clase base de los modelos de negocio: borrado suave y auditoría automática.
abstract class ModelBase extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        // Al crear: guarda quién lo creó y deja vacíos los demás campos de auditoría.
        static::creating(function ($modelo) {
            $modelo->created_by = Auth::id();
            $modelo->updated_by = null;
            $modelo->deleted_by = null;
        });

        // Al actualizar: guarda quién hizo el cambio (sin llamar a save()).
        static::updating(function ($modelo) {
            $modelo->updated_by = Auth::id();
        });

        // Al borrar: no se permite el borrado físico, solo el suave.
        static::deleting(function ($modelo) {
            if ($modelo->isForceDeleting()) {
                return false;
            }

            $modelo->deleted_by = Auth::id();
            $modelo->saveQuietly();
        });

        // Al restaurar: se limpia quién lo había borrado.
        static::restoring(function ($modelo) {
            $modelo->deleted_by = null;
        });
    }
}
