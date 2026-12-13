<?php

return [
    'common'     => ['company' => 'الفرع', 'active' => 'مفعّل', 'status' => 'الحالة'],
    'validation' => [
        'task_company_mismatch'   => 'لا يمكن نقل مهمة التوصيل إلى فرع آخر.',
        'driver_company_mismatch' => 'السائق المحدد لا يتبع فرع المهمة.',
        'zone_company_mismatch'   => 'منطقة التوصيل المحددة لا تتبع فرع المهمة.',
        'run_company_mismatch'    => 'رحلة التوصيل لا تتطابق مع الفرع أو السائق المحدد.',
    ],
    'drivers' => [
        'section'            => 'بيانات السائق', 'name' => 'اسم السائق', 'phone' => 'الهاتف',
        'external_reference' => 'الرقم المرجعي',
        'statuses'           => ['idle' => 'متاح', 'assigned' => 'مكلّف بطلب', 'delivering' => 'في التوصيل', 'offline' => 'غير متصل'],
    ],
    'zones' => [
        'section'      => 'منطقة التوصيل', 'name' => 'اسم المنطقة',
        'delivery_fee' => 'رسوم التوصيل', 'minimum_order' => 'الحد الأدنى للطلب',
    ],
    'tasks' => [
        'navigation' => 'مهام التوصيل', 'singular' => 'مهمة توصيل', 'order' => 'الطلب',
        'unassigned' => 'غير مسندة', 'cod_amount' => 'الدفع عند الاستلام', 'settled_at' => 'وقت التسوية',
        'updated_at' => 'آخر تحديث', 'settle_cod' => 'تسوية النقدية', 'settled' => 'تمت تسوية النقدية المحصّلة.',
        'statuses'   => [
            'unassigned' => 'غير مسندة', 'assigned' => 'تم الإسناد', 'accepted' => 'قبلها السائق',
            'picked_up'  => 'استلمها السائق', 'out_for_delivery' => 'خرجت للتوصيل',
            'delivered'  => 'تم التوصيل', 'failed' => 'فشل التوصيل', 'cancelled' => 'ملغاة',
        ],
    ],
    'external_orders' => [
        'navigation'         => 'الطلبات الخارجية', 'singular' => 'طلب خارجي', 'channel' => 'القناة',
        'external_id'        => 'الرقم الخارجي', 'edge_order' => 'طلب الفرع', 'errors' => 'أخطاء الربط',
        'received_at'        => 'وقت الاستلام', 'acknowledged_at' => 'وقت التأكيد',
        'reassign'           => 'تغيير جهاز الفرع',
        'device'             => 'جهاز الفرع',
        'already_dispatched' => 'تعذر تغيير الجهاز. راجع حالة الطلب وأي طلب نقل سابق.',
        'invalid_device'     => 'اختر خادم فرع نشطًا ومسموحًا به.',
        'branch_incompatible'=> 'الفرع المستهدف لا يستقبل نوع الطلب أو أحد أصنافه.',
        'zone'               => 'منطقة التوصيل في الفرع المستهدف',
        'invalid_zone'       => 'اختر منطقة توصيل نشطة للفرع وتأكد من وجود عنوان التوصيل.',
        'statuses'           => [
            'received'       => 'مستلم', 'mapped' => 'تم الربط', 'rejected' => 'مرفوض', 'acknowledged' => 'تم التأكيد',
            'pending_review' => 'بانتظار المراجعة', 'pending_edge' => 'بانتظار الإرسال للفرع', 'queued_offline' => 'في طابور الفرع',
            'dispatched'     => 'تم الإرسال', 'delivered_to_edge' => 'استلمه الفرع', 'accepted' => 'تم الاعتماد',
        ],
    ],
    'board' => [
        'cash_remitted'  => 'النقد المورّد',
        'cash_collected' => 'النقد المحصّل',
        'navigation'     => 'متابعة التوصيل', 'title' => 'متابعة التوصيل المباشرة',
        'auto_refresh'   => 'تتحدث الشاشة تلقائيًا كل 15 ثانية.',
        'run_number'     => 'طلعة رقم :number', 'empty' => 'لا توجد طلعات توصيل نشطة.',
        'metrics'        => ['total' => 'خرج بها', 'delivered' => 'تم تسليمها', 'remaining' => 'متبقي', 'failed' => 'فشل'],
    ],
    'report' => [
        'navigation'         => 'تقرير التوصيل', 'title' => 'تقرير عمليات التوصيل',
        'unavailable'        => 'بيانات التوصيل غير متاحة حتى الآن.',
        'driver_performance' => 'أداء السائقين وتسوية النقدية',
        'empty'              => 'لا توجد عمليات توصيل في هذه الفترة.',
        'metrics'            => [
            'total'         => 'إجمالي المهام', 'delivered' => 'تم التوصيل', 'failed' => 'فشل أو أُلغي',
            'success_rate'  => 'نسبة النجاح', 'average_delivery_minutes' => 'متوسط زمن التوصيل بالدقائق',
            'delivery_fees' => 'رسوم التوصيل', 'cod_collected' => 'النقدية المحصّلة', 'current_custody' => 'عهدة التوصيل الحالية', 'cod_unsettled' => 'نقدية غير مسوّاة',
        ],
        'columns' => [
            'driver'        => 'السائق', 'tasks' => 'المهام', 'delivered' => 'تم التوصيل', 'failed' => 'فشل',
            'cod_collected' => 'النقدية المحصّلة', 'current_custody' => 'عهدة التوصيل الحالية', 'cod_unsettled' => 'غير مسوّاة',
        ],
    ],
];
