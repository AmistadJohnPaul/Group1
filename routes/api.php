<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TShirtController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| This file is used for routes that will be accessed by React.js (frontend)
| via API requests (axios). These are all JSON-based routes.
|--------------------------------------------------------------------------
*/

Route::get('/users', [UserController::class, 'index']);

Route::get('/users', function() {
    return response()->json(User::all());
});
// 🧭 Default route to test if API is working
Route::get('/test', function () {
    return response()->json(['message' => 'API is working fine! ✅']);
});


// 🧍‍♂️ PUBLIC ROUTES (No authentication required)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->put('/user/password', [AuthController::class, 'updatePassword']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

Route::get('/tshirts', [TShirtController::class, 'index']); // View all T-shirts
Route::get('/tshirts/{id}', [TShirtController::class, 'show']); // View one T-shirt


// 🔐 PROTECTED ROUTES (Require user to be logged in)
Route::middleware('auth:sanctum')->group(function () {

    // 🧍‍♂️ USER ACTIONS
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/orders', [OrderController::class, 'store']); // Place an order
    Route::get('/orders', [OrderController::class, 'index']); // View user's orders
    Route::get('/orders/{id}', [OrderController::class, 'show']); // View single order details

    // 💳 PAYMENT ROUTES
    Route::post('/payments', [PaymentController::class, 'store']);
    Route::get('/payments', [PaymentController::class, 'index']);
});


// 👑 ADMIN ROUTES (Require admin privileges)


    // 📦 Manage T-Shirts
    Route::post('/tshirts', [TShirtController::class, 'store']);
    Route::put('/tshirts/{id}', [TShirtController::class, 'update']);
    Route::delete('/tshirts/{id}', [TShirtController::class, 'destroy']);

    // 🧾 Admin Dashboard Data
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/orders', [AdminController::class, 'orders']);
    Route::get('/admin/users', [AdminController::class, 'users']);

