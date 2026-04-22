<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\LoginCheck;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return view('login');
});
Route::post('login',[AdminController::class,'login']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(LoginCheck::class);

Route::get('logout',[AdminController::class,'logout'])->middleware(LoginCheck::class);

//category
Route::get('category',[CategoryController::class,'getCategories'])->middleware(LoginCheck::class);
Route::get('addcategory', function () {
    return view('addcategory');
})->middleware(LoginCheck::class);
Route::post('addcategory',[CategoryController::class,'addCategory'])->middleware(LoginCheck::class);
Route::get('deletecategory/{id}',[CategoryController::class,'deleteCategory'])->middleware(LoginCheck::class);

//product
Route::get('products',[ProductController::class,'allProducts'])->middleware(LoginCheck::class);
Route::get('addproduct', [ProductController::class,'addProduct'])->middleware(LoginCheck::class);
Route::post('addproduct', [ProductController::class,'saveProduct'])->middleware(LoginCheck::class);
Route::get('product/edit/{id}', [ProductController::class,'editProduct'])->middleware(LoginCheck::class);
Route::put('product/edit/{id}', [ProductController::class,'updateProduct'])->middleware(LoginCheck::class);

//orders
Route::get('orders',[OrderController::class,'getOrders'])->middleware(LoginCheck::class);
Route::get('orderdetails/{id}',[OrderController::class,'orderDetails'])->middleware(LoginCheck::class);

//customers
Route::get('customers',[CustomerController::class,'getCustomers'])->middleware(LoginCheck::class);