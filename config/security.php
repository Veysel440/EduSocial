<?php

return [
    /*
     * Personel (moderatör, yönetici) yönetim ekranlarına ve moderasyon yetkilerine yalnız onaylanmış
     * iki adımlı doğrulamayla ulaşır (M47). Yalnız yerel geliştirmede kapatılabilir; production'da
     * değer ne olursa olsun zorunludur.
     */
    'staff_two_factor' => env('STAFF_TWO_FACTOR_REQUIRED', true),
];
