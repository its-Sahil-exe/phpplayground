<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;


Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/login', [HomeController::class, 'login'])->name('login');
Route::post('/login', [HomeController::class, 'loginpost'])->name('login');
Route::post('/logout', [HomeController::class, 'logout'])->name('logout');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/homePage',[Homecontroller::class,'homePage'])->name('homePage');
Route::get('/Layout',[Homecontroller::class,'Layout'])->name('Layout');
Route::get('/getCategoryMenu', [ProductController::class, 'getCategoryMenu'])->name('getCategoryMenu');
Route::get('/viewcategory/{p_id}', [ProductController::class, 'viewcategory'])->name('viewcategory');
Route::get('/allProducts', [ProductController::class, 'allProducts'])->name('allProducts');

Route::middleware('auth')->group(function () {

    Route::get('/account', function () {
        return view('account');
    })->name('account');

    Route::get('/orders', function () {
        return view('orders.index');
    })->name('orders.index');

    Route::get('/dashboard',[HomeController::class,'dashboard'])->name('dashboard');
    
    Route::get('/category', [ProductController::class, 'category'])->name('category');
    Route::post('/addcategory', [ProductController::class, 'addcategory'])->name('addcategory');
    Route::get('/editcategory/{p_id}',[ProductController::class, 'editcategory'])->name('editcategory');
    Route::post('/updatecategory', [ProductController::class, 'updatecategory'])->name('updatecategory');
    Route::delete('/deletecategory/{id}', [ProductController::class, 'delete'])->name('deletecategory');
    Route::get('/product', [ProductController::class, 'product'])->name('product');
    Route::post('/addproduct', [ProductController::class, 'addProduct'])->name('addproduct');
    Route::get('/editProduct/{id}',[ProductController::class, 'editProduct'])->name('editProduct');
    Route::post('/updateProduct', [ProductController::class, 'updateProduct'])->name('updateProduct');
    Route::delete('/deleteProduct/{id}', [ProductController::class, 'deleteProduct'])->name('deleteProduct');

    
    

    // Route::get('/category/{category}', function ($category) {
    //     return view('category', compact('category'));
    // })->name('category');
});