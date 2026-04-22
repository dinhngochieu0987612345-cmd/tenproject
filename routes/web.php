<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\CarController;

use App\Http\Controllers\FoodController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;

Route::get('/', [FoodController::class, 'index']);
Route::get('/food', [FoodController::class, 'index'])->name('food.index');
Route::get('/food/create', [FoodController::class, 'create'])->name('food.create');
Route::post('/food', [FoodController::class, 'store'])->name('food.store');
Route::get('/food/{id}', [FoodController::class, 'show'])->name('food.show');

Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::resource('cars', CarController::class)->except(['index']);
Route::get('/calculator', [CalculatorController::class, 'index']);
Route::post('/calculate', [CalculatorController::class, 'calculate'])->name('calculate');

Route::get('/index', [PageController::class, 'getIndex'])->name('home');
Route::get('/product-detail/{id}', [PageController::class, 'getProduct'])->name('product');
Route::get('/checkout-page', [App\Http\Controllers\CartController::class, 'getCheckout'])->name('checkout');
Route::post('/checkout-page', [App\Http\Controllers\CartController::class, 'postCheckout'])->name('postCheckout');
Route::get('/shopping-cart', [App\Http\Controllers\CartController::class, 'getCart'])->name('shopping_cart');

Route::get('/add-to-cart/{id}', [App\Http\Controllers\CartController::class, 'getAddToCart'])->name('add_to_cart');
Route::get('/del-cart/{id}', [App\Http\Controllers\CartController::class, 'getDelItemCart'])->name('del_cart');

Route::get('/dang-nhap', [PageController::class, 'getLogin'])->name('login');
Route::post('/dang-nhap', [PageController::class, 'postLogin'])->name('postlogin');
Route::get('/dang-ki', [PageController::class, 'getSignin'])->name('signin');
Route::post('/dang-ki', [PageController::class, 'postSignin'])->name('postsignin');
Route::get('/dang-xuat', [PageController::class, 'postLogout'])->name('logout');
Route::get('/search', [PageController::class, 'getSearch'])->name('search');

Route::group(['prefix' => 'admin', 'middleware' => ['admin']], function () {
    Route::get('/index', [AdminController::class, 'getIndex'])->name('admin_index');
    
    // Product
    Route::get('/delete-product/{id}', [AdminController::class, 'getDeleteProduct'])->name('admin_delete_product');
    
    // User
    Route::get('/list-user', [AdminController::class, 'getListUser'])->name('admin_list_user');
    Route::get('/delete-user/{id}', [AdminController::class, 'getDeleteUser'])->name('admin_delete_user');
    
    // Product Type
    Route::get('/list-type', [AdminController::class, 'getListType'])->name('admin_list_type');
    Route::get('/delete-type/{id}', [AdminController::class, 'getDeleteType'])->name('admin_delete_type');
    
    // Bill
    Route::get('/list-bill', [AdminController::class, 'getListBill'])->name('admin_list_bill');
    Route::get('/delete-bill/{id}', [AdminController::class, 'getDeleteBill'])->name('admin_delete_bill');
});
