<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class ExploreController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('explore.index', compact('user'));
    }


    public function search(Request $request)
    {
        $query = $request->input('query');

        $users = User::where('name', 'LIKE', "%$query%")->get();

        return response()->json($users);
    }
}
