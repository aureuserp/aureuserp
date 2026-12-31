<?php

return [
    'title' => 'Imprimer et envoyer',

    'modal' => [
        'title' => 'Aperçu de la facture',

        'form' => [
            'partners'    => 'Client',
            'subject'     => 'Objet',
            'description' => 'Description',
            'files'       => 'Pièce jointe',
        ],

        'action' => [
            'submit' => [
                'title' => 'Envoyer',
            ],
        ],

        'notification' => [
            'invoice-sent' => [
                'title' => 'Facture envoyée',
                'body'  => 'La facture a été envoyée avec succès.',
            ],

            'invoice-not-sent' => [
                'title' => 'Facture non envoyée',
                'body'  => 'Aucun des destinataires sélectionnés n\'a d\'adresse e-mail.',
            ],

            'invoice-failed' => [
                'title' => 'Impossible d\'envoyer la facture',
                'body'  => 'Impossible de remettre la facture à : :failures',
                'item'  => ':partner (:reason)',
            ],
        ],
    ],
];
