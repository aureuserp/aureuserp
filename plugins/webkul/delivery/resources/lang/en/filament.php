<?php

return [
    'common'     => ['company' => 'Branch', 'active' => 'Active', 'status' => 'Status'],
    'validation' => [
        'task_company_mismatch'   => 'A delivery task cannot be moved to another branch.',
        'driver_company_mismatch' => 'The selected driver does not belong to the task branch.',
        'zone_company_mismatch'   => 'The selected zone does not belong to the task branch.',
        'run_company_mismatch'    => 'The delivery run does not match the selected branch or driver.',
    ],
    'drivers' => [
        'section'            => 'Driver information', 'name' => 'Driver name', 'phone' => 'Phone',
        'external_reference' => 'External reference',
        'statuses'           => ['idle' => 'Idle', 'assigned' => 'Assigned', 'delivering' => 'Delivering', 'offline' => 'Offline'],
    ],
    'zones' => [
        'section'      => 'Delivery zone', 'name' => 'Zone name',
        'delivery_fee' => 'Delivery fee', 'minimum_order' => 'Minimum order',
    ],
    'tasks' => [
        'navigation' => 'Delivery tasks', 'singular' => 'Delivery task', 'order' => 'Order',
        'unassigned' => 'Unassigned', 'cod_amount' => 'Cash on delivery', 'settled_at' => 'Settled at',
        'updated_at' => 'Last update', 'settle_cod' => 'Settle cash', 'settled' => 'Cash collection was settled.',
        'statuses'   => [
            'unassigned' => 'Unassigned', 'assigned' => 'Assigned', 'accepted' => 'Accepted',
            'picked_up'  => 'Picked up', 'out_for_delivery' => 'Out for delivery',
            'delivered'  => 'Delivered', 'failed' => 'Failed', 'cancelled' => 'Cancelled',
        ],
    ],
    'external_orders' => [
        'navigation'         => 'External orders', 'singular' => 'External order', 'channel' => 'Channel',
        'external_id'        => 'External ID', 'edge_order' => 'Branch order', 'errors' => 'Mapping errors',
        'received_at'        => 'Received at', 'acknowledged_at' => 'Acknowledged at',
        'reassign'           => 'Change branch device',
        'device'             => 'Branch device',
        'already_dispatched' => 'The device could not be changed. Review the order and any existing transfer.',
        'invalid_device'     => 'Choose an eligible, active branch server.',
        'branch_incompatible'=> 'The destination cannot receive this order type or one of its items.',
        'zone'               => 'Destination delivery zone',
        'invalid_zone'       => 'Choose an active destination zone and provide a delivery address.',
        'statuses'           => [
            'received'       => 'Received', 'mapped' => 'Mapped', 'rejected' => 'Rejected', 'acknowledged' => 'Acknowledged',
            'pending_review' => 'Awaiting review', 'pending_edge' => 'Awaiting branch dispatch', 'queued_offline' => 'Queued for branch',
            'dispatched'     => 'Dispatched', 'delivered_to_edge' => 'Received by branch', 'accepted' => 'Accepted',
        ],
    ],
    'board' => [
        'cash_remitted'  => 'Cash remitted',
        'cash_collected' => 'Cash collected',
        'navigation'     => 'Delivery monitoring', 'title' => 'Live delivery monitoring',
        'auto_refresh'   => 'The board refreshes automatically every 15 seconds.',
        'run_number'     => 'Run #:number', 'empty' => 'There are no active delivery runs.',
        'metrics'        => ['total' => 'Loaded', 'delivered' => 'Delivered', 'remaining' => 'Remaining', 'failed' => 'Failed'],
    ],
    'report' => [
        'navigation'         => 'Delivery report', 'title' => 'Delivery operations report',
        'unavailable'        => 'Delivery data is not available yet.',
        'driver_performance' => 'Driver performance and cash settlement',
        'empty'              => 'No delivery activity in this period.',
        'metrics'            => [
            'total'         => 'Total tasks', 'delivered' => 'Delivered', 'failed' => 'Failed or cancelled',
            'success_rate'  => 'Success rate', 'average_delivery_minutes' => 'Average delivery minutes',
            'delivery_fees' => 'Delivery fees', 'cod_collected' => 'Cash collected', 'current_custody' => 'Current courier cash outstanding', 'cod_unsettled' => 'Unsettled cash',
        ],
        'columns' => [
            'driver'        => 'Driver', 'tasks' => 'Tasks', 'delivered' => 'Delivered', 'failed' => 'Failed',
            'cod_collected' => 'Cash collected', 'current_custody' => 'Current courier cash outstanding', 'cod_unsettled' => 'Unsettled cash',
        ],
    ],
];
