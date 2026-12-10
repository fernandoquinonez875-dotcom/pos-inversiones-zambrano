<?php

namespace App\Models\Concerns;

trait FormatoCantidad
{
    // Muestra 10.00 como 10 y 2.50 como 2.5
    protected function sinCerosFinales($valor): string
    {
        $texto = rtrim(rtrim((string) $valor, '0'), '.');

        return $texto === '' ? '0' : $texto;
    }
}
