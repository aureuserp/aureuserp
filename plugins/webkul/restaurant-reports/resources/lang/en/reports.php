<?php

return [
    'channel_margin' => [
        'title'      => 'Net revenue after commission and delivery',
        'period'     => 'Last 14 days. Costs are recorded against the sales invoice date.',
        'date'       => 'Date',
        'channel'    => 'Channel',
        'currency'   => 'Currency',
        'revenue'    => 'Net before tax',
        'commission' => 'Recorded commission',
        'delivery'   => 'Recorded delivery cost',
        'missing'    => 'Invoices missing costs',
        'net'        => 'Net after costs',
    ],

    'waitlist' => [
        'average_wait'    => 'Average wait time',
        'no_measurements' => 'No wait times recorded',
        'minutes'         => ':minutes min',
        'volume'          => ':entries parties in period, :no_show no-show',
    ],
    'validation' => [
        'period'  => 'The report period cannot exceed 366 days.',
        'company' => 'You do not have access to reports for this branch.',
    ],
    'dashboard'   => ['navigation' => 'Restaurant Dashboard', 'title' => 'Restaurant Management Dashboard', 'daily_net_sales' => 'Daily net sales before tax'],
    'shift_audit' => ['edge_expected_cash' => 'Edge expected cash', 'sync_difference' => 'Edge and cloud balances differ', 'acknowledge' => 'Acknowledge variance', 'review_reason' => 'Review note', 'review_saved' => 'Variance acknowledged', 'navigation' => 'Shift Audit', 'title' => 'Cash Reconciliation and Shift Audit'],
    'food_waste'  => ['navigation' => 'Food Waste Audit', 'title' => 'Food Waste and Spoilage Log'],
    'stats'       => [
        'gross_sales'    => 'Gross sales', 'orders' => ':count completed orders',
        'net_revenue'    => 'Net revenue', 'tax' => 'Tax collected',
        'average_ticket' => 'Average ticket', 'refunds' => 'Refunds',
        'refund_count'   => ':count refunds', 'cash_variance' => 'Cash variance',
        'shifts'         => ':count reconciled shifts', 'food_cogs' => 'Food cost',
        'food_waste'     => 'Food waste',
    ],
];
