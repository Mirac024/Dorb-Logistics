<?php

use App\Http\Controllers\TruckTypeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlannerController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('planners', PlannerController::class)
->except(['show']);

Route::get('/home', function () {
    return view('welcome');
})->middleware(['auth'])->name('home');

Route::view('/account/two-factor-authentication', 'profile.twoFactor')
    ->middleware(['auth', 'verified'])
    ->name('profile.two-factor');

Route::resource('trucktypes', TruckTypeController::class);

Route::mailPreview();

