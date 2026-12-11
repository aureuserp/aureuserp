<?php

return [
    'label'         => 'Produce All',
    'partial-label' => 'Produce',

    'modal' => [
        'consumption-warning' => [
            'heading'             => 'Consumption Warning',
            'description'         => 'Some products consumed different quantity than expected. Do you want to validate the manufacturing order with the current quantities?',
            'blocked-description' => 'Some products consumed different quantity than expected. This bill of materials blocks closing the manufacturing order with different quantities. Set the expected quantities or cancel.',

            'form' => [
                'product'    => 'Product',
                'to-consume' => 'To Consume',
                'consumed'   => 'Consumed',
                'uom'        => 'Unit of Measure',
            ],

            'actions' => [
                'confirm' => [
                    'label' => 'Confirm',
                ],

                'set-quantities' => [
                    'label' => 'Set Quantities and Confirm',
                ],
            ],
        ],

        'produced-warning' => [
            'heading'     => 'Produced is different than expected',
            'description' => 'The quantity produced is different than expected. Do you want to confirm the manufacturing order with the current quantity?',
        ],
    ],

    'notification' => [
        'blocked' => [
            'title' => 'Consumption blocked',
            'body'  => 'The manufacturing order cannot be closed because consumed quantities differ from the bill of materials.',
        ],

        'success' => [
            'title' => 'Manufacturing order completed',
            'body'  => 'The manufacturing order has been completed successfully.',
        ],
    ],
];
