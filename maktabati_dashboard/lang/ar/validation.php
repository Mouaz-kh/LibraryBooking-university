<?php

// Minimal Arabic validation messages (only the rules used in this dashboard).
return [
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'حقل :attribute يجب أن يكون نصاً.',
    'integer' => 'حقل :attribute يجب أن يكون عدداً صحيحاً.',
    'numeric' => 'حقل :attribute يجب أن يكون رقماً.',
    'date' => 'حقل :attribute يجب أن يكون تاريخاً صحيحاً.',
    'after_or_equal' => 'حقل :attribute يجب أن يكون بعد أو يساوي :date.',
    'in' => 'قيمة :attribute غير صالحة.',
    'min' => ['numeric' => 'حقل :attribute يجب ألا يقل عن :min.'],
    'max' => ['string' => 'حقل :attribute يجب ألا يزيد عن :max حرف.'],

    'attributes' => [
        'phone' => 'رقم الموبايل',
        'password' => 'كلمة المرور',
        'title_ar' => 'اسم الكتاب (عربي)',
        'title_en' => 'اسم الكتاب (إنكليزي)',
        'author_ar' => 'المؤلف (عربي)',
        'author_en' => 'المؤلف (إنكليزي)',
        'category_id' => 'التصنيف',
        'available_quantity' => 'الكمية',
        'price' => 'السعر',
        'description_ar' => 'الوصف (عربي)',
        'description_en' => 'الوصف (إنكليزي)',
        'from' => 'من',
        'to' => 'إلى',
    ],
];
