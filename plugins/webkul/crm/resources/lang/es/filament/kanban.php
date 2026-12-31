<?php

return [
    'add-column' => [
        'stage'         => 'Añadir etapa',
        'activity-type' => 'Añadir tipo de actividad',
        'add'           => 'Añadir',
        'created'       => '":name" añadido',
        'exists'        => '":name" ya existe',
    ],

    'column-actions' => [
        'add'                => 'Añadir a :name',
        'settings'           => 'Ajustes: :name',
        'edit'               => 'Editar',
        'delete'             => 'Eliminar',
        'name'               => 'Nombre',
        'edit-heading'       => 'Editar ":name"',
        'delete-heading'     => '¿Eliminar ":name"?',
        'delete-description' => 'Esta acción no se puede deshacer.',
        'saved'              => '":name" guardado',
        'deleted'            => '":name" eliminado',

        'in-use' => [
            'title' => 'No se puede eliminar ":name"',
            'body'  => 'Todavía tiene :count registro. Muévelo primero a otra columna.|Todavía tiene :count registros. Muévelos primero a otra columna.',
        ],
    ],

    'empty' => [
        'heading'           => 'Aún no hay nada aquí',
        'description'       => 'Arrastra una tarjeta aquí o crea una nueva.',
        'board-heading'     => 'No hay registros para mostrar',
        'board-description' => 'Nada coincide con esta vista o con los filtros actuales.',
    ],

    'choose-group' => [
        'heading'     => 'Elige un Agrupar por',
        'description' => 'La vista Kanban muestra una columna por grupo. Elige un campo en Agrupar por para ver el tablero.',
    ],

    'progress' => [
        'label' => 'Actividades de esta etapa',
        'total' => 'Ingreso esperado',
    ],

    'load-more' => 'Cargar más (:count restantes)',
];
