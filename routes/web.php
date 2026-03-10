<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('welcome');
})->middleware(['auth'])->name('home');

Route::view('/account/two-factor-authentication', 'profile.twoFactor')
    ->middleware(['auth', 'verified'])
    ->name('profile.two-factor');

Route::mailPreview();

