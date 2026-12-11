<?php

return [
    'title' => 'Print & Send',

    'modal' => [
        'title' => 'Preview Invoice',

        'form' => [
            'partners'    => 'Customer',
            'subject'     => 'Subject',
            'description' => 'Description',
            'files'       => 'Attachment',
        ],

        'action' => [
            'submit' => [
                'title' => 'Send',
            ],
        ],

        'notification' => [
            'invoice-sent' => [
                'title' => 'Invoice Sent',
                'body'  => 'Invoice has been sent successfully.',
            ],

            'no-recipient-email' => [
                'title' => 'Invoice not sent',
                'body'  => 'None of the selected recipients has an email address. Add an email address or select another recipient.',
            ],
        ],
    ],
];
