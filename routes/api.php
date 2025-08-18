<?php

use App\Http\Controllers\product\BrandController;
use App\Http\Controllers\Product\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('categories', CategoryController::class)->only(['index', 'store', 'edit', 'destroy']);
Route::apiResource('brands', BrandController::class)->only(['index', 'store', 'edit', 'destroy']);