<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/invoices')->middleware('auth');

Route::redirect('/dashboard', '/invoices')
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/invoices/create', [InvoiceController::class, 'create'])
        ->name('invoices.create');
    Route::post('/invoices', [InvoiceController::class, 'store'])
        ->name('invoices.store');
    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->name('invoices.index');
    Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])
        ->whereNumber('invoice')
        ->name('invoices.edit');
    Route::patch('/invoices/{invoice}', [InvoiceController::class, 'update'])
        ->whereNumber('invoice')
        ->name('invoices.update');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])
        ->whereNumber('invoice')
        ->name('invoices.show');
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])
        ->whereNumber('invoice')
        ->name('invoices.destroy');

    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])
        ->whereNumber('customer')
        ->name('customers.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
