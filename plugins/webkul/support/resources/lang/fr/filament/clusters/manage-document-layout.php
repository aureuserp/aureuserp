<?php

return [
    'breadcrumb' => 'Mise en page du document',
    'title'      => 'Mise en page du document',
    'group'      => 'Général',

    'templates' => [
        'light'   => 'Épuré',
        'boxed'   => 'Encadré',
        'bold'    => 'Marqué',
        'striped' => 'Rayé',
        'bubble'  => 'Bulle',
        'wave'    => 'Vague',
        'folder'  => 'Dossier',
    ],

    'backgrounds' => [
        'blank'     => 'Vierge',
        'demo-logo' => 'Logo de démo',
        'custom'    => 'Personnalisé',
    ],

    'fonts' => [
        'dejavu' => 'DejaVu Sans (recommandé, compatible RTL)',
    ],

    'preview' => [
        'title' => 'Aperçu en direct',
    ],

    'document' => [
        'tax-id'                => 'N° de TVA',
        'billed-to'             => 'Facturé à',
        'invoice'               => 'Facture',
        'invoice-number'        => 'Numéro de facture',
        'invoice-date'          => 'Date de facture',
        'due-date'              => 'Date d\'échéance',
        'description'           => 'Description',
        'quantity'              => 'Qté',
        'unit-price'            => 'Prix unitaire',
        'taxes'                 => 'Taxes',
        'amount'                => 'Montant',
        'untaxed-amount'        => 'Montant hors taxes',
        'tax'                   => 'Taxe',
        'total'                 => 'Total',
        'payment-terms'         => 'Conditions de paiement',
        'payment-communication' => 'Communication de paiement',
        'bank-account'          => 'Compte bancaire',
    ],

    'form' => [
        'sections' => [
            'template' => [
                'title'       => 'Mise en page',
                'description' => 'Choisissez un style de base partagé par chaque document imprimé.',
            ],
            'brand' => [
                'title'       => 'Image de marque',
                'description' => 'Couleurs, logo et identité de la société appliqués aux documents.',
            ],
            'typography' => [
                'title'       => 'Papier et typographie',
                'description' => 'Format de papier et polices par défaut pour l\'impression.',
            ],
            'content' => [
                'title'       => 'En-tête et pied de page',
                'description' => 'Slogan et pied de page facultatifs affichés sur chaque document.',
            ],
            'data' => [
                'title'       => 'Données du document',
                'description' => 'Choisissez les informations de la société affichées sur les documents.',
            ],
        ],

        'fields' => [
            'background'                  => 'Arrière-plan',
            'background-image'            => 'Image d\'arrière-plan',
            'background-image-helper'     => 'Affichée en filigrane discret derrière le contenu du document.',
            'logo'                        => 'Logo',
            'logo-helper'                 => 'Téléchargez un logo pour vos documents. Laissez vide pour utiliser le logo de la société.',
            'primary-color'               => 'Couleur principale',
            'secondary-color'             => 'Couleur du texte',
            'show-logo'                   => 'Afficher le logo de la société',
            'show-logo-helper'            => 'Le logo provient des paramètres de la société.',
            'show-company-details'        => 'Afficher l\'adresse',
            'font'                        => 'Police',
            'paper-format'                => 'Format de papier',
            'company-tagline'             => 'Slogan',
            'company-tagline-placeholder' => 'ex. Solutions d\'affaires mondiales',
            'footer-text'                 => 'Pied de page',
            'show-tax-id'                 => 'Afficher le n° de TVA',
            'show-bank-account'           => 'Afficher le compte bancaire',
            'show-qr-code'                => 'Afficher le QR code de paiement',
        ],
    ],
];
