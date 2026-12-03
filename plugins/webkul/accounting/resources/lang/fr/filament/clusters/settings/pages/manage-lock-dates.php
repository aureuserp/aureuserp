<?php

return [
    'title' => 'Gérer les dates de verrouillage',

    'form' => [
        'period-lock-date' => [
            'label'       => 'Date de verrouillage des écritures',
            'helper-text' => 'Seuls les utilisateurs autorisés à gérer les dates de verrouillage peuvent comptabiliser, remettre en brouillon, annuler ou extourner les écritures datées de ce jour ou d\'avant.',
        ],

        'fiscalyear-lock-date' => [
            'label'       => 'Date de verrouillage pour tous les utilisateurs',
            'helper-text' => 'Aucun utilisateur, y compris ceux autorisés à gérer les dates de verrouillage, ne peut comptabiliser, remettre en brouillon, annuler ou extourner les écritures datées de ce jour ou d\'avant.',
        ],

        'actions' => [
            'save' => 'Enregistrer',
        ],
    ],

    'notification' => [
        'title' => 'Dates de verrouillage enregistrées',
    ],
];
