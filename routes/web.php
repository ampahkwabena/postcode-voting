<?php

use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\PostcodeController;
use App\Http\Controllers\SocialSigninController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;



Route::get('/', [PostcodeController::class, 'postcode'])->name('home');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('admin.dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});


# Social Authentication Routes

Route::middleware('guest')->group(function () {
    // ...
    Route::get('auth/{provider}/redirect', [SocialiteController::class, 'loginSocial'])
        ->name('socialite.auth');

    Route::get('auth/{provider}/callback', [SocialiteController::class, 'callbackSocial'])
        ->name('socialite.callback');
});
// ...

require __DIR__ . '/auth.php';
