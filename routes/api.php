<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('login', [App\Http\Controllers\Api\Auth\LoginController::class, 'login']);
Route::post('logout', [App\Http\Controllers\Api\Auth\LoginController::class, 'logout']);

Route::middleware(['auth:sanctum', 'store.throttle'])->group(function () {
    Route::resource('tasks', \App\Http\Controllers\Api\TaskController::class);
});

