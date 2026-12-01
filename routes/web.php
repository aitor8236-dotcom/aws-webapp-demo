<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::get('/', [CustomerController::class, 'dashboard'])->name('dashboard');

Route::resource('customers', CustomerController::class);
