<?php

return [
    'breadcrumb' => 'تخطيط المستند',
    'title'      => 'تخطيط المستند',
    'group'      => 'عام',

    'templates' => [
        'light'   => 'بسيط',
        'boxed'   => 'مؤطّر',
        'bold'    => 'غامق',
        'striped' => 'مخطّط',
        'bubble'  => 'فقاعي',
        'wave'    => 'موجة',
        'folder'  => 'مجلد',
    ],

    'backgrounds' => [
        'blank'     => 'فارغ',
        'demo-logo' => 'شعار تجريبي',
        'custom'    => 'مخصص',
    ],

    'fonts' => [
        'dejavu' => 'DejaVu Sans (موصى به، يدعم العربية)',
    ],

    'preview' => [
        'title' => 'معاينة مباشرة',
    ],

    'document' => [
        'tax-id'    => 'الرقم الضريبي',
        'billed-to' => 'فاتورة إلى',
    ],

    'form' => [
        'sections' => [
            'template' => [
                'title'       => 'التخطيط',
                'description' => 'اختر نمطاً أساسياً مشتركاً لكل مستند مطبوع.',
            ],
            'brand' => [
                'title'       => 'الهوية',
                'description' => 'الألوان والشعار وهوية الشركة المطبّقة على المستندات.',
            ],
            'typography' => [
                'title'       => 'الورق والخطوط',
                'description' => 'حجم الورق الافتراضي والخطوط للمخرجات المطبوعة.',
            ],
            'content' => [
                'title'       => 'الترويسة والتذييل',
                'description' => 'شعار نصي وتذييل اختياري يظهر على كل مستند.',
            ],
            'data' => [
                'title'       => 'بيانات المستند',
                'description' => 'اختر تفاصيل الشركة التي تظهر على المستندات.',
            ],
        ],

        'fields' => [
            'background'                  => 'الخلفية',
            'background-image'            => 'صورة الخلفية',
            'background-image-helper'     => 'تظهر كعلامة مائية باهتة خلف محتوى المستند.',
            'logo'                        => 'الشعار',
            'logo-helper'                 => 'ارفع شعاراً لمستنداتك. اتركه فارغاً لاستخدام شعار الشركة.',
            'primary-color'               => 'اللون الأساسي',
            'secondary-color'             => 'لون النص',
            'show-logo'                   => 'إظهار شعار الشركة',
            'show-logo-helper'            => 'يأتي الشعار من إعدادات الشركة.',
            'show-company-details'        => 'إظهار العنوان',
            'font'                        => 'الخط',
            'font-size'                   => 'حجم الخط الأساسي',
            'paper-format'                => 'حجم الورق',
            'company-tagline'             => 'الشعار النصي',
            'company-tagline-placeholder' => 'مثال: حلول الأعمال العالمية',
            'footer-text'                 => 'التذييل',
            'show-tax-id'                 => 'إظهار الرقم الضريبي',
            'show-bank-account'           => 'إظهار الحساب البنكي',
            'show-qr-code'                => 'إظهار رمز QR للدفع',
        ],
    ],
];
