<?php

return [
    'notification' => [
        'title' => 'Descarte atualizado',
        'body'  => 'O descarte foi atualizado com sucesso.',
    ],

    'header-actions' => [
        'validate' => [
            'label' => 'Validar',

            'notification' => [
                'warning' => [
                    'title' => 'Estoque insuficiente',
                    'body'  => 'O descarte tem estoque insuficiente para validação.',
                ],

                'success' => [
                    'title' => 'Descarte marcado como concluído',
                    'body'  => 'O descarte foi marcado como concluído com sucesso.',
                ],

                'released' => [
                    'title' => 'Reserva liberada',
                    'body'  => ':quantity :uom reservadas para :operations foram liberadas porque foram descartadas.',
                ],
            ],
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => 'Descarte excluído',
                    'body'  => 'O descarte foi excluído com sucesso.',
                ],

                'error' => [
                    'title' => 'Não foi possível excluir os descartes',
                    'body'  => 'Os descartes não podem ser excluídos porque estão em uso.',
                ],
            ],
        ],
    ],
];
