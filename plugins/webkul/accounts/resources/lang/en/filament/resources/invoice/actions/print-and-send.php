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

            'invoice-not-sent' => [
                'title' => 'Invoice Not Sent',
                'body'  => 'None of the selected recipients has an email address.',
            ],

            'invoice-failed' => [
                'title' => 'Unable to Send Invoice',
                'body'  => 'Could not deliver the invoice to: :failures',
                'item'  => ':partner (:reason)',
            ],
        ],
    ],
];
