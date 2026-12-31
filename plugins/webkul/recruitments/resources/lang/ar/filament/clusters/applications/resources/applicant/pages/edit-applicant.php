<?php

return [
    'create-employee' => 'إنشاء موظف',
    'goto-employee'   => 'الذهاب إلى الموظف',

    'notification' => [
        'title' => 'تم تحديث المتقدم',
        'body'  => 'تم تحديث المتقدم بنجاح.',
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'title' => 'تم حذف المتقدم',
                'body'  => 'تم حذف المتقدم بنجاح.',
            ],
        ],
        'force-delete' => [
            'notification' => [
                'title' => 'تم حذف المتقدم',
                'body'  => 'تم حذف المتقدم نهائياً بنجاح.',
            ],
        ],

        'restore' => [
            'notification' => [
                'title' => 'تم استعادة المتقدم',
                'body'  => 'تم استعادة المتقدم بنجاح.',
            ],
        ],

        'refuse' => [
            'title'        => 'سبب الرفض',
            'form'         => [
                'fields' => [
                    'notify'   => 'إشعار',
                    'no-email' => 'لا يوجد بريد إلكتروني لهذا المرشح.',
                    'email-to' => 'إرسال البريد إلى',
                ],
            ],
            'notification' => [
                'title' => 'تم رفض المتقدم',
                'body'  => 'تم رفض المتقدم بنجاح.',
            ],
            'email-failed' => [
                'title' => 'تم رفض المتقدم ولم يتم إرسال البريد الإلكتروني',
                'body'  => 'تم رفض المتقدم، ولكن تعذر إرسال البريد الإلكتروني: :reason',
            ],
        ],

        'reopen' => [
            'title'        => 'إعادة فتح المتقدم',
            'notification' => [
                'title' => 'تم إعادة فتح المتقدم',
                'body'  => 'تم إعادة فتح المتقدم بنجاح.',
            ],
        ],

        'state' => [
            'notification' => [
                'title' => 'تم تحديث حالة المتقدم',
                'body'  => 'تم تحديث حالة المتقدم بنجاح.',
            ],
        ],
    ],

    'mail' => [
        'application-refused' => [
            'subject' => 'طلب التوظيف الخاص بك: :application',
        ],

        'application-confirm' => [
            'subject' => 'طلب التوظيف الخاص بك: :job_position',
        ],
        'interviewer-assigned' => [
            'subject' => 'تم تعيينك للمتقدم :applicant.',
        ],
    ],
];
