<?php

return [
    'channel_costs' => [
        'action'           => 'تسجيل تكاليف البيع والتوصيل',
        'commission'       => 'العمولة',
        'delivery_cost'    => 'تكلفة التوصيل',
        'reason'           => 'سبب التسجيل أو التصحيح',
        'invoice_required' => 'يلزم وجود فاتورة بيع مرحلة بعملة محددة وإدخال سبب التعديل.',
    ],

    'edge_cost_centers' => [
        'title'   => 'مراكز التكلفة حسب قناة البيع',
        'channel' => 'رمز القناة',
        'key'     => 'معرّف التوزيع التحليلي',
        'help'    => 'استخدم رمز القناة مثل pos أو call_center، أو * للمركز الافتراضي.',
        'invalid' => 'أدخل رمز قناة فريدًا ومعرّفًا رقميًا صالحًا للتوزيع التحليلي.',
    ],

    'tracking_admin' => [
        'title'  => 'تتبع الطلبات وإشعارات العملاء',
        'order'  => 'رقم الطلب',
        'status' => 'حالة الطلب',
        'sent'   => 'رسائل واتساب المرسلة',
        'failed' => 'رسائل واتساب المتعذرة',
        'expiry' => 'انتهاء صلاحية الرابط',
        'revoke' => 'إلغاء رابط التتبع',
    ],
    'order_type_form' => [
        'sections' => ['info' => 'بيانات نوع الطلب', 'rules' => 'المتطلبات والقواعد', 'customer_notifications' => 'متابعة العميل للطلب'],
        'fields'   => ['name' => 'الاسم المعروض', 'code' => 'الكود', 'name_ar' => 'الاسم بالعربية', 'name_en' => 'الاسم بالإنجليزية', 'sort_order' => 'الترتيب', 'color' => 'اللون', 'active' => 'مفعّل', 'requires_table' => 'يتطلب طاولة', 'requires_customer' => 'يتطلب بيانات العميل', 'requires_delivery_address' => 'يتطلب عنوان توصيل', 'customer_tracking_enabled' => 'تفعيل صفحة متابعة العميل', 'customer_whatsapp_enabled' => 'إرسال تحديثات المتابعة عبر واتساب', 'notification_statuses' => 'الحالات التي ترسل تنبيهاً للعميل'],
    ],
    'tracking' => ['whatsapp' => 'تحديث الطلب :order: :status. يمكنك متابعة الطلب من هنا: :url', 'statuses' => ['received' => 'تم استلام الطلب', 'confirmed' => 'تم تأكيد الطلب', 'preparing' => 'جاري التجهيز', 'prepared' => 'تم الإعداد', 'ready_for_pickup' => 'جاهز للتسليم', 'dispatched' => 'خرج للتوصيل', 'delivered' => 'تم التسليم', 'cancelled' => 'تم إلغاء الطلب']],
    'common'   => [
        'active' => 'مفعل', 'code' => 'الكود', 'company' => 'الشركة', 'created_at' => 'تاريخ الإنشاء',
        'name'   => 'الاسم', 'product' => 'المنتج', 'profile' => 'ملف نقطة البيع', 'quantity' => 'الكمية', 'sort' => 'الترتيب',
    ],
    'profiles' => [
        'navigation' => 'ملفات نقاط البيع', 'model' => 'ملف نقطة بيع',
        'form'       => ['details' => 'بيانات ملف نقطة البيع'],
        'fields'     => [
            'company'            => 'الفرع', 'name' => 'الاسم', 'code' => 'الكود',
            'default_order_type' => 'نوع الطلب الافتراضي', 'enabled_order_types' => 'أنواع الطلبات المتاحة',
            'active'             => 'مفعل', 'menus' => 'قوائم الطعام', 'published_at' => 'آخر نشر',
        ],
    ],
    'order_types' => ['dine_in' => 'صالة', 'takeaway' => 'سفري', 'delivery' => 'توصيل'],
    'menus'       => [
        'navigation' => 'قوائم الطعام', 'model' => 'قائمة طعام',
        'sections'   => ['details' => 'بيانات القائمة', 'categories' => 'التصنيفات والعناصر'],
        'fields'     => ['channels' => 'قنوات البيع', 'product_category' => 'تصنيف المنتجات', 'display_name' => 'اسم العرض', 'price_override' => 'السعر البديل', 'categories' => 'التصنيفات'],
        'channels'   => ['kiosk' => 'الخدمة الذاتية'],
    ],
    'modifiers' => [
        'navigation' => 'مجموعات الإضافات', 'model' => 'مجموعة إضافات',
        'sections'   => ['rules' => 'قواعد الاختيار', 'options' => 'خيارات الإضافات'],
        'fields'     => ['minimum' => 'الحد الأدنى للاختيار', 'maximum' => 'الحد الأقصى للاختيار', 'free_allowance' => 'الخيارات المجانية', 'required' => 'إلزامي', 'nested_group' => 'مجموعة إضافات متداخلة', 'price_delta' => 'تعديل السعر', 'selection_rule' => 'الاختيارات المسموحة', 'options' => 'الخيارات'],
    ],
    'recipes' => [
        'navigation' => 'الوصفات', 'model' => 'وصفة',
        'sections'   => ['details' => 'بيانات الوصفة', 'ingredients' => 'المكونات'],
        'fields'     => ['finished_product' => 'المنتج النهائي', 'type' => 'نوع الوصفة', 'yield' => 'كمية الناتج', 'uom' => 'وحدة القياس', 'estimated_cost' => 'التكلفة التقديرية', 'instructions' => 'تعليمات التحضير', 'ingredient' => 'المكون', 'waste_percent' => 'نسبة الهالك', 'unit_cost' => 'تكلفة الوحدة', 'optional' => 'اختياري', 'ingredients' => 'المكونات'],
        'types'      => ['standard' => 'قياسية', 'sub_recipe' => 'وصفة فرعية', 'prep' => 'تحضير مسبق'],
    ],
    'waste' => [
        'navigation' => 'سجل هالك المخزون', 'model' => 'سجل هالك مخزون',
        'origin'     => 'هالك مخزون المطعم',
        'actions'    => ['record' => 'تسجيل هالك مخزون'],
        'fields'     => ['reference' => 'المرجع', 'reason' => 'السبب', 'cost' => 'التكلفة', 'logged_by' => 'سجله', 'approved_by' => 'اعتمده', 'source_location' => 'موقع المخزون', 'scrap_location' => 'موقع الهالك', 'notes' => 'ملاحظات'],
        'reasons'    => ['expired' => 'منتهي الصلاحية', 'burned' => 'محترق', 'spilled' => 'منسكب', 'quality_fail' => 'مرفوض جودة', 'prep_waste' => 'هالك تحضير'],
        'validation' => ['location_company' => 'يجب أن ينتمي موقع المخزون وموقع الهالك إلى الشركة المحددة.', 'insufficient_stock' => 'لا توجد كمية كافية في موقع المخزون المحدد.'],
    ],
    'scheduling' => [
        'title'            => 'ساعات وسعة تحضير الطلبات المجدولة',
        'opens_at'         => 'بداية التحضير اليومية',
        'closes_at'        => 'نهاية التحضير اليومية',
        'capacity'         => 'أقصى عدد طلبات في كل نصف ساعة',
        'timezone'         => 'المنطقة الزمنية للفرع',
        'working_days'     => 'أيام بدء التحضير',
        'all_days'         => 'اترك الاختيار فارغًا لتطبيق الساعات كل أيام الأسبوع.',
        'overnight'        => 'لو وقت النهاية قبل البداية، التحضير يمتد لليوم التالي.',
        'days'             => [1 => 'الاثنين', 2 => 'الثلاثاء', 3 => 'الأربعاء', 4 => 'الخميس', 5 => 'الجمعة', 6 => 'السبت', 7 => 'الأحد'],
        'profile'          => 'ملف تشغيل الفرع',
        'invalid_profile'  => 'اختر ملف تشغيل نشطًا للفرع يدعم نوع الطلب.',
        'profile_required' => 'اختر ملف تشغيل لتطبيق ساعات التحضير والسعة.',
        'outside_hours'    => 'بداية التحضير والموعد لازم يكونوا داخل نفس فترة عمل الفرع.',
        'slot_full'        => 'الفترة المحددة مكتملة. اختر موعدًا آخر.',
        'already_updated'  => 'حالة الطلب اتغيرت. حدّث القائمة وراجع الطلب.',
    ],
    'scheduled_orders' => [
        'navigation'        => 'الطلبات المجدولة', 'model' => 'طلب مجدول',
        'whatsapp_reminder' => 'مرحبًا :customer، هذا تذكير بموعد طلبك المجدول (:reference) في :scheduled_at.',
        'actions'           => ['schedule' => 'جدولة طلب', 'cancel' => 'إلغاء الطلب'],
        'fields'            => ['reference' => 'المرجع', 'customer' => 'العميل', 'phone' => 'الهاتف', 'order_type' => 'نوع الطلب', 'scheduled_at' => 'موعد الطلب', 'release_before' => 'الإرسال قبل الموعد (بالدقائق)', 'reminders' => 'دقائق التذكير', 'covers' => 'عدد الضيوف', 'status' => 'الحالة', 'total' => 'الإجمالي', 'notes' => 'ملاحظات'],
        'statuses'          => ['scheduled' => 'مجدول', 'released' => 'أُرسل للفرع', 'accepted' => 'مقبول', 'rejected' => 'مرفوض', 'cancelled' => 'ملغي'],
        'validation'        => ['future' => 'يجب أن يكون موعد الطلب في المستقبل.', 'order_type_company' => 'نوع الطلب المحدد لا يتبع هذا الفرع.'],
    ],
];
