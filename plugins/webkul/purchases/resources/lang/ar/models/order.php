<?php

return [
    'matching' => [
        'approval-record'      => 'اعتماد فروق الشراء',
        'approval-summary'     => ':reviewer في :date — :reason',
        'unmatched-summary'    => '«:product» يحتاج تصحيح مرجع الشراء أو وحدة القياس أو العملة قبل الاعتماد.',
        'approve'              => 'اعتماد فروق الفاتورة',
        'review'               => 'الفروق المطلوب اعتمادها',
        'reason'               => 'سبب الاعتماد',
        'review-changed'       => 'تغيّرت الفروق. افتح المراجعة مرة أخرى وأعد اعتمادها.',
        'payment-held'         => 'فاتورة المورد :bill تحتاج اعتماد فروق الشراء قبل تسجيل السداد.',
        'quantity-summary'     => '«:product» مفوتر :billed، مستلم :received',
        'price-summary'        => '«:product» مفوتر :billed، متوقع :expected :currency',
        'price-differences'    => 'فروق السعر قبل الضريبة',
        'no-price-differences' => 'لا توجد فروق أسعار في البنود المطابقة',
        'product'              => 'الصنف',
        'expected'             => 'المبلغ المتوقع',
        'billed'               => 'المبلغ المفوتر',
        'difference'           => 'الفرق',
        'document-type'        => 'نوع المستند',
        'remaining-to-receive' => 'المتبقي للاستلام',
        'billed-over-received' => 'الكمية المفوترة فوق المستلم',
    ],

    'title'          => 'الطلب',

    'titles'         => [
        'quotation'      => 'طلب عرض سعر',
        'purchase-order' => 'أمر الشراء',
    ],

    'log-attributes' => [
        'state'             => 'الحالة',
        'untaxed-amount'    => 'المبلغ بدون ضريبة',
        'partner-reference' => 'مرجع المورد',
        'origin'            => 'المستند المصدر',
        'partner'           => 'المورد',
        'buyer'             => 'المشتري',
        'payment-term'      => 'شروط الدفع',
        'fiscal-position'   => 'المركز المالي',
    ],
];
