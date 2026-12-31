<?php

return [
    'breadcrumb' => 'Layout do documento',
    'title'      => 'Layout do documento',
    'group'      => 'Geral',

    'templates' => [
        'light'   => 'Leve',
        'boxed'   => 'Emoldurado',
        'bold'    => 'Forte',
        'striped' => 'Listrado',
        'bubble'  => 'Bolha',
        'wave'    => 'Onda',
        'folder'  => 'Pasta',
    ],

    'backgrounds' => [
        'blank'     => 'Em branco',
        'demo-logo' => 'Logo de demonstração',
        'custom'    => 'Personalizado',
    ],

    'fonts' => [
        'dejavu' => 'DejaVu Sans (recomendado, compatível com RTL)',
    ],

    'preview' => [
        'title' => 'Pré-visualização ao vivo',
    ],

    'document' => [
        'tax-id'                => 'CNPJ/CPF',
        'billed-to'             => 'Faturado para',
        'invoice'               => 'Fatura',
        'invoice-number'        => 'Número da fatura',
        'invoice-date'          => 'Data da fatura',
        'due-date'              => 'Data de vencimento',
        'description'           => 'Descrição',
        'quantity'              => 'Qtd.',
        'unit-price'            => 'Preço unitário',
        'taxes'                 => 'Impostos',
        'amount'                => 'Valor',
        'untaxed-amount'        => 'Valor sem impostos',
        'tax'                   => 'Imposto',
        'total'                 => 'Total',
        'payment-terms'         => 'Condições de pagamento',
        'payment-communication' => 'Comunicação de pagamento',
        'bank-account'          => 'Conta bancária',
    ],

    'form' => [
        'sections' => [
            'template' => [
                'title'       => 'Layout',
                'description' => 'Escolha um estilo base compartilhado por todos os documentos impressos.',
            ],
            'brand' => [
                'title'       => 'Marca',
                'description' => 'Cores, logo e identidade da empresa aplicados aos documentos.',
            ],
            'typography' => [
                'title'       => 'Papel e tipografia',
                'description' => 'Tamanho de papel e fontes padrão para a impressão.',
            ],
            'content' => [
                'title'       => 'Cabeçalho e rodapé',
                'description' => 'Slogan e rodapé opcionais exibidos em cada documento.',
            ],
            'data' => [
                'title'       => 'Dados do documento',
                'description' => 'Escolha quais dados da empresa aparecem nos documentos.',
            ],
        ],

        'fields' => [
            'background'                  => 'Fundo',
            'background-image'            => 'Imagem de fundo',
            'background-image-helper'     => 'Exibida como marca d\'água suave atrás do conteúdo.',
            'logo'                        => 'Logo',
            'logo-helper'                 => 'Envie um logo para seus documentos. Deixe vazio para usar o logo da empresa.',
            'primary-color'               => 'Cor primária',
            'secondary-color'             => 'Cor do texto',
            'show-logo'                   => 'Mostrar logo da empresa',
            'show-logo-helper'            => 'O logo vem das configurações da empresa.',
            'show-company-details'        => 'Mostrar endereço',
            'font'                        => 'Fonte',
            'paper-format'                => 'Tamanho do papel',
            'company-tagline'             => 'Slogan',
            'company-tagline-placeholder' => 'ex. Soluções Empresariais Globais',
            'footer-text'                 => 'Rodapé',
            'show-tax-id'                 => 'Mostrar CNPJ/CPF',
            'show-bank-account'           => 'Mostrar conta bancária',
            'show-qr-code'                => 'Mostrar QR code de pagamento',
        ],
    ],
];
