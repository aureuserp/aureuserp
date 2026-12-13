<?php

return [
    'resources' => [
        'shift' => [
            'navigation_label'   => 'Shifts',
            'model_label'        => 'Shift',
            'plural_model_label' => 'Shifts',
            'status'             => ['open' => 'Open', 'closed' => 'Closed'],
            'table'              => [
                'columns' => ['shift_number' => 'Shift Number', 'company' => 'Company', 'user' => 'User', 'vault' => 'Vault', 'opening_float' => 'Opening Float', 'status' => 'Status', 'opened_at' => 'Opened At', 'closed_at' => 'Closed At'],
                'filters' => ['status' => ['label' => 'Status']],
            ],
        ],
        'vault' => [
            'navigation_label'   => 'Vaults',
            'model_label'        => 'Vault',
            'plural_model_label' => 'Vaults',
            'types'              => ['cash_drawer' => 'Cash Drawer', 'safe' => 'Safe'],
            'form'               => [
                'sections' => ['details' => 'Vault Details'],
                'fields'   => ['company' => 'Company', 'name' => 'Name', 'code' => 'Code', 'type' => 'Type', 'is_active' => 'Active', 'description' => 'Description'],
            ],
            'table' => ['columns' => ['company' => 'Company', 'name' => 'Name', 'code' => 'Code', 'type' => 'Type', 'shifts_count' => 'Shifts', 'is_active' => 'Active']],
        ],
    ],
];
