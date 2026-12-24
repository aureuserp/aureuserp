<?php

return [
    'breadcrumb' => 'Document Layout',
    'title'      => 'Document Layout',
    'group'      => 'General',

    'templates' => [
        'light'   => 'Light',
        'boxed'   => 'Boxed',
        'bold'    => 'Bold',
        'striped' => 'Striped',
        'bubble'  => 'Bubble',
        'wave'    => 'Wave',
        'folder'  => 'Folder',
    ],

    'backgrounds' => [
        'blank'     => 'Blank',
        'demo-logo' => 'Demo logo',
        'custom'    => 'Custom',
    ],

    'fonts' => [
        'dejavu' => 'DejaVu Sans (recommended, RTL-ready)',
    ],

    'preview' => [
        'title' => 'Live preview',
    ],

    'document' => [
        'tax-id'                => 'Tax ID',
        'billed-to'             => 'Billed To',
        'invoice'               => 'Invoice',
        'invoice-number'        => 'Invoice number',
        'invoice-date'          => 'Invoice date',
        'due-date'              => 'Due date',
        'description'           => 'Description',
        'quantity'              => 'Qty',
        'unit-price'            => 'Unit Price',
        'taxes'                 => 'Taxes',
        'amount'                => 'Amount',
        'untaxed-amount'        => 'Untaxed Amount',
        'tax'                   => 'Tax',
        'total'                 => 'Total',
        'payment-terms'         => 'Payment terms',
        'payment-communication' => 'Payment Communication',
        'bank-account'          => 'Bank account',
    ],

    'form' => [
        'sections' => [
            'template' => [
                'title'       => 'Layout',
                'description' => 'Pick a base style shared by every printed document.',
            ],
            'brand' => [
                'title'       => 'Branding',
                'description' => 'Colors, logo and company identity applied across documents.',
            ],
            'typography' => [
                'title'       => 'Paper & typography',
                'description' => 'Default paper size and fonts for printed output.',
            ],
            'content' => [
                'title'       => 'Header & footer',
                'description' => 'Optional tagline and footer shown on every document.',
            ],
            'data' => [
                'title'       => 'Document data',
                'description' => 'Choose which company details appear on documents.',
            ],
        ],

        'fields' => [
            'background'                  => 'Background',
            'background-image'            => 'Background image',
            'background-image-helper'     => 'Shown as a faint watermark behind the document content.',
            'logo'                        => 'Logo',
            'logo-helper'                 => 'Upload a logo for your documents. Leave empty to use the company logo.',
            'primary-color'               => 'Primary color',
            'secondary-color'             => 'Text color',
            'show-logo'                   => 'Show company logo',
            'show-logo-helper'            => 'The logo comes from your Company settings.',
            'show-company-details'        => 'Show address',
            'font'                        => 'Font',
            'paper-format'                => 'Paper size',
            'company-tagline'             => 'Tagline',
            'company-tagline-placeholder' => 'e.g. Global Business Solutions',
            'footer-text'                 => 'Footer',
            'show-tax-id'                 => 'Show Tax ID',
            'show-bank-account'           => 'Show bank account',
            'show-qr-code'                => 'Show payment QR code',
        ],
    ],
];
