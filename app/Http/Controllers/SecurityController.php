<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Hesap güvenliği: parola, e-posta durumu ve iki adımlı doğrulama. Sayfa parola onayının arkasındadır;
 * 2FA'yı açma, kapatma ve kurtarma kodları gibi Fortify uçları da aynı onayı ister.
 */
class SecurityController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $status = session('status');

        return view('profile.security', [
            'user' => $user,
            // QR ve kurulum anahtarı yalnız kurulum onaylanana kadar gösterilir.
            'pendingSetup' => $user->two_factor_secret !== null && $user->two_factor_confirmed_at === null,
            // Kurtarma kodları yalnız üretildikleri anda görünür.
            'showRecoveryCodes' => $user->two_factor_confirmed_at !== null
                && in_array($status, ['two-factor-authentication-confirmed', 'recovery-codes-generated'], true),
        ]);
    }
}
