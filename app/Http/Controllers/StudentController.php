<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:öğrenci');
    }

    public function dashboard()
    {
        return view('student.dashboard');
    }
}
