<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $children = [
        ['name' => 'Ana Rivera', 'grade' => '3° A', 'pending' => 2, 'active' => true],
        ['name' => 'Leo Rivera', 'grade' => '1° B', 'pending' => 1, 'active' => false],
    ];

    $notices = [
        [
            'type' => 'Firma requerida',
            'tone' => 'warning',
            'title' => 'Salida al museo de ciencias',
            'body' => 'Autoriza la salida escolar de Ana. La firma digital quedará registrada con fecha, hora y tutor responsable.',
            'meta' => 'Vence el viernes 22 de mayo',
            'action' => 'Firmar de recibido',
            'requires_signature' => true,
        ],
        [
            'type' => 'Informativo',
            'tone' => 'info',
            'title' => 'Menú semanal de cafetería',
            'body' => 'Recado enviado a todos los padres de primaria. No requiere firma, solo confirmación de lectura.',
            'meta' => 'Publicado hoy, 09:15',
            'action' => 'Marcar como leído',
            'requires_signature' => false,
        ],
        [
            'type' => 'Suscripción',
            'tone' => 'success',
            'title' => 'Taller de robótica',
            'body' => 'Recibe avisos de pagos, horarios y materiales para este taller extracurricular.',
            'meta' => 'Canal opcional',
            'action' => 'Silenciar canal',
            'requires_signature' => false,
        ],
    ];

    $schoolInsights = [
        ['label' => 'Firmas pendientes', 'value' => '16', 'tone' => 'warning'],
        ['label' => 'Recibidos hoy', 'value' => '94%', 'tone' => 'success'],
        ['label' => 'Canales silenciados', 'value' => '12', 'tone' => 'danger'],
        ['label' => 'Recados programados', 'value' => '4', 'tone' => 'info'],
    ];

    $segments = [
        ['name' => 'Todos los alumnos', 'count' => 842],
        ['name' => 'Primaria 3° A', 'count' => 29],
        ['name' => 'Tutores sin acuse', 'count' => 16],
    ];

    return view('home', compact('children', 'notices', 'schoolInsights', 'segments'));
});
