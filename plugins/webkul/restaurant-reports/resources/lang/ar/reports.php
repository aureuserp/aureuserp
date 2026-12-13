<?php

return [
    'channel_margin' => [
        'title'      => 'صافي الإيراد بعد العمولة والتوصيل',
        'period'     => 'آخر 14 يومًا. تُخصم التكاليف في تاريخ فاتورة البيع.',
        'date'       => 'التاريخ',
        'channel'    => 'القناة',
        'currency'   => 'العملة',
        'revenue'    => 'الصافي قبل الضريبة',
        'commission' => 'العمولة المسجّلة',
        'delivery'   => 'تكلفة التوصيل المسجّلة',
        'missing'    => 'فواتير ينقصها تسجيل التكلفة',
        'net'        => 'الصافي بعد التكاليف',
    ],

    'waitlist' => [
        'average_wait'    => 'متوسط وقت الانتظار',
        'no_measurements' => 'لا توجد مدد مسجلة',
        'minutes'         => ':minutes دقيقة',
        'volume'          => ':entries مجموعة في الفترة، لم تحضر منها :no_show',
    ],
    'validation' => [
        'period'  => 'لا يمكن أن تتجاوز فترة التقرير 366 يومًا.',
        'company' => 'ليس لديك صلاحية لعرض تقارير هذا الفرع.',
    ],
    'dashboard'   => ['navigation' => 'لوحة تقارير المطعم', 'title' => 'لوحة إدارة وتقارير المطعم', 'daily_net_sales' => 'صافي المبيعات اليومية قبل الضريبة'],
    'shift_audit' => ['edge_expected_cash' => 'النقد المتوقع على جهاز الفرع', 'sync_difference' => 'فرق بين حساب الفرع والسحابة', 'acknowledge' => 'إقرار الفرق', 'review_reason' => 'ملاحظة المراجعة', 'review_saved' => 'تم إقرار الفرق', 'navigation' => 'تدقيق الورديات', 'title' => 'مطابقة الخزينة وتدقيق الورديات'],
    'food_waste'  => ['navigation' => 'تقرير الهدر', 'title' => 'سجل هدر وتلف الطعام والمخزون'],
    'stats'       => [
        'gross_sales'    => 'إجمالي المبيعات', 'orders' => ':count طلب مكتمل',
        'net_revenue'    => 'صافي الإيرادات', 'tax' => 'الضريبة المحصّلة',
        'average_ticket' => 'متوسط الفاتورة', 'refunds' => 'المرتجعات',
        'refund_count'   => ':count عملية مرتجعة', 'cash_variance' => 'فروقات الخزينة',
        'shifts'         => ':count وردية تمت مطابقتها', 'food_cogs' => 'تكلفة الطعام',
        'food_waste'     => 'هدر الطعام',
    ],
];
