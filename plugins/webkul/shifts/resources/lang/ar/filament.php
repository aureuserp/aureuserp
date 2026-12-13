<?php

return [
    'resources' => [
        'shift' => [
            'navigation_label'   => 'الورديات',
            'model_label'        => 'وردية',
            'plural_model_label' => 'الورديات',
            'status'             => ['open' => 'مفتوحة', 'closed' => 'مغلقة'],
            'table'              => [
                'columns' => ['shift_number' => 'رقم الوردية', 'company' => 'الفرع', 'user' => 'المستخدم', 'vault' => 'الخزنة', 'opening_float' => 'رصيد البداية', 'status' => 'الحالة', 'opened_at' => 'وقت الفتح', 'closed_at' => 'وقت الإغلاق'],
                'filters' => ['status' => ['label' => 'الحالة']],
            ],
        ],
        'vault' => [
            'navigation_label'   => 'الخزن',
            'model_label'        => 'خزنة',
            'plural_model_label' => 'الخزن',
            'types'              => ['cash_drawer' => 'درج نقدي', 'safe' => 'خزنة'],
            'form'               => [
                'sections' => ['details' => 'بيانات الخزنة'],
                'fields'   => ['company' => 'الفرع', 'name' => 'الاسم', 'code' => 'الكود', 'type' => 'النوع', 'is_active' => 'مفعلة', 'description' => 'الوصف'],
            ],
            'table' => ['columns' => ['company' => 'الفرع', 'name' => 'الاسم', 'code' => 'الكود', 'type' => 'النوع', 'shifts_count' => 'عدد الورديات', 'is_active' => 'الحالة']],
        ],
    ],
];
