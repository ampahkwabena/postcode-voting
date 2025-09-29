<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Polling;
use Illuminate\Support\Facades\Auth;

class PostcodeController extends Controller
{
    public function postcode()
    {
        $pollingInformation = null;
        $user = null;

        if (Auth::check()) {

            $pollingInformation = Polling::where('email', Auth::user()->email)->first();
        }

        return view('postcode', [
            'pollingInformation' => $pollingInformation ?? null,
        ]);
    }
}
