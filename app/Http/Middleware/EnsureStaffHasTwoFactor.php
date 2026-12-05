<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Yönetim ekranları: onaylanmış 2FA'sı olmayan personel kurulum sayfasına yönlenir (M47). */
class EnsureStaffHasTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->meetsStaffSecurity()) {
            return redirect()->route('profile.security')
                ->with('status', 'Yönetim ekranlarına girmek için önce iki adımlı doğrulamayı aç. Personel hesaplarında zorunludur.');
        }

        return $next($request);
    }
}
