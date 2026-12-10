<?php

return [
    'label'         => 'Produzir tudo',
    'partial-label' => 'Produzir',

    'modal' => [
        'consumption-warning' => [
            'heading'             => 'Aviso de consumo',
            'description'         => 'Alguns produtos consumiram quantidade diferente da esperada. Deseja validar a ordem de produção com as quantidades atuais?',
            'blocked-description' => 'Alguns produtos consumiram uma quantidade diferente da esperada. Esta lista de materiais impede encerrar a ordem de fabricação com quantidades diferentes. Defina as quantidades esperadas ou cancele.',

            'form' => [
                'product'    => 'Produto',
                'to-consume' => 'A consumir',
                'consumed'   => 'Consumido',
                'uom'        => 'Unidade de medida',
            ],

            'actions' => [
                'confirm' => [
                    'label' => 'Confirmar',
                ],

                'set-quantities' => [
                    'label' => 'Definir quantidades e confirmar',
                ],
            ],
        ],

        'produced-warning' => [
            'heading'     => 'Produzido é diferente do esperado',
            'description' => 'A quantidade produzida é diferente da esperada. Deseja confirmar a ordem de produção com a quantidade atual?',
        ],
    ],

    'notification' => [
        'blocked' => [
            'title' => 'Consumo bloqueado',
            'body'  => 'A ordem de fabricação não pode ser encerrada porque as quantidades consumidas diferem da lista de materiais.',
        ],

        'success' => [
            'title' => 'Ordem de produção concluída',
            'body'  => 'A ordem de produção foi concluída com sucesso.',
        ],
    ],
];
