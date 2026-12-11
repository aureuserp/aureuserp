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

            'no-recipient-email' => [
                'title' => 'Fatura não enviada',
                'body'  => 'Nenhum dos destinatários selecionados tem endereço de e-mail. Adicione um endereço de e-mail ou selecione outro destinatário.',
            ],
        ],
    ],
];
