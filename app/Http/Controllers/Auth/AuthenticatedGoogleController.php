<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthenticatedGoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $user = Socialite::driver('google')->user();



        $existingUser = User::where('email', $user->email)->first();

        $user = User::updateOrCreate([
            'google_id' => $user->id, 
        ], [
            'name' => $user->name, 
            'email' => $user->email, 
            'token' => $user->token, 
            'refresh_token' => $user->refreshToken, 
        ]); 

        Auth::login($user); 

        
        if (!$existingUser) {
            // Mail::to($user->email)->send(new WelcomeEmail($user));
        }

        return redirect()->intended('/dashboard');
    }
}
