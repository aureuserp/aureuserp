<?php

return [
    'title' => 'طباعة وإرسال',

    'modal' => [
        'title' => 'معاينة الفاتورة',

        'form' => [
            'partners'    => 'العميل',
            'subject'     => 'الموضوع',
            'description' => 'الوصف',
            'files'       => 'المرفق',
        ],

        'action' => [
            'submit' => [
                'title' => 'إرسال',
            ],
        ],

        'notification' => [
            'invoice-sent' => [
                'title' => 'تم إرسال الفاتورة',
                'body'  => 'تم إرسال الفاتورة بنجاح.',
            ],

            'invoice-not-sent' => [
                'title' => 'لم يتم إرسال الفاتورة',
                'body'  => 'لا يوجد لدى أي من المستلمين المحددين عنوان بريد إلكتروني.',
            ],

            'invoice-failed' => [
                'title' => 'تعذر إرسال الفاتورة',
                'body'  => 'تعذر تسليم الفاتورة إلى: :failures',
                'item'  => ':partner (:reason)',
            ],
        ],
    ],
];
