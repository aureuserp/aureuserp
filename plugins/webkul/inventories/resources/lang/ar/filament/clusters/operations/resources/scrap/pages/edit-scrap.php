<?php

return [
    'notification' => [
        'title' => 'تم تحديث الخردة',
        'body'  => 'تم تحديث الخردة بنجاح.',
    ],

    'header-actions' => [
        'validate' => [
            'label' => 'تحقق',

            'notification' => [
                'warning' => [
                    'title' => 'مخزون غير كافٍ',
                    'body'  => 'الخردة لا تملك مخزوناً كافياً للتحقق.',
                ],

                'success' => [
                    'title' => 'تم تعليم الخردة كمنجزة',
                    'body'  => 'تم تعليم الخردة كمنجزة بنجاح.',
                ],

                'released' => [
                    'title' => 'تم تحرير الحجز',
                    'body'  => 'تم تحرير :quantity :uom المحجوزة لـ :operations لأنها أُتلفت.',
                ],
            ],
        ],

        'delete' => [
            'notification' => [
                'success' => [
                    'title' => 'تم حذف الخردة',
                    'body'  => 'تم حذف الخردة بنجاح.',
                ],

                'error' => [
                    'title' => 'تعذر حذف الخردة',
                    'body'  => 'لا يمكن حذف الخردة لأنها قيد الاستخدام حالياً.',
                ],
            ],
        ],
    ],
];
