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
        'title' => 'اسم الكتاب',
        'category' => 'التصنيف',
        'author' => 'المؤلف',
        'quantity' => 'الكمية',
        'price' => 'السعر',
        'description' => 'الوصف',
        'from' => 'من',
        'to' => 'إلى',
    ],
];
