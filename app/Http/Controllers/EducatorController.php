<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EducatorController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:eğitimci');
    }

    public function dashboard()
    {
        return view('educator.dashboard');
    }
}
