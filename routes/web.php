<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HistorybController;

// =================== AUTH ===================
Route::get('/', function() { return redirect()->route('login'); });
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =================== RUTAS PROTEGIDAS ===================
Route::middleware('auth')->group(function () {
    Route::resource('catalog', CatalogController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('historyb', HistorybController::class);
    Route::resource('users', UserController::class);
});