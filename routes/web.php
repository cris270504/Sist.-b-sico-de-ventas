<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//Rutas para productos
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/products',[ProductController::class,'index'])->name('products.index');
    Route::get('/products/create',[ProductController::class,'create'])->name('products.create');
    Route::get('/products/{product}',[ProductController::class,'show'])->name('products.show');
    Route::post('/products',[ProductController::class,'store'])->name('products.store');
    Route::get('/products/{product}/edit',[ProductController::class,'edit'])->name('products.edit');
    Route::put('/products/{product}',[ProductController::class,'update'])->name('products.update');
    Route::delete('/products/{product}',[ProductController::class,'destroy'])->name('products.destroy');
});

//Rutas para categoría
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/categories',[CategoryController::class,'index'])->name('categories.index');
    Route::get('/categories/create',[CategoryController::class,'create'])->name('categories.create');
    Route::get('/categories/{category}',[CategoryController::class,'show'])->name('categories.show');
    Route::post('/categories',[CategoryController::class,'store'])->name('categories.store');
    Route::get('/categories/{category}/edit',[CategoryController::class,'edit'])->name('categories.edit');
    Route::put('/categories/{category}',[CategoryController::class,'update'])->name('categories.update');
    Route::delete('/categories/{category}',[CategoryController::class,'destroy'])->name('categories.destroy');
});

//Rutas para clientes
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/customers',[CustomerController::class,'index'])->name('customers.index');
    Route::get('/customers/create',[CustomerController::class,'create'])->name('customers.create');
    Route::get('/customers/{customer}',[CustomerController::class,'show'])->name('customers.show');
    Route::post('/customers',[CustomerController::class,'store'])->name('customers.store');
    Route::get('/customers/{customer}/edit',[CustomerController::class,'edit'])->name('customers.edit');
    Route::put('/customers/{customer}',[CustomerController::class,'update'])->name('customers.update');
    Route::delete('/customers/{customer}',[CustomerController::class,'destroy'])->name('customers.destroy');
});

//Rutas para ventas
Route::middleware(['auth','verified'])->group(function () {
    Route::get('/sales',[SaleController::class,'index'])->name('sales.index');
    Route::get('/sales/create',[SaleController::class,'create'])->name('sales.create');
    Route::get('/sales/{sale}',[SaleController::class,'show'])->name('sales.show');
    Route::post('/sales',[SaleController::class,'store'])->name('sales.store');
    Route::get('/sales/{sale}/edit',[SaleController::class,'edit'])->name('sales.edit');
    Route::put('/sales/{sale}',[SaleController::class,'update'])->name('sales.update');
    Route::delete('/sales/{sale}',[SaleController::class,'destroy'])->name('sales.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
