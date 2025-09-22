<?php

use App\Http\Controllers\RoleController;
use App\Http\Controllers\StockPriceController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// User Management Routes
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('users', UserController::class);
    Route::post('users/{user}/assign-role', [UserController::class, 'assignRole']);
    Route::delete('users/{user}/remove-role', [UserController::class, 'removeRole']);
});

// Role Management Routes
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('roles', RoleController::class);
    Route::get('roles/active', [RoleController::class, 'active']);
});

// Stock Price Routes
Route::apiResource('stocks', StockPriceController::class);
Route::get('stocks/symbol/{symbol}', [StockPriceController::class, 'showBySymbol']);
Route::post('stocks/bulk-update', [StockPriceController::class, 'bulkUpdate']);
Route::get('stocks/summary', [StockPriceController::class, 'summary']);
Route::get('stocks/top-gainers', [StockPriceController::class, 'topGainers']);
Route::get('stocks/top-losers', [StockPriceController::class, 'topLosers']);

// Public routes (if needed)
Route::get('roles/active', [RoleController::class, 'active']);
