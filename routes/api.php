<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/profile', [AuthController::class, 'updateProfile']);

    Route::resource('customers', CustomerController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

    Route::post('/sales', [SaleController::class, 'createSale']);
    Route::get('/sales/history', [SaleController::class, 'history']);

    Route::get('/stock', [StockController::class, 'currentStock']);

    Route::get('/dashboard', [DashboardController::class, 'stats']);

    Route::get('/invoices', [InvoiceController::class, 'allInvoices']);
    Route::get('/invoice/{id}/download', [InvoiceController::class, 'downloadInvoice']);
});
