<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleDetailController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login.form');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('login', [AuthController::class, 'login'])->name('login.form');
Route::post('login', [AuthController::class, 'processLogin'])->name('login.process');


Route::middleware('web')->group(function () {

    // dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // logout harus login
    Route::post('logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | ADMIN AREA
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->group(function () {

    // USERS
    Route::resource('users', UserController::class);

    // ROLES
    Route::resource('roles', RoleController::class);

    // CATEGORIES
    Route::resource('categories', CategoryController::class);

    // PRODUCTS
    Route::resource('products', ProductController::class)
        ->except(['show']); // ✅ FIX UTAMA

    // STOCK MANAGEMENT
    Route::post('products/{id}/reduce-stock', [ProductController::class, 'reduceStock'])
        ->name('products.reduceStock');

    Route::post('products/{id}/add-stock', [ProductController::class, 'addStock'])
        ->name('products.addStock');

    Route::get('products/report', [ProductController::class, 'report'])
        ->name('products.report');

    // CUSTOMERS
    Route::resource('customers', CustomerController::class);

    Route::get('sales/report', [SaleController::class, 'report'])
        ->name('sales.report');

    // SALES CRUD
    Route::resource('sales', SaleController::class);

    Route::resource('sale-details', SaleDetailController::class);
    });


});