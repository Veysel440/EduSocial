<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GraduateController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:mezun');
    }

    public function dashboard()
    {
        return view('graduate.dashboard');
    }
}
