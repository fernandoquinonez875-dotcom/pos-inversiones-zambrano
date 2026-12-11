{{-- Cantidad de dinero con el formato del sistema: L. 1,234.50 (negativos: -L. 12.00).
     Con :signo="true" los positivos llevan "+" (para diferencias).
     El archivo no termina en salto de línea para poder usarlo dentro de una frase. --}}
@props(['valor', 'signo' => false])
@php
    $numero = (float) $valor;
    $prefijo = $numero < 0 ? '-' : ($signo && $numero > 0 ? '+' : '');
@endphp
{{ $prefijo.'L. '.number_format(abs($numero), 2) }}