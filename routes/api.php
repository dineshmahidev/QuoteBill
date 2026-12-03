<?php

use App\Http\Controllers\Api\BillController;
use App\Http\Controllers\Api\QuotationController;
use App\Http\Controllers\Api\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok']));

Route::get('/quotations', [QuotationController::class, 'index']);
Route::post('/quotations', [QuotationController::class, 'store']);
Route::put('/quotations/{code}', [QuotationController::class, 'update']);
Route::delete('/quotations/{code}', [QuotationController::class, 'destroy']);

Route::get('/bills', [BillController::class, 'index']);
Route::post('/bills', [BillController::class, 'store']);
Route::put('/bills/{code}', [BillController::class, 'update']);
Route::delete('/bills/{code}', [BillController::class, 'destroy']);

Route::get('/settings', [SettingController::class, 'show']);
Route::put('/settings', [SettingController::class, 'update']);

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);

use App\Http\Controllers\Api\ProductController;

Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);

Route::get('/quotations-trash', [QuotationController::class, 'trashed']);
Route::post('/quotations/{code}/restore', [QuotationController::class, 'restore']);
Route::delete('/quotations/{code}/force', [QuotationController::class, 'forceDestroy']);

Route::get('/bills-trash', [BillController::class, 'trashed']);
Route::post('/bills/{code}/restore', [BillController::class, 'restore']);
Route::delete('/bills/{code}/force', [BillController::class, 'forceDestroy']);
