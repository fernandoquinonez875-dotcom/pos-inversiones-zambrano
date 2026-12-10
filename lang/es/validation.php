<?php

return [
    'accepted' => 'Debe aceptar :attribute.',
    'array' => ':Attribute debe ser una lista.',
    'before_or_equal' => ':Attribute debe ser una fecha anterior o igual a :date.',
    'after_or_equal' => ':Attribute debe ser una fecha posterior o igual a :date.',
    'between' => [
        'numeric' => ':Attribute debe estar entre :min y :max.',
        'string' => ':Attribute debe tener entre :min y :max caracteres.',
    ],
    'boolean' => ':Attribute debe ser verdadero o falso.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'date' => ':Attribute no es una fecha válida.',
    'date_format' => ':Attribute no tiene el formato :format.',
    'decimal' => ':Attribute debe tener :decimal decimales.',
    'distinct' => ':Attribute está repetido.',
    'email' => ':Attribute debe ser un correo válido.',
    'exists' => 'El valor elegido en :attribute no es válido.',
    'gt' => [
        'numeric' => ':Attribute debe ser mayor que :value.',
    ],
    'gte' => [
        'numeric' => ':Attribute debe ser mayor o igual a :value.',
    ],
    'in' => 'El valor elegido en :attribute no es válido.',
    'integer' => ':Attribute debe ser un número entero.',
    'lte' => [
        'numeric' => ':Attribute debe ser menor o igual a :value.',
    ],
    'max' => [
        'numeric' => ':Attribute no puede ser mayor a :max.',
        'string' => ':Attribute no puede pasar de :max caracteres.',
        'array' => ':Attribute no puede tener más de :max elementos.',
    ],
    'min' => [
        'numeric' => ':Attribute debe ser al menos :min.',
        'string' => ':Attribute debe tener al menos :min caracteres.',
        'array' => ':Attribute debe tener al menos :min elementos.',
    ],
    'numeric' => ':Attribute debe ser un número.',
    'required' => 'El campo :attribute es obligatorio.',
    'required_if' => 'El campo :attribute es obligatorio.',
    'string' => ':Attribute debe ser texto.',
    'unique' => ':Attribute ya está en uso.',

    'custom' => [],

    'attributes' => [
        'username' => 'usuario',
        'password' => 'contraseña',
        'nombre' => 'nombre',
        'estado' => 'estado',
        'fecha' => 'fecha',
        'observaciones' => 'observaciones',
        'page' => 'página',
    ],
];
