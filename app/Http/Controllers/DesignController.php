<?php

namespace App\Http\Controllers;

use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\View;

/** Defter 2.0 tasarım kataloğu: token'lar, bileşenler ve durumları tek sayfada. Veritabanına dokunmaz. */
class DesignController extends Controller
{
    public function __invoke(): View
    {
        // Form alanının hata durumunu göstermek için örnek doğrulama hatası.
        $errors = (new ViewErrorBag)->put('default', new MessageBag(['demo_name' => ['Ad soyad alanı zorunludur.']]));
        view()->share('errors', $errors);

        return view('design.catalog');
    }
}
