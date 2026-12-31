<?php

return [
    'title' => 'Imprimir e enviar',

    'modal' => [
        'title' => 'Visualizar fatura',

        'form' => [
            'partners'    => 'Cliente',
            'subject'     => 'Assunto',
            'description' => 'Descrição',
            'files'       => 'Anexo',
        ],

        'action' => [
            'submit' => [
                'title' => 'Enviar',
            ],
        ],

        'notification' => [
            'invoice-sent' => [
                'title' => 'Fatura enviada',
                'body'  => 'A fatura foi enviada com sucesso.',
            ],

            'invoice-not-sent' => [
                'title' => 'Fatura não enviada',
                'body'  => 'Nenhum dos destinatários selecionados possui um endereço de e-mail.',
            ],

            'invoice-failed' => [
                'title' => 'Não foi possível enviar a fatura',
                'body'  => 'Não foi possível entregar a fatura para: :failures',
                'item'  => ':partner (:reason)',
            ],
        ],
    ],
];
