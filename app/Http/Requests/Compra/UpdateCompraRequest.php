<?php

namespace App\Http\Requests\Compra;

use Illuminate\Validation\Rule;

// Mismas reglas que al crear; solo cambia que se ignora la compra que se está editando.
class UpdateCompraRequest extends StoreCompraRequest
{
    protected function reglaNumeroUnico()
    {
        return Rule::unique('compras', 'numero_documento')
            ->where('proveedor', (string) $this->input('proveedor'))
            ->ignore($this->route('id'));
    }
}
