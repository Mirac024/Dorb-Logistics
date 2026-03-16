<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlannerController;
use App\Http\Middleware\CheckAdmin;

Route::get('/', function () {
    return view('welcome');
});

/*Route::middleware([CheckAdmin::class])->group(function (){*/
    Route::resource('planners', PlannerController::class)
        ->except(['show']);
/*});*/

Route::get('/home', function () {
    return view('welcome');
})->middleware(['auth'])->name('home');

Route::view('/account/two-factor-authentication', 'profile.twoFactor')
    ->middleware(['auth', 'verified'])
    ->name('profile.two-factor');

Route::mailPreview();

