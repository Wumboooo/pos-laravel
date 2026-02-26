<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('pos.index');
});

/* ==========================
   CATEGORY
========================== */
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

/* ==========================
   CUSTOMER
========================== */
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

/* ==========================
   PRODUCT
========================== */
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::resource('products', ProductController::class);
Route::put('/products/{product}/stock', 
    [ProductController::class, 'updateStock']
)->name('products.updateStock');


/* ==========================
   TRANSACTION (POS)
========================== */
Route::get('/pos', [TransactionController::class, 'create'])->name('pos.index');
Route::post('/pos', [TransactionController::class, 'store'])->name('pos.store');

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.history');
Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
