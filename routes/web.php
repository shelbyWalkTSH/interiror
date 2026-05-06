<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InteriorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// главная
Route::get('/', [InteriorController::class, 'index']);

// авторизация
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// защищённые
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/interior/{id}', [InteriorController::class, 'show']);

    Route::post('/cart/add/{id}', [InteriorController::class, 'addToCart']);
    Route::get('/cart', [InteriorController::class, 'cart']);

    // админка
    Route::get('/admin', [AdminController::class, 'index']);
    Route::get('/admin/create', [AdminController::class, 'create']);
    Route::post('/admin/store', [AdminController::class, 'store']);
    Route::post('/admin/delete/{id}', [AdminController::class, 'delete']);
    Route::get('/admin/edit/{id}', [AdminController::class, 'edit']);
    Route::post('/admin/update/{id}', [AdminController::class, 'update']);
    Route::post('/cart/add/{id}', [InteriorController::class, 'addToCart']);
    Route::get('/cart', [InteriorController::class, 'cart']);
});