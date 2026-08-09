<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DrinkStockController as AdminDrinkStockController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Customer\OrderingController;
use App\Http\Controllers\MenuImageController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [OrderingController::class, 'createLogin'])->name('customer.login.create');
Route::get('/', [OrderingController::class, 'index'])->name('home');
Route::get('/menu', [OrderingController::class, 'menu'])->name('customer.menu');
Route::get('/menu-items/{item}/image', [MenuImageController::class, 'show'])->name('menu-items.image');
Route::get('/categories/{category}/image', [MenuImageController::class, 'showCategory'])->name('categories.image');
Route::get('/cart', [OrderingController::class, 'cartPage'])->name('customer.cart');
Route::post('/customer/login', [OrderingController::class, 'login'])->name('customer.login');
Route::post('/customer/logout', [OrderingController::class, 'logout'])->name('customer.logout');
Route::post('/cart/items/{item}', [OrderingController::class, 'addItem'])->name('customer.cart.add');
Route::delete('/cart/items/{item}', [OrderingController::class, 'removeItem'])->name('customer.cart.remove');
Route::post('/orders/confirm', [OrderingController::class, 'confirm'])->name('customer.orders.confirm');
Route::get('/orders/{order}', [OrderingController::class, 'show'])->name('customer.orders.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
    });

    Route::post('/logout', [AdminAuthController::class, 'destroy'])
        ->middleware('admin')
        ->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/feed', [AdminDashboardController::class, 'feed'])->name('feed');

        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::patch('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/items', [AdminItemController::class, 'index'])->name('items.index');
        Route::post('/items', [AdminItemController::class, 'store'])->name('items.store');
        Route::patch('/items/{item}', [AdminItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [AdminItemController::class, 'destroy'])->name('items.destroy');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/download', [AdminReportController::class, 'download'])->name('reports.download');

        Route::get('/stock', [AdminDrinkStockController::class, 'index'])->name('stock.index');
        Route::post('/stock/{item}', [AdminDrinkStockController::class, 'store'])->name('stock.store');
    });
});
