<?php

return [
    'stations' => [
        'form' => [
            'details'        => 'Display and printer details', 'profile' => 'POS profile', 'name' => 'Name', 'code' => 'Code',
            'code_help'      => 'Lowercase letters, numbers, and hyphens only, for example: grill-1',
            'display_mode'   => 'Display mode', 'station' => 'Preparation station', 'expo' => 'Expo display',
            'target_seconds' => 'Target preparation time in seconds', 'fallback_printer_ip' => 'Backup printer address', 'printer_ip' => 'Kitchen printer IP or hostname',
            'sort'           => 'Sort order', 'active' => 'Active', 'routing' => 'Product and category routing',
            'routing_help'   => 'Select one product or category per row. A route belongs to one preparation station, while Expo displays all routes.',
            'add_route'      => 'Add route', 'category' => 'Product category', 'product' => 'Product',
            'order_type'     => 'Order type (optional)', 'priority' => 'Priority',
        ],
        'table' => [
            'name'    => 'Name', 'code' => 'Code', 'profile' => 'POS profile', 'type' => 'Type',
            'station' => 'Preparation', 'expo' => 'Expo', 'routes' => 'Routes',
            'printer' => 'Printer address', 'active' => 'Active',
        ],
        'actions' => ['create' => 'Add display or printer'],
    ],
];
