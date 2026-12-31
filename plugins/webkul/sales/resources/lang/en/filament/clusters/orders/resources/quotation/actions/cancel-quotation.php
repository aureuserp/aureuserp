<?php

return [
    'title' => 'Cancel',
    'modal' => [
        'heading'     => 'Cancel Quotation',
        'description' => 'Are you sure you want to cancel this Quotation?',
    ],

    'footer-actions' => [
        'send-and-cancel' => [
            'title' => 'Send & Cancel',

            'notification' => [
                'missing-email'       => 'No email address is set for :partner. Add an email address, remove this recipient, or cancel without sending an email.',
                'missing-recipient'   => 'Select at least one recipient to send the cancellation email.',
                'missing-subject'     => 'Enter a subject to send the cancellation email.',
                'missing-description' => 'Enter a message to send the cancellation email.',

                'cancelled' => [
                    'title' => 'Quotation cancelled',
                    'body'  => 'Quotation has been cancelled and email has been sent successfully.',
                ],
            ],
        ],

        'cancel' => [
            'title' => 'Cancel',

            'notification' => [
                'cancelled' => [
                    'title' => 'Quotation cancelled',
                    'body'  => 'Quotation has been cancelled successfully.',
                ],
            ],
        ],

        'close' => [
            'title' => 'Close',
        ],
    ],

    'form' => [
        'fields' => [
            'partner'             => 'Partner',
            'subject'             => 'Subject',
            'subject-placeholder' => 'Subject',
            'subject-default'     => 'Quotation :name has been cancelled for Sales Order #:id',
            'description'         => 'Description',
            'description-default' => 'Dear <b>:partner_name</b>, <br/><br/>We would like to inform you that your Sales Order <b>:name</b> has been cancelled. As a result, no further charges will apply to this order. If a refund is required, it will be processed at the earliest convenience.<br/><br/>Should you have any questions or require further assistance, please feel free to reach out to us.',
        ],
    ],
];
