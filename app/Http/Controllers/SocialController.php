<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SocialController extends Controller{

    public function redirectToGoogle(){
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function handleGoogleCallback(){
        $googleUser=Socialite::driver('google')->stateless()->user();

        $user = User::where('email', $googleUser->getEmail())->first();
    
        if (! $user) {
            $user = User::create([
                'name'     => $googleUser->getName(),
                'email'    => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
                'role'     => null,
            ]);
        }else{
            if ($user->name !== $googleUser->getName()) {
                $user->name = $googleUser->getName();
                $user->save();
            }
        }

            Auth::login($user);

            if(is_null($user->role)){
                return redirect()->route('choose.role');
            }

              $user=Auth::user();

            $todayTasks=$user->tasks()->whereDate('date', now())->where('status','pending')->count();

            $itemType = $user->role === 'individual' ? 'tasks' : 'appointments';

            session()->flash('notification', "Welcome back, " . Auth::user()->name . "! You have $todayTasks $itemType for today.");
            return redirect()->route('dashboard');
    }
}
