<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */


    public function index(Request $request)
    {

        $query = Post::query();

        if($request->type) {
            $query->whereHas('user', function ($q) {
                $q->where('user_type', request()->type);
            });
        }

        $posts = $query->with('user')->get();
        $user = auth()->user();

        return view('home.index', compact('posts', 'user'));
    }
}
