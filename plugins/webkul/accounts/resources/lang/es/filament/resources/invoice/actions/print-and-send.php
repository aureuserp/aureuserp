<?php

return [
    'title' => 'Imprimir y enviar',

    'modal' => [
        'title' => 'Vista previa de la factura',

        'form' => [
            'partners'    => 'Cliente',
            'subject'     => 'Asunto',
            'description' => 'Descripción',
            'files'       => 'Adjunto',
        ],

        'action' => [
            'submit' => [
                'title' => 'Enviar',
            ],
        ],

        'notification' => [
            'invoice-sent' => [
                'title' => 'Factura enviada',
                'body'  => 'La factura se ha enviado correctamente.',
            ],

            'invoice-not-sent' => [
                'title' => 'Factura no enviada',
                'body'  => 'Ninguno de los destinatarios seleccionados tiene una dirección de correo electrónico.',
            ],

            'invoice-failed' => [
                'title' => 'No se pudo enviar la factura',
                'body'  => 'No se pudo entregar la factura a: :failures',
                'item'  => ':partner (:reason)',
            ],
        ],
    ],
];
