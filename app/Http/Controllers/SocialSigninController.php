<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SocialSigninController extends Controller
{


    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        // $user = Socialite::driver('google')->stateless()->user();

        // Here, you can handle the user information as needed.
        // For example, you might want to create or update a user in your database.

        // For demonstration purposes, we'll just return the user information.
        // return response()->json($user);
    }
}
