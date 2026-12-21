<?php

return [
    'label'         => 'Tout produire',
    'partial-label' => 'Produire',

    'modal' => [
        'consumption-warning' => [
            'heading'             => 'Avertissement de consommation',
            'description'         => 'Certains produits ont consommé une quantité différente de celle prévue. Voulez-vous valider l\'ordre de fabrication avec les quantités actuelles ?',
            'blocked-description' => 'Certains produits ont consommé une quantité différente de celle prévue. Cette nomenclature interdit de clôturer l\'ordre de fabrication avec des quantités différentes. Définissez les quantités prévues ou annulez.',

            'form' => [
                'product'    => 'Produit',
                'to-consume' => 'À consommer',
                'consumed'   => 'Consommé',
                'uom'        => 'Unité de mesure',
            ],

            'actions' => [
                'confirm' => [
                    'label' => 'Confirmer',
                ],

                'set-quantities' => [
                    'label' => 'Définir les quantités et confirmer',
                ],
            ],
        ],

        'produced-warning' => [
            'heading'     => 'La quantité produite est différente de celle prévue',
            'description' => 'La quantité produite est différente de celle prévue. Voulez-vous confirmer l\'ordre de fabrication avec la quantité actuelle ?',
        ],
    ],

    'notification' => [
        'blocked' => [
            'title' => 'Consommation bloquée',
            'body'  => 'L\'ordre de fabrication ne peut pas être clôturé car les quantités consommées diffèrent de la nomenclature.',
        ],

        'success' => [
            'title' => 'Ordre de fabrication terminé',
            'body'  => 'L\'ordre de fabrication a été terminé avec succès.',
        ],
    ],
];
