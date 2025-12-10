<?php

use App\Actions\Auth\Logout;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');

/** AUTH ROUTES */
Route::livewire('/register', 'pages::auth.register')->name('register');

Route::livewire('/login', 'pages::auth.login')->name('login');

Route::livewire('/forgot-password', 'pages::auth.forgot-password')->name('forgot-password');

Route::livewire('reset-password/{token}', 'pages::auth.reset-password')->name('password.reset');

Route::middleware('auth')->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');
    Route::livewire('/settings/account', 'pages::settings.account')->name('settings.account');
});

Route::middleware(['auth'])->group(function () {
    Route::livewire('/auth/verify-email', 'pages::auth.verify-email')
        ->name('verification.notice');
    Route::post('/logout', Logout::class)
        ->name('app.auth.logout');
    Route::livewire('confirm-password', 'pages::auth.confirm-password')
        ->name('password.confirm');
});

Route::middleware(['auth', 'signed'])->group(function () {
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect(route('home'));
    })->name('verification.verify');
});
