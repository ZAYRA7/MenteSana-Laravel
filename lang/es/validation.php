<?php

// Mensajes de validación en español (solo las reglas que usa MenteSana).
// Las que no estén aquí se muestran con el mensaje en inglés de Laravel.

return [
    'after_or_equal' => 'La :attribute debe ser hoy o una fecha posterior.',
    'between'        => [
        'numeric' => 'El campo :attribute debe estar entre :min y :max.',
        'string'  => 'El campo :attribute debe tener entre :min y :max caracteres.',
    ],
    'date'           => 'El campo :attribute no es una fecha válida.',
    'date_format'    => 'El campo :attribute debe tener el formato :format.',
    'exists'         => 'El :attribute seleccionado no existe.',
    'in'             => 'El :attribute seleccionado no es válido.',
    'integer'        => 'El campo :attribute debe ser un número entero.',
    'max'            => [
        'numeric' => 'El campo :attribute no debe ser mayor que :max.',
        'string'  => 'El campo :attribute no debe tener más de :max caracteres.',
    ],
    'min'            => [
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string'  => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'required'       => 'El campo :attribute es obligatorio.',
    'string'         => 'El campo :attribute debe ser texto.',
    'unique'         => 'Ese :attribute ya está registrado.',
    'url'            => 'El :attribute debe ser un enlace válido (que empiece con https://).',

    'attributes' => [
        'matricula'        => 'matrícula',
        'nombre'           => 'nombre completo',
        'edad'             => 'edad',
        'carrera'          => 'carrera',
        'cuatrimestre'     => 'cuatrimestre',
        'estado_civil'     => 'estado civil',
        'ultimo_animo'     => 'ánimo',
        'clave_trabajador' => 'clave de trabajador',
        'psicologo_id'     => 'psicólogo',
        'alumno_id'        => 'alumno',
        'fecha'            => 'fecha',
        'hora'             => 'hora',
        'estado'           => 'estado',
        'motivo'           => 'motivo',
        'titulo'           => 'título',
        'lugar'            => 'lugar',
        'tipo'             => 'tipo',
        'descripcion'      => 'descripción',
        'enlace'           => 'enlace',
    ],
];
