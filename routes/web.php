<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

// NOTE: '/', '/products', '/categories', '/checkout' used to be rendered by
// HomeController/ProductController/CategoryController/CheckoutController via
// Blade. That storefront UI is now the React app in resources/js — see the
// Route::fallback(...) at the bottom of this file, which serves the single
// `store` Blade shell and lets React Router take over client-side routing.

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/ai', [\App\Http\Controllers\AiController::class, 'page'])->name('ai.page');
Route::post('/ai/chat', [\App\Http\Controllers\AiController::class, 'chat'])->name('ai.chat');

Route::post('/prescriptions', [\App\Http\Controllers\PrescriptionController::class, 'store'])->name('prescriptions.store');

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ───────── React Storefront API (JSON, session-based, CSRF-exempt) ─────────
Route::prefix('api')->group(function () {
    Route::get('/home', [\App\Http\Controllers\Api\StoreApiController::class, 'home']);
    Route::get('/products', [\App\Http\Controllers\Api\StoreApiController::class, 'products']);
    Route::get('/categories', [\App\Http\Controllers\Api\StoreApiController::class, 'categories']);
    Route::get('/me', [\App\Http\Controllers\Api\StoreApiController::class, 'me']);

    Route::get('/cart', [\App\Http\Controllers\Api\StoreApiController::class, 'cart']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::post('/cart/update', [CartController::class, 'update']);
    Route::post('/cart/remove', [CartController::class, 'remove']);
    Route::post('/cart/clear', [CartController::class, 'clear']);

    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::post('/prescriptions', [\App\Http\Controllers\PrescriptionController::class, 'store']);
    Route::post('/ai/chat', [\App\Http\Controllers\AiController::class, 'chat']);

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// ───────── Admin Panel ─────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Admin\AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Admin\AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [\App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/medicines', [\App\Http\Controllers\Admin\AdminController::class, 'medicinesIndex'])->name('medicines.index');
        Route::get('/medicines/create', [\App\Http\Controllers\Admin\AdminController::class, 'medicineCreate'])->name('medicines.create');
        Route::post('/medicines', [\App\Http\Controllers\Admin\AdminController::class, 'medicineStore'])->name('medicines.store');
        Route::get('/medicines/{id}/edit', [\App\Http\Controllers\Admin\AdminController::class, 'medicineEdit'])->name('medicines.edit');
        Route::put('/medicines/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'medicineUpdate'])->name('medicines.update');
        Route::delete('/medicines/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'medicineDestroy'])->name('medicines.destroy');

        Route::get('/orders', [\App\Http\Controllers\Admin\AdminController::class, 'ordersIndex'])->name('orders.index');
        Route::get('/orders/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'orderShow'])->name('orders.show');
        Route::post('/orders/{id}/status', [\App\Http\Controllers\Admin\AdminController::class, 'orderUpdateStatus'])->name('orders.status');

        Route::get('/users', [\App\Http\Controllers\Admin\AdminController::class, 'usersIndex'])->name('users.index');
        Route::delete('/users/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'userDestroy'])->name('users.destroy');

        Route::get('/inventory', [\App\Http\Controllers\Admin\AdminController::class, 'inventory'])->name('inventory.index');
        Route::get('/prescriptions', [\App\Http\Controllers\Admin\PrescriptionAdminController::class, 'index'])->name('prescriptions.index');
        Route::post('/prescriptions/{id}/status', [\App\Http\Controllers\Admin\PrescriptionAdminController::class, 'updateStatus'])->name('prescriptions.status');

        Route::get('/delivery', [\App\Http\Controllers\Admin\DeliveryController::class, 'index'])->name('delivery.index');
        Route::post('/delivery', [\App\Http\Controllers\Admin\DeliveryController::class, 'store'])->name('delivery.store');
        Route::put('/delivery/{id}', [\App\Http\Controllers\Admin\DeliveryController::class, 'update'])->name('delivery.update');
        Route::delete('/delivery/{id}', [\App\Http\Controllers\Admin\DeliveryController::class, 'destroy'])->name('delivery.destroy');
        Route::post('/delivery/assign/{orderId}', [\App\Http\Controllers\Admin\DeliveryController::class, 'assign'])->name('delivery.assign');

        Route::get('/sales', [\App\Http\Controllers\Admin\SalesController::class, 'index'])->name('sales.index');

        Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    });
});

// ───────── React Storefront (SPA shell) ─────────
// Anything that isn't /api/*, /admin/*, or an already-defined route (like
// /ai) falls through to here and gets the same Blade shell. React Router
// (BrowserRouter) then renders the right page client-side based on the URL.
// ───────── React Storefront (SPA shell) ─────────
Route::view('/', 'store')->name('home');

Route::fallback(function () {
    return view('store');
});
