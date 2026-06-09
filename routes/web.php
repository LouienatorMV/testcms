<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
// use App\Models\Product;
use Illuminate\Support\Facades\Route;




Route::get('product', function () {
    return view('product.product');
});

Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

Route::post('/register', [UserController::class, 'register']);
Route::get('/register', function () {
    return view('user.register');
})->name('register');

Route::get('/product/all', [ProductController::class, 'index']);

Route::prefix('product')->group(function() {
    Route::get('/all', function() {
        return view('product.allProduct');
    })->name('allproduct');

    Route::get('/cart', function() {
        return view('product.cart');
    })->name('cart');

    // Route::get('/add', function() {
    //     $products = App\Models\Product::all();

    //     return view('product.addProduct', compact('products'));
    // })->name('add');

    Route::get('/item', function() {
        return view('product.item');
    })->name('item');
});

Route::middleware(['auth', 'admin'])->group(function () {

    // DASHBOARD (ONLY ONCE)
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    // PRODUCTS
    Route::get('/admin/products', [AdminController::class, 'index']);

    // CREATE FORM
    Route::get('/admin/contents/addProduct', [AdminController::class, 'create'])
        ->name('addproduct');

    // STORE PRODUCT (ONLY ONE)
    Route::post('/admin/contents/addProduct', [AdminController::class, 'store'])
        ->name('addproduct.store');

    // EDIT
    Route::get('/admin/contents/{id}/edit', [AdminController::class, 'edit'])
        ->name('product.edit');

    Route::put('/admin/contents/{id}/edit', [AdminController::class, 'update'])
        ->name('product.update');

    // DELETE
    Route::delete('/admin/products/{product}', [AdminController::class, 'destroy'])->name('products.destroy');

    // USERS
    Route::get('/admin/users', [UserController::class, 'login']);
 
});

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

Route::get('/products', [ProductController::class, 'allProduct'])->name('product.allProduct');

Route::post('/products', [ProductController::class, 'store'])->name('allproduct');

Route::get('/product/item/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/', [ProductController::class, 'index'])->name('home');

Route::resource('products', ProductController::class)->only(['index']);