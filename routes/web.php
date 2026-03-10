<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlannerController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('planners', PlannerController::class)
->except(['show']);
