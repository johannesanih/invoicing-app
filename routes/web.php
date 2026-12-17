<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;    
use App\Http\Controllers\DashboardController;     

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::resource('customers', CustomerController::class)
    ->except(['show'])
    ->middleware('auth');

Route::resource('invoices', InvoiceController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->middleware('auth');
Route::patch('invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])
    ->middleware('auth')
    ->name('invoices.status');

Route::post('invoices/{invoice}/payments', [PaymentController::class, 'store'])
    ->middleware('auth')
    ->name('invoices.payments.store');           

Route::get('/', function () {
    return view('welcome');
});
