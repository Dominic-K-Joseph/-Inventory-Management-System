<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\WarehouseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public Route
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware(['auth:sanctum', 'log.request'])->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/stock', [StockController::class, 'store']);
    Route::get('/warehouses/{id}/report', [WarehouseController::class, 'report']);

    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    Route::delete('/warehouses/{id}', [WarehouseController::class, 'destroy']);
    Route::delete('/stock/{id}', [StockController::class, 'destroy']);
});