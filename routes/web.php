<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome'); });

Route::middleware('guest')->group(function(){
    Route::view('/signup','signup');
    Route::view('/login','login');
    Route::post('/signup',[AuthController::class,'signup']);
    Route::post('/login',[AuthController::class,'login']);
});

Route::post('/logout',[AuthController::class,'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/products',          [ProductController::class,'index']);
    Route::get('/products/create',   [ProductController::class,'create']);
    Route::post('/products',         [ProductController::class,'store']);
    Route::get('/order/{id}',        [OrderController::class,'showOrder']);
    Route::post('/place-order',      [OrderController::class,'placeOrder']);
    Route::get('/orders',            [OrderController::class,'myOrders']);
});
