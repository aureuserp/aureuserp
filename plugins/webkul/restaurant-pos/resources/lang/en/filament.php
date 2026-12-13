<?php

return [
    'channel_costs' => [
        'action'           => 'Record sales channel costs',
        'commission'       => 'Commission',
        'delivery_cost'    => 'Delivery cost',
        'reason'           => 'Reason for the entry or correction',
        'invoice_required' => 'A posted sales invoice with a currency and a reason for the change are required.',
    ],

    'edge_cost_centers' => [
        'title'   => 'Cost centers by sales channel',
        'channel' => 'Channel code',
        'key'     => 'Analytic distribution ID',
        'help'    => 'Use a channel code such as pos or call_center, or * for the default center.',
        'invalid' => 'Enter a unique channel code and a valid numeric analytic distribution ID.',
    ],

    'tracking_admin' => [
        'title'  => 'Order tracking and customer notifications',
        'order'  => 'Order number',
        'status' => 'Order status',
        'sent'   => 'WhatsApp messages sent',
        'failed' => 'WhatsApp messages failed',
        'expiry' => 'Link expires',
        'revoke' => 'Revoke tracking link',
    ],
    'common' => [
        'active' => 'Active', 'code' => 'Code', 'company' => 'Company', 'created_at' => 'Created at',
        'name'   => 'Name', 'product' => 'Product', 'profile' => 'POS profile', 'quantity' => 'Quantity', 'sort' => 'Sort order',
    ],
    'profiles' => [
        'navigation' => 'POS profiles', 'model' => 'POS profile',
        'form'       => ['details' => 'Profile details'],
        'fields'     => [
            'company'            => 'Branch', 'name' => 'Name', 'code' => 'Code',
            'default_order_type' => 'Default order type', 'enabled_order_types' => 'Enabled order types',
            'active'             => 'Active', 'menus' => 'Menus', 'published_at' => 'Last published at',
        ],
    ],
    'order_types'     => ['dine_in' => 'Dine-in', 'takeaway' => 'Takeaway', 'delivery' => 'Delivery'],
    'order_type_form' => [
        'sections' => ['info' => 'Order type information', 'rules' => 'Requirements and rules', 'customer_notifications' => 'Customer order tracking'],
        'fields'   => ['name' => 'Display name', 'code' => 'Code', 'name_ar' => 'Arabic name', 'name_en' => 'English name', 'sort_order' => 'Sort order', 'color' => 'Color', 'active' => 'Active', 'requires_table' => 'Requires a table', 'requires_customer' => 'Requires customer details', 'requires_delivery_address' => 'Requires a delivery address', 'customer_tracking_enabled' => 'Enable customer tracking page', 'customer_whatsapp_enabled' => 'Send tracking updates through WhatsApp', 'notification_statuses' => 'Statuses that notify the customer'],
    ],
    'tracking'    => ['whatsapp' => 'Order :order update: :status. Track it here: :url', 'statuses' => ['received' => 'Order received', 'confirmed' => 'Confirmed', 'preparing' => 'Preparing', 'prepared' => 'Prepared', 'ready_for_pickup' => 'Ready for pickup', 'dispatched' => 'Out for delivery', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled']],
    'menus'       => [
        'navigation' => 'Menus', 'model' => 'menu',
        'sections'   => ['details' => 'Menu details', 'categories' => 'Categories and items'],
        'fields'     => ['channels' => 'Channels', 'product_category' => 'Product category', 'display_name' => 'Display name', 'price_override' => 'Price override', 'categories' => 'Categories'],
        'channels'   => ['kiosk' => 'Kiosk'],
    ],
    'modifiers' => [
        'navigation' => 'Modifier groups', 'model' => 'modifier group',
        'sections'   => ['rules' => 'Selection rules', 'options' => 'Modifier options'],
        'fields'     => ['minimum' => 'Minimum selections', 'maximum' => 'Maximum selections', 'free_allowance' => 'Free allowance', 'required' => 'Required', 'nested_group' => 'Nested modifier group', 'price_delta' => 'Price adjustment', 'selection_rule' => 'Allowed selections', 'options' => 'Options'],
    ],
    'recipes' => [
        'navigation' => 'Recipes', 'model' => 'recipe',
        'sections'   => ['details' => 'Recipe details', 'ingredients' => 'Ingredients'],
        'fields'     => ['finished_product' => 'Finished product', 'type' => 'Recipe type', 'yield' => 'Yield quantity', 'uom' => 'Unit of measure', 'estimated_cost' => 'Estimated cost', 'instructions' => 'Instructions', 'ingredient' => 'Ingredient', 'waste_percent' => 'Waste %', 'unit_cost' => 'Unit cost', 'optional' => 'Optional', 'ingredients' => 'Ingredients'],
        'types'      => ['standard' => 'Standard', 'sub_recipe' => 'Sub-recipe', 'prep' => 'Preparation'],
    ],
    'waste' => [
        'navigation' => 'Inventory waste', 'model' => 'inventory waste record',
        'origin'     => 'Restaurant inventory waste',
        'actions'    => ['record' => 'Record inventory waste'],
        'fields'     => ['reference' => 'Reference', 'reason' => 'Reason', 'cost' => 'Cost', 'logged_by' => 'Logged by', 'approved_by' => 'Approved by', 'source_location' => 'Source location', 'scrap_location' => 'Scrap location', 'notes' => 'Notes'],
        'reasons'    => ['expired' => 'Expired', 'burned' => 'Burned', 'spilled' => 'Spilled', 'quality_fail' => 'Quality failure', 'prep_waste' => 'Preparation waste'],
        'validation' => ['location_company' => 'The stock and scrap locations must belong to the selected company.', 'insufficient_stock' => 'The selected location does not have enough stock.'],
    ],
    'scheduling' => [
        'title'            => 'Scheduled order preparation hours and capacity',
        'opens_at'         => 'Daily preparation start',
        'closes_at'        => 'Daily preparation end',
        'capacity'         => 'Maximum orders per half hour',
        'timezone'         => 'Branch time zone',
        'working_days'     => 'Preparation opening days',
        'all_days'         => 'Leave the selection empty to apply the hours every day.',
        'overnight'        => 'An end time earlier than the start time closes on the following day.',
        'days'             => [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'],
        'profile'          => 'Branch POS profile',
        'invalid_profile'  => 'Choose an active branch profile that supports this order type.',
        'profile_required' => 'Choose a POS profile to apply preparation hours and capacity.',
        'outside_hours'    => 'Preparation and fulfilment must fall within the same branch operating window.',
        'slot_full'        => 'This time slot is full. Choose another time.',
        'already_updated'  => 'The order status changed. Refresh the list and review the order.',
    ],
    'scheduled_orders' => [
        'navigation'        => 'Scheduled orders', 'model' => 'scheduled order',
        'whatsapp_reminder' => 'Hello :customer, this is a reminder for your scheduled order (:reference) at :scheduled_at.',
        'actions'           => ['schedule' => 'Schedule order', 'cancel' => 'Cancel order'],
        'fields'            => ['reference' => 'Reference', 'customer' => 'Customer', 'phone' => 'Phone', 'order_type' => 'Order type', 'scheduled_at' => 'Scheduled for', 'release_before' => 'Release before (minutes)', 'reminders' => 'Reminder minutes', 'covers' => 'Guests', 'status' => 'Status', 'total' => 'Total', 'notes' => 'Notes'],
        'statuses'          => ['scheduled' => 'Scheduled', 'released' => 'Released to branch', 'accepted' => 'Accepted', 'rejected' => 'Rejected', 'cancelled' => 'Cancelled'],
        'validation'        => ['future' => 'The scheduled time must be in the future.', 'order_type_company' => 'The selected order type does not belong to this branch.'],
    ],
];
