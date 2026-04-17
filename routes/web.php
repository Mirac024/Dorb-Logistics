<?php

use App\Http\Controllers\CompanyContactController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ManagerOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\TrailerController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\TruckTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Public / Base Routes
|--------------------------------------------------------------------------
*/

Route::resource('planners', PlannerController::class)
    ->except(['show']);

Route::resource('routes', RouteController::class)
    ->only(['index', 'create', 'store'])
    ->middleware(['auth']);

Route::delete('routes/{route}', [RouteController::class, 'destroy'])
    ->name('routes.destroy')
    ->middleware(['auth', 'planner']);

Route::get('manager/orders', [ManagerOrderController::class, 'index'])
    ->name('manager.orders.index');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', '2fa.enforced'])->group(function () {

    Route::post('orders/confirm', [OrderController::class, 'confirm'])
        ->name('orders.confirm');

    Route::resource('orders', OrderController::class);

    Route::resource('planners', PlannerController::class)
        ->except(['show']);

    Route::resource('drivers', DriverController::class);

    Route::get('/companies', [CompanyController::class, 'index'])
        ->name('companies.index');

    Route::get('/companies/{company}', [CompanyController::class, 'show'])
        ->name('companies.show');

    Route::resource('companies.contacts', CompanyContactController::class);

    Route::resource('trucktypes', TruckTypeController::class);
    Route::resource('trucks', TruckController::class);
    Route::resource('trailers', TrailerController::class);

    Route::get('/home', function () {
        return view('welcome');
    })->name('home');
});

/*
|--------------------------------------------------------------------------
| Invoice Routes (Company Scoped)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', \App\Http\Middleware\EnsureUserBelongsToCompany::class])
    ->group(function () {
        Route::get('invoices', [InvoiceController::class, 'index'])
            ->name('invoices.index');

        Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])
            ->name('invoices.show');
    });

/*
|--------------------------------------------------------------------------
| 2FA Page
|--------------------------------------------------------------------------
*/

Route::view('/account/two-factor-authentication', 'profile.twoFactor')
    ->middleware(['auth', 'verified'])
    ->name('profile.two-factor');

Route::mailPreview();
