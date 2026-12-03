<?php

return [
    'title' => 'Gestionar fechas de bloqueo',

    'form' => [
        'period-lock-date' => [
            'label'       => 'Fecha de bloqueo de asientos',
            'helper-text' => 'Solo los usuarios autorizados a gestionar las fechas de bloqueo pueden contabilizar, pasar a borrador, cancelar o revertir asientos con fecha igual o anterior a esta.',
        ],

        'fiscalyear-lock-date' => [
            'label'       => 'Fecha de bloqueo para todos los usuarios',
            'helper-text' => 'Ningún usuario, ni siquiera los autorizados a gestionar las fechas de bloqueo, puede contabilizar, pasar a borrador, cancelar o revertir asientos con fecha igual o anterior a esta.',
        ],

        'actions' => [
            'save' => 'Guardar',
        ],
    ],

    'notification' => [
        'title' => 'Fechas de bloqueo guardadas',
    ],
];
