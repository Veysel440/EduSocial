<?php

return [
    'accepted' => ':attribute kabul edilmelidir.',
    'array' => ':attribute bir liste olmalıdır.',
    'boolean' => ':attribute doğru ya da yanlış olmalıdır.',
    'confirmed' => ':attribute tekrarı eşleşmiyor.',
    'dimensions' => ':attribute boyutları geçersiz.',
    'email' => ':attribute geçerli bir e-posta adresi olmalıdır.',
    'enum' => 'Seçilen :attribute geçersiz.',
    'exists' => 'Seçilen :attribute geçersiz.',
    'file' => ':attribute bir dosya olmalıdır.',
    'image' => ':attribute bir görsel olmalıdır.',
    'in' => 'Seçilen :attribute geçersiz.',
    'max' => [
        'file' => ':attribute en fazla :max kilobayt olabilir.',
        'string' => ':attribute en fazla :max karakter olabilir.',
        'array' => ':attribute en fazla :max öğe içerebilir.',
        'numeric' => ':attribute en fazla :max olabilir.',
    ],
    'mimes' => ':attribute şu türlerden biri olmalıdır: :values.',
    'min' => [
        'file' => ':attribute en az :min kilobayt olmalıdır.',
        'string' => ':attribute en az :min karakter olmalıdır.',
        'array' => ':attribute en az :min öğe içermelidir.',
        'numeric' => ':attribute en az :min olmalıdır.',
    ],
    'password' => [
        'letters' => ':attribute en az bir harf içermelidir.',
        'mixed' => ':attribute en az bir büyük ve bir küçük harf içermelidir.',
        'numbers' => ':attribute en az bir rakam içermelidir.',
        'symbols' => ':attribute en az bir sembol içermelidir.',
        'uncompromised' => 'Bu :attribute bir veri sızıntısında görülmüş. Lütfen farklı bir :attribute seçin.',
    ],
    'required' => ':attribute alanı zorunludur.',
    'string' => ':attribute metin olmalıdır.',
    'unique' => 'Bu :attribute zaten kullanılıyor.',
    'uploaded' => ':attribute yüklenemedi.',

    'attributes' => [
        'email' => 'e-posta',
        'password' => 'parola',
        'name' => 'ad soyad',
    ],
];
