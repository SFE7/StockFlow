<?php

return [
    'required' => 'خانة :attribute لازمة.',
    'email' => ':attribute لازم يكون إيميل صحيح.',
    'unique' => ':attribute هذا مستعمل من قبل.',
    'confirmed' => 'تأكيد :attribute مش كيف كيف.',
    'integer' => ':attribute لازم يكون عدد صحيح.',
    'numeric' => ':attribute لازم يكون رقم.',
    'min' => [
        'numeric' => ':attribute لازم يكون على الأقل :min.',
        'string' => ':attribute لازم يكون فيه على الأقل :min حروف.',
        'file' => 'ملف :attribute لازم يكون على الأقل :min كيلوبايت.',
    ],
    'max' => [
        'numeric' => ':attribute ما ينجمش يفوت :max.',
        'string' => ':attribute ما ينجمش يفوت :max حرف.',
        'file' => 'ملف :attribute ما ينجمش يفوت :max كيلوبايت.',
    ],
    'image' => ':attribute لازم يكون تصويرة.',
    'mimes' => ':attribute لازم يكون من نوع: :values.',
    'current_password' => 'المودباس الحالي غالط.',
    'exists' => 'الاختيار متاع :attribute غالط.',
    'attributes' => [
        'name' => 'الاسم',
        'email' => 'الإيميل',
        'password' => 'المودباس',
        'current_password' => 'المودباس الحالي',
        'sku' => 'رمز SKU',
        'category' => 'الصنف',
        'price' => 'سوم القطعة',
        'quantity' => 'الكميّة',
        'min_stock' => 'الحد الأدنى في الستوك',
        'avatar' => 'تصويرة البروفيل',
    ],
];
