<?php

return [
    'common'    => ['not_assigned' => 'Not assigned'],
    'resources' => [
        'floor' => [
            'navigation_label' => 'Floors', 'model_label' => 'Floor',
            'form'             => ['section' => 'Floor Details'],
            'fields'           => ['company' => 'Company', 'code' => 'Code', 'name' => 'Floor Name', 'sort' => 'Sort Order', 'is_active' => 'Active', 'tables_count' => 'Tables'],
        ],
        'table' => [
            'navigation_label' => 'Tables', 'model_label' => 'Table', 'plural_model_label' => 'Tables',
            'form'             => ['section' => 'Table Details'],
            'fields'           => ['floor' => 'Floor', 'code' => 'Code', 'name' => 'Table Name', 'capacity' => 'Capacity', 'shape' => 'Shape', 'is_active' => 'Active', 'reservations_count' => 'Reservations'],
            'shapes'           => ['square' => 'Square', 'round' => 'Round', 'rectangle' => 'Rectangle'],
            'bulk'             => ['action' => 'Add multiple tables', 'name_prefix' => 'Table name prefix', 'default_prefix' => 'Table', 'start_number' => 'Starting number', 'quantity' => 'Number of tables', 'success' => ':count tables created'],
        ],
        'reservation' => [
            'errors' => [
                'invalid_period'          => 'Choose an end time after the reservation start.',
                'invalid_party_size'      => 'Enter a whole number of guests between 1 and 1000.',
                'unavailable_table'       => 'Choose an active table in an active floor at the selected branch.',
                'insufficient_capacity'   => 'The table cannot seat the requested number of guests.',
                'overlapping_reservation' => 'The table is already booked during part of the selected period.',
                'seating_conflict'        => 'Reservation seating conflict',
            ],
            'navigation_label' => 'Reservations', 'model_label' => 'Reservation',
            'form'             => ['section' => 'Reservation Details'],
            'fields'           => ['reference' => 'Reservation reference', 'company' => 'Company', 'guest_name' => 'Guest Name', 'guest_phone' => 'Phone', 'party_size' => 'Party Size', 'table' => 'Table', 'starts_at' => 'Start Time', 'ends_at' => 'End Time', 'status' => 'Status', 'deposit_amount' => 'Deposit', 'notes' => 'Notes'],
            'status'           => ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'seated' => 'Seated', 'cancelled' => 'Cancelled', 'completed' => 'Completed', 'no_show' => 'No show'],
        ],
        'session' => [
            'navigation_label' => 'Table sessions', 'model_label' => 'Table session',
            'fields'           => ['table' => 'Table', 'floor' => 'Floor', 'status' => 'Status', 'guests' => 'Guests', 'waiter' => 'Waiter', 'order' => 'Order ID', 'version' => 'Edge version', 'source_updated_at' => 'Updated at Edge', 'last_synced_at' => 'Last synchronized'],
            'status'           => ['seated' => 'Seated', 'ordering' => 'Ordering', 'served' => 'Served', 'departed' => 'Departed', 'cleaning' => 'Cleaning', 'closed' => 'Closed', 'merged' => 'Merged'],
            'validation'       => ['company_scope' => 'A table session cannot be synchronized outside the Edge device company.'],
        ],
        'waitlist' => [
            'navigation_label' => 'Waitlist', 'model_label' => 'Waitlist entry', 'minutes' => 'min',
            'form'             => ['section' => 'Guest waitlist details'],
            'fields'           => ['company' => 'Company', 'table' => 'Assigned table', 'guest_name' => 'Guest name', 'guest_phone' => 'Phone', 'party_size' => 'Party size', 'estimated_wait' => 'Estimated wait', 'requested_at' => 'Requested at', 'status' => 'Status', 'notes' => 'Notes'],
            'status'           => ['waiting' => 'Waiting', 'notified' => 'Notified', 'seated' => 'Seated', 'cancelled' => 'Cancelled', 'no_show' => 'No show'],
            'validation'       => ['table_company' => 'The assigned table must belong to the selected company.'],
        ],
    ],
];
