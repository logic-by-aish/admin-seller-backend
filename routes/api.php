<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\SellerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('admin/register', [AuthController::class, 'register']);
Route::post('admin/login', [AuthController::class, 'login']);
Route::post('seller/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('admin/sellers', [SellerController::class, 'store']);
    Route::get('admin/sellers', [SellerController::class, 'index']);

    Route::post('seller/products', [ProductController::class, 'store']);
    Route::get('seller/products', [ProductController::class, 'index']);
    Route::delete('seller/products/{product}', [ProductController::class, 'destroy']);
    Route::get('seller/products/{product}/pdf', [ProductController::class, 'downloadPdf']);
});