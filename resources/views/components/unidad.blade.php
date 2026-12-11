{{-- Unidad de medida en singular o plural según la cantidad: 1 libra, 3 libras, 0 unidades. --}}
@props(['unidad', 'cantidad'])
@php($plurales = ['unidad' => 'unidades', 'libra' => 'libras', 'caja' => 'cajas'])
{{ (float) $cantidad == 1 ? $unidad : ($plurales[$unidad] ?? $unidad) }}