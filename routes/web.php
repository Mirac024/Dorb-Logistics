<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyContactController;
use App\Http\Controllers\ManagerOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InvoiceController;




Route::get('/', function () {
    return view('welcome');
});

Route::resource('planners', PlannerController::class)
->except(['show']);

Route::resource('drivers', DriverController::class);
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::resource('companies.contacts', CompanyContactController::class); 
Route::post('orders/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
Route::get('manager/orders', [ManagerOrderController::class, 'index'])->name('manager.orders.index');
Route::resource('orders', OrderController::class);
Route::middleware(['auth', \App\Http\Middleware\EnsureUserBelongsToCompany::class])
    ->group(function () {
        Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    });
Route::get('/home', function () {
    return view('welcome');
})->middleware(['auth'])->name('home');

Route::view('/account/two-factor-authentication', 'profile.twoFactor')
    ->middleware(['auth', 'verified'])
    ->name('profile.two-factor');

Route::mailPreview();

