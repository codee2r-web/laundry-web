<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OrderController;

// =================== AUTH ===================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// =================== DASHBOARD ===================
Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware('role:admin');

Route::get('/karyawan', function () {
    return view('karyawan.dashboard');
})->middleware('role:karyawan');

// =================== LANDING & TRACKING ===================
Route::get('/', function () {
    return view('landing');
});

Route::get('/tracking', [OrderController::class, 'tracking'])->name('orders.tracking');

// =================== CRUD SERVICES & ORDERS ===================
// Services hanya untuk admin
Route::middleware(['role:admin'])->group(function () {
    Route::resource('services', ServiceController::class);
});

// Orders bisa untuk admin & karyawan
Route::middleware(['role:admin,karyawan'])->group(function () {
    Route::resource('orders', OrderController::class);
});
    
