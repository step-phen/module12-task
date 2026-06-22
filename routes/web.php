<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');
 
Route::post('/products/import', [ProductController::class, 'import'])
    ->name('products.import');
 
Route::get('/products/export', [ProductController::class, 'export'])
    ->name('products.export');
 