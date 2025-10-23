<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\API\TShirtController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\Admin\AdminController; 
use App\Http\Controllers\Admin\AdminTShirtController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminOrderController;


Route::get('/', fn() => redirect('/login'));

Route::get('/register', fn() => view('auth.register'))->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.submit');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');


Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', fn($token) => view('auth.reset-password', ['token' => $token]))
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/user/dashboard', function () {
    return view('user.userdashboard');
})->name('userdashboard')->middleware('auth');

// 👨‍💼 Admin Dashboard
Route::get('/admin/dashboard', function () {
    return view('admin.admindashboard');
})->name('admin.admindashboard')->middleware('auth');


Route::get('/tshirts', [TShirtController::class, 'index'])->name('tshirts.index');
Route::get('/tshirts/{id}', [TShirtController::class, 'show'])->name('tshirts.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
  Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout'); // rename GET
});

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'processCheckout'])->name('checkout.process');
 Route::get('/orders/history', [OrderController::class, 'history'])->name('order.history');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('order.show');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.admindashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    // T-Shirt Management
    Route::get('/tshirt', [AdminTShirtController::class, 'index'])->name('admin.tshirt.index');
    Route::get('/tshirt/create', [AdminTShirtController::class, 'create'])->name('admin.tshirt.create');
    Route::post('/tshirt', [AdminTShirtController::class, 'store'])->name('admin.tshirt.store');
    Route::get('/tshirt/{id}/edit', [AdminTShirtController::class, 'edit'])->name('admin.tshirt.edit');
    Route::put('/tshirt/{id}', [AdminTShirtController::class, 'update'])->name('admin.tshirt.update');
    Route::delete('/tshirt/{id}', [AdminTShirtController::class, 'destroy'])->name('admin.tshirt.destroy');


    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/{id}/edit', [AdminCategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/categories/{id}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::put('/admin/orders/{id}', [AdminOrderController::class, 'update'])->name('admin.orders.update');

    Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('orders', AdminOrderController::class);
});
});
 