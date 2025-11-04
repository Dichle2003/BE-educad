<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
Route::apiResource('users', UserController::class);
Route::post('/login', [UserController::class, 'login']);
Route::get('/product', [ProductController::class, 'index']);
Route::get('/menu', [ProductController::class, 'menu']);
Route::get('/course', [ProductController::class, 'course']);
route::get('/intructor', [ProductController::class, 'intructor']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/blog',[BlogController::class, 'index']);
Route::get('/blog/{id}', [BlogController::class, 'show']);
Route::post('/message', [MessageController::class, 'store']);
