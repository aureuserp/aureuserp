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

            'no-recipient-email' => [
                'title' => 'Facture non envoyée',
                'body'  => 'Aucun des destinataires sélectionnés n’a d’adresse e-mail. Ajoutez une adresse e-mail ou sélectionnez un autre destinataire.',
            ],
        ],
    ],
];
