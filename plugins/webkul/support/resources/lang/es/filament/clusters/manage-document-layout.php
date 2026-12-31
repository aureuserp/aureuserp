<?php

return [
    'breadcrumb' => 'Diseño de documento',
    'title'      => 'Diseño de documento',
    'group'      => 'General',

    'templates' => [
        'light'   => 'Ligero',
        'boxed'   => 'Enmarcado',
        'bold'    => 'Intenso',
        'striped' => 'Rayado',
        'bubble'  => 'Burbuja',
        'wave'    => 'Onda',
        'folder'  => 'Carpeta',
    ],

    'backgrounds' => [
        'blank'     => 'En blanco',
        'demo-logo' => 'Logo de demostración',
        'custom'    => 'Personalizado',
    ],

    'fonts' => [
        'dejavu' => 'DejaVu Sans (recomendado, compatible con RTL)',
    ],

    'preview' => [
        'title' => 'Vista previa en vivo',
    ],

    'document' => [
        'tax-id'                => 'NIF',
        'billed-to'             => 'Facturar a',
        'invoice'               => 'Factura',
        'invoice-number'        => 'Número de factura',
        'invoice-date'          => 'Fecha de factura',
        'due-date'              => 'Fecha de vencimiento',
        'description'           => 'Descripción',
        'quantity'              => 'Cant.',
        'unit-price'            => 'Precio unitario',
        'taxes'                 => 'Impuestos',
        'amount'                => 'Importe',
        'untaxed-amount'        => 'Base imponible',
        'tax'                   => 'Impuesto',
        'total'                 => 'Total',
        'payment-terms'         => 'Condiciones de pago',
        'payment-communication' => 'Comunicación de pago',
        'bank-account'          => 'Cuenta bancaria',
    ],

    'form' => [
        'sections' => [
            'template' => [
                'title'       => 'Diseño',
                'description' => 'Elija un estilo base compartido por cada documento impreso.',
            ],
            'brand' => [
                'title'       => 'Marca',
                'description' => 'Colores, logo e identidad de la empresa aplicados a los documentos.',
            ],
            'typography' => [
                'title'       => 'Papel y tipografía',
                'description' => 'Tamaño de papel y fuentes predeterminados para la impresión.',
            ],
            'content' => [
                'title'       => 'Encabezado y pie',
                'description' => 'Lema y pie de página opcionales mostrados en cada documento.',
            ],
            'data' => [
                'title'       => 'Datos del documento',
                'description' => 'Elija qué datos de la empresa aparecen en los documentos.',
            ],
        ],

        'fields' => [
            'background'                  => 'Fondo',
            'background-image'            => 'Imagen de fondo',
            'background-image-helper'     => 'Se muestra como una marca de agua tenue detrás del contenido.',
            'logo'                        => 'Logo',
            'logo-helper'                 => 'Suba un logo para sus documentos. Déjelo vacío para usar el logo de la empresa.',
            'primary-color'               => 'Color primario',
            'secondary-color'             => 'Color del texto',
            'show-logo'                   => 'Mostrar logo de la empresa',
            'show-logo-helper'            => 'El logo proviene de la configuración de la empresa.',
            'show-company-details'        => 'Mostrar dirección',
            'font'                        => 'Fuente',
            'paper-format'                => 'Tamaño de papel',
            'company-tagline'             => 'Lema',
            'company-tagline-placeholder' => 'ej. Soluciones Empresariales Globales',
            'footer-text'                 => 'Pie de página',
            'show-tax-id'                 => 'Mostrar NIF',
            'show-bank-account'           => 'Mostrar cuenta bancaria',
            'show-qr-code'                => 'Mostrar código QR de pago',
        ],
    ],
];
