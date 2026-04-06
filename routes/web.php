<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\CarController;

use App\Http\Controllers\FoodController;

Route::get('/', [FoodController::class, 'index']);
Route::get('/food', [FoodController::class, 'index'])->name('food.index');
Route::get('/food/create', [FoodController::class, 'create'])->name('food.create');
Route::post('/food', [FoodController::class, 'store'])->name('food.store');
Route::get('/food/{id}', [FoodController::class, 'show'])->name('food.show');

Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::resource('cars', CarController::class)->except(['index']);
Route::get('/calculator', [CalculatorController::class, 'index']);
Route::post('/calculate', [CalculatorController::class, 'calculate'])->name('calculate');
