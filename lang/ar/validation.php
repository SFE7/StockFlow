<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'email' => 'يجب أن يكون :attribute بريداً إلكترونياً صالحاً.',
    'unique' => 'قيمة :attribute مستخدمة مسبقاً.',
    'confirmed' => 'تأكيد :attribute غير متطابق.',
    'integer' => 'يجب أن يكون :attribute عدداً صحيحاً.',
    'numeric' => 'يجب أن يكون :attribute رقماً.',
    'min' => [
        'numeric' => 'يجب أن لا تقل قيمة :attribute عن :min.',
        'string' => 'يجب أن لا يقل طول :attribute عن :min أحرف.',
        'file' => 'يجب أن لا يقل حجم :attribute عن :min كيلوبايت.',
    ],
    'max' => [
        'numeric' => 'يجب أن لا تتجاوز قيمة :attribute القيمة :max.',
        'string' => 'يجب أن لا يتجاوز طول :attribute :max حرفاً.',
        'file' => 'يجب أن لا يتجاوز حجم :attribute :max كيلوبايت.',
    ],
    'image' => 'يجب أن يكون :attribute صورة.',
    'mimes' => 'يجب أن يكون :attribute من نوع: :values.',
    'current_password' => 'كلمة المرور الحالية غير صحيحة.',
    'exists' => 'القيمة المحددة لحقل :attribute غير صالحة.',
    'attributes' => [
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'current_password' => 'كلمة المرور الحالية',
        'sku' => 'رمز SKU',
        'category' => 'الفئة',
        'price' => 'سعر الوحدة',
        'quantity' => 'الكمية',
        'min_stock' => 'الحد الأدنى للمخزون',
        'avatar' => 'الصورة الشخصية',
    ],
];
