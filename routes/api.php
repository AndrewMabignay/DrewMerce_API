<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('users', UserController::class)->only(['index', 'edit', 'store', 'destroy']);
Route::post('/users/{encryptedId}', [UserController::class, 'toggleStatus'])->name('user.toggleStatus');