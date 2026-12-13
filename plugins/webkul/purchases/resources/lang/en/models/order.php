<?php

return [
    'matching' => [
        'approval-record'      => 'Purchase variance approval',
        'approval-summary'     => ':reviewer on :date — :reason',
        'unmatched-summary'    => 'Correct the purchase reference, unit or currency for “:product” before approval.',
        'approve'              => 'Approve bill differences',
        'review'               => 'Differences to approve',
        'reason'               => 'Approval reason',
        'review-changed'       => 'The differences changed. Reopen the review and approve the current values.',
        'payment-held'         => 'Approve the purchase differences on vendor bill :bill before registering payment.',
        'quantity-summary'     => '“:product” billed quantity :billed, received :received',
        'price-summary'        => '“:product” billed :billed, expected :expected :currency',
        'price-differences'    => 'Price differences before tax',
        'no-price-differences' => 'No price differences on matched lines',
        'product'              => 'Product',
        'expected'             => 'Expected amount',
        'billed'               => 'Billed amount',
        'difference'           => 'Difference',
        'document-type'        => 'Document type',
        'remaining-to-receive' => 'Remaining to receive',
        'billed-over-received' => 'Billed above received quantity',
    ],

    'title'          => 'Order',

    'titles'         => [
        'quotation'      => 'Request for Quotation',
        'purchase-order' => 'Purchase Order',
    ],

    'log-attributes' => [
        'state'             => 'Status',
        'untaxed-amount'    => 'Untaxed Amount',
        'partner-reference' => 'Vendor Reference',
        'origin'            => 'Source Document',
        'partner'           => 'Vendor',
        'buyer'             => 'Buyer',
        'payment-term'      => 'Payment Term',
        'fiscal-position'   => 'Fiscal Position',
    ],
];
