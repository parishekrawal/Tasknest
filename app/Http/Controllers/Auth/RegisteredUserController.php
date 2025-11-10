<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['required', 'string', 'regex:/^\+?[1-9]\d{9,14}$/'],
            'role' => ['required','in:individual,business'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => $request->role
        ]);

        event(new Registered($user));

        if($user->role === 'business'){
            $team = \App\Models\Team::create([
                'name' => $user->name . "'s Team",
                'owner_id' => $user->id,
                'type' => 'business',
            ]);

            $team->users()->attach($user->id, ['role' => 'owner']);
        }else{
            $team = \App\Models\Team::create([
                'name' => $user->name . "'s Team",
                'owner_id' => $user->id,
                'type' => 'family',
            ]);

            $team->users()->attach($user->id, ['role' => 'owner']);
        }

        return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
    }
}
