{{-- Cantidad de existencia: separador de miles y sin ceros sobrantes (12,345.5 / 47 / 0.25).
     El archivo no termina en salto de línea para poder usarlo dentro de una frase ("El mínimo es 10."). --}}
@props(['valor'])
@php
    $texto = rtrim(rtrim(number_format((float) $valor, 2), '0'), '.');
@endphp
{{ $texto === '' || $texto === '-0' ? '0' : $texto }}