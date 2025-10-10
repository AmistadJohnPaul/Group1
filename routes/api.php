<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TShirtController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\PaymentController;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/tshirts',[TShirtController::class,'index']);
Route::get('/tshirts/{id}',[TShirtController::class,'show']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);
    Route::get('/me',[AuthController::class,'me']);

    // Orders & payments
    Route::post('/orders',[OrderController::class,'store']);
    Route::get('/orders',[OrderController::class,'index']);
    Route::get('/orders/{id}',[OrderController::class,'show']);
    Route::put('/orders/{id}',[OrderController::class,'update']);

    Route::post('/payments',[PaymentController::class,'store']);
    Route::get('/payments/{orderId}',[PaymentController::class,'show']);
    Route::put('/payments/{id}',[PaymentController::class,'update']);

    // Admin only tshirt management
    Route::middleware('admin')->group(function(){
        Route::post('/tshirts',[TShirtController::class,'store']);
        Route::put('/tshirts/{id}',[TShirtController::class,'update']);
        Route::delete('/tshirts/{id}',[TShirtController::class,'destroy']);
    });
});
