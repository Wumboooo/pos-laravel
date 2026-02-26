<?php

use App\Http\Controllers\Api\ProductApiController;
use App\Models\Product; // Pastikan Model Product sudah diimport!
use Illuminate\Support\Facades\Route;

// Endpoint: /api/products
Route::get('/products', [ProductApiController::class, 'index']);
Route::post('/products', [ProductApiController::class, 'store']);
Route::get('/products/{id}', [ProductApiController::class, 'show']);
Route::put('/products/{id}', [ProductApiController::class, 'updateStock']);