<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function show()
    {
        return view('auth.choose-role');
    }
    
    public function store(Request $request){
        $request->validate([
            'role' => 'required|in:individual,business',
        ]);

        $user = Auth::user();
        $user->role = $request->role;
        $user->save();

        return redirect()->route('dashboard');
    }
}
