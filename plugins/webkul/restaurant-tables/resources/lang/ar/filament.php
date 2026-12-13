<?php

return [
    'common'    => ['not_assigned' => 'غير محددة'],
    'resources' => [
        'floor' => [
            'navigation_label' => 'الصالات والأدوار', 'model_label' => 'صالة',
            'form'             => ['section' => 'تفاصيل الصالة'],
            'fields'           => ['company' => 'الفرع', 'code' => 'الكود', 'name' => 'اسم الصالة', 'sort' => 'الترتيب', 'is_active' => 'مفعلة', 'tables_count' => 'عدد الطاولات'],
        ],
        'table' => [
            'navigation_label' => 'الطاولات', 'model_label' => 'طاولة', 'plural_model_label' => 'الطاولات',
            'form'             => ['section' => 'تفاصيل الطاولة'],
            'fields'           => ['floor' => 'الصالة', 'code' => 'الكود', 'name' => 'اسم الطاولة', 'capacity' => 'السعة', 'shape' => 'الشكل', 'is_active' => 'مفعلة', 'reservations_count' => 'الحجوزات'],
            'shapes'           => ['square' => 'مربعة', 'round' => 'دائرية', 'rectangle' => 'مستطيلة'],
            'bulk'             => ['action' => 'إضافة عدة ترابيزات', 'name_prefix' => 'بداية اسم الترابيزة', 'default_prefix' => 'ترابيزة', 'start_number' => 'بداية الترقيم', 'quantity' => 'عدد الترابيزات', 'success' => 'تم إنشاء :count ترابيزة'],
        ],
        'reservation' => [
            'errors' => [
                'invalid_period'          => 'حدد وقت انتهاء بعد وقت بدء الحجز.',
                'invalid_party_size'      => 'أدخل عدد ضيوف صحيحًا من 1 إلى 1000.',
                'unavailable_table'       => 'اختر طاولة نشطة في صالة تابعة للفرع المحدد.',
                'insufficient_capacity'   => 'سعة الطاولة أقل من عدد الضيوف.',
                'overlapping_reservation' => 'الطاولة محجوزة خلال جزء من الفترة المحددة.',
                'seating_conflict'        => 'تعارض في تسكين الحجز',
            ],
            'navigation_label' => 'الحجوزات', 'model_label' => 'حجز',
            'form'             => ['section' => 'تفاصيل الحجز'],
            'fields'           => ['reference' => 'رقم الحجز', 'company' => 'الفرع', 'guest_name' => 'اسم العميل', 'guest_phone' => 'رقم الهاتف', 'party_size' => 'عدد الأفراد', 'table' => 'الطاولة', 'starts_at' => 'موعد الحجز', 'ends_at' => 'نهاية الموعد', 'status' => 'الحالة', 'deposit_amount' => 'العربون', 'notes' => 'ملاحظات'],
            'status'           => ['pending' => 'معلق', 'confirmed' => 'مؤكد', 'seated' => 'تم الجلوس', 'cancelled' => 'ملغي', 'completed' => 'مكتمل', 'no_show' => 'لم يحضر'],
        ],
        'session' => [
            'navigation_label' => 'جلسات الطاولات', 'model_label' => 'جلسة طاولة',
            'fields'           => ['table' => 'الطاولة', 'floor' => 'الصالة', 'status' => 'الحالة', 'guests' => 'عدد الضيوف', 'waiter' => 'النادل', 'order' => 'رقم الطلب', 'version' => 'إصدار الفرع', 'source_updated_at' => 'آخر تحديث في الفرع', 'last_synced_at' => 'آخر مزامنة'],
            'status'           => ['seated' => 'تم الجلوس', 'ordering' => 'طلب مفتوح', 'served' => 'تم التقديم', 'departed' => 'غادر الضيوف', 'cleaning' => 'قيد التنظيف', 'closed' => 'مغلقة', 'merged' => 'مدمجة'],
            'validation'       => ['company_scope' => 'لا يمكن مزامنة جلسة طاولة خارج شركة جهاز الفرع.'],
        ],
        'waitlist' => [
            'navigation_label' => 'قائمة الانتظار', 'model_label' => 'ضيف بقائمة الانتظار', 'minutes' => 'دقيقة',
            'form'             => ['section' => 'بيانات ضيف قائمة الانتظار'],
            'fields'           => ['company' => 'الشركة', 'table' => 'الطاولة المخصصة', 'guest_name' => 'اسم الضيف', 'guest_phone' => 'الهاتف', 'party_size' => 'عدد الأفراد', 'estimated_wait' => 'وقت الانتظار المتوقع', 'requested_at' => 'وقت التسجيل', 'status' => 'الحالة', 'notes' => 'ملاحظات'],
            'status'           => ['waiting' => 'في الانتظار', 'notified' => 'تم إبلاغه', 'seated' => 'تم الجلوس', 'cancelled' => 'ملغي', 'no_show' => 'لم يحضر'],
            'validation'       => ['table_company' => 'يجب أن تنتمي الطاولة المخصصة إلى الشركة المحددة.'],
        ],
    ],
];
