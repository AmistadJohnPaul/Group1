<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TShirtController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;

// 🏠 Default route — can be your welcome page
Route::get('/', function () {
    return view('admin.dashboard');
});

// 🧑‍💼 Admin login page (Blade)
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('tshirts', TShirtController::class);
});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Other admin routes
    Route::resource('orders', OrderController::class);
});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Other admin routes
    Route::resource('payments', PaymentController::class);
});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Other admin routes
    Route::resource('users', UserController::class);
});
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // T-Shirt Management
    Route::get('/tshirts', [TShirtController::class, 'adminIndex'])->name('admin.tshirts');
    Route::get('/tshirts/create', [TShirtController::class, 'create'])->name('admin.tshirts.create');
    Route::post('/tshirts', [TShirtController::class, 'store'])->name('admin.tshirts.store');
    Route::get('/tshirts/{id}/edit', [TShirtController::class, 'edit'])->name('admin.tshirts.edit');
    Route::put('/tshirts/{id}', [TShirtController::class, 'update'])->name('admin.tshirts.update');
    Route::delete('/tshirts/{id}', [TShirtController::class, 'destroy'])->name('admin.tshirts.destroy');

    // Orders Management
    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('admin.orders');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.update');
