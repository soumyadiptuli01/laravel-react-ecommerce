<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductApiController;
use App\Http\Controllers\ItemApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/v1/getcategories',[ProductApiController::class,'getCategory']);
Route::get('/v1/category/{id}',[ProductApiController::class,'getProductsOfCategory']);
Route::get('/v1/getproducts',[ProductApiController::class,'getProducts']);
Route::get('/v1/product/{id}',[ProductApiController::class,'getProduct']);
Route::post('/v1/addorder',[ProductApiController::class,'saveOrder']);
Route::get('/v1/getorder/{data}',[ProductApiController::class,'getOrderDetails']);
Route::get('/v1/getorders',[ProductApiController::class,'getOrders']);
Route::get('/v1/getorderemail/{data}',[ProductApiController::class,'getOrderDetailsByEmail']);
Route::post('/v1/register',[ProductApiController::class,'signup']);
Route::post('/v1/login',[ProductApiController::class,'login']);
Route::get('/v1/logout',[ProductApiController::class,'logout'])->middleware('auth:sanctum');
Route::get('/v1/getuser/{id}',[ProductApiController::class,'getUserDetails']);
Route::put('/v1/updateuser/{id}',[ProductApiController::class,'updateUser']);
Route::get('/v1/getuserorder/{id}',[ProductApiController::class,'getUserOrder']);

Route::get("/v1/getitems",[ItemApiController::class,"getItems"]);
Route::post("/v1/additem",[ItemApiController::class,"addItem"]);
Route::get("/v1/getitem/{id}",[ItemApiController::class,"getItem"]);
Route::put("/v1/updateitem/{id}",[ItemApiController::class,"updateItem"]);
Route::delete("/v1/deleteitem/{id}",[ItemApiController::class,"deleteItem"]);