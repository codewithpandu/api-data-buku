<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('books', [App\Http\Controllers\api\BookController::class, 'index']);
Route::post('books', [App\Http\Controllers\api\BookController::class, 'store']);
Route::get('books/{id}', [App\Http\Controllers\api\BookController::class, 'show']);
Route::put('books/{id}', [App\Http\Controllers\api\BookController::class, 'update']);
Route::delete('books/{id}', [App\Http\Controllers\api\BookController::class, 'destroy']);

Route::get('categories', [App\Http\Controllers\api\CategoryController::class, 'index']);
Route::post('categories', [App\Http\Controllers\api\CategoryController::class, 'store']);
Route::get('categories/{id}', [App\Http\Controllers\api\CategoryController::class, 'show']);
Route::put('categories/{id}', [App\Http\Controllers\api\CategoryController::class, 'update']);
Route::delete('categories/{id}', [App\Http\Controllers\api\CategoryController::class, 'destroy']);

Route::get('locations', [App\Http\Controllers\api\LocationController::class, 'index']);
Route::post('locations', [App\Http\Controllers\api\LocationController::class, 'store']);
Route::get('locations/{id}', [App\Http\Controllers\api\LocationController::class, 'show']);
Route::put('locations/{id}', [App\Http\Controllers\api\LocationController::class, 'update']);
Route::delete('locations/{id}', [App\Http\Controllers\api\LocationController::class, 'destroy']);
