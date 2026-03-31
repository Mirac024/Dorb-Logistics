<?php

use App\Http\Controllers\TruckTypeController;
use App\Http\Controllers\TruckController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlannerController;
use App\Http\Middleware\CheckAdmin;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyContactController;
use App\Http\Controllers\RouteController;



Route::get('/', function () {
    return view('welcome');
});

/*Route::middleware([CheckAdmin::class])->group(function (){*/
    Route::resource('planners', PlannerController::class)
        ->except(['show']);
/*});*/

Route::resource('routes', RouteController::class)
    ->only(['create', 'store']);
Route::middleware(['auth', '2fa.enforced'])->group(function () {
    Route::resource('planners', PlannerController::class)
        ->except(['show']);

    Route::resource('drivers', DriverController::class);
    Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::resource('companies.contacts', CompanyContactController::class);
    Route::get('/home', function () {
        return view('welcome');
    })->middleware(['auth'])->name('home');

    Route::resource('trucktypes', TruckTypeController::class);

    Route::resource('trucks', TruckController::class);
});

Route::view('/account/two-factor-authentication', 'profile.twoFactor')
    ->middleware(['auth', 'verified'])
    ->name('profile.two-factor');


Route::mailPreview();

