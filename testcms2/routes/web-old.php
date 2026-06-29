<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PageSectionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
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



// Route::get('/product/all', [ProductController::class, 'all'])->name('all');

Route::prefix('product')->group(function() {
    Route::get('/all', [ProductController::class, 'all'])->name('allproduct');

    // Route::get('/cart', function() {
    //     return view('cart.list');
    // })->name('cart');

    Route::get('/item', function() {
        return view('product.item');
    })->name('item');
});


// Route::get('/bloog', function () {
//     return view('blog.list');
// })->name('blog');

Route::prefix('blog')->group(function() {
    Route::get('/list', function() {
        return view('blog.list');
    })->name('blog.list');

    Route::get('/item', function() {
        return view('blog.item');
    })->name('blog.item');
});

Route::middleware(['auth', 'admin'])->group(function () {

    // DASHBOARD
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    // PRODUCTS
    Route::get('/admin/products', [AdminController::class, 'index'])
        ->name('admin.products');

    Route::get('/admin/contents/addProduct', [ProductController::class, 'create'])
        ->name('addproduct');

    Route::post('/admin/contents/addProduct', [ProductController::class, 'store'])
        ->name('addproduct.store');

    Route::get('/admin/contents/{id}/edit', [ProductController::class, 'edit'])
        ->name('product.edit');

    Route::put('/admin/contents/{id}/edit', [ProductController::class, 'update'])
        ->name('product.update');

    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy'])
        ->name('admin.products.destroy');

    // USERS
    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users');

    // CMS
    Route::prefix('admin/dashboard/pages')->group(function () {

        Route::get('/{page}', [PageController::class, 'edit'])
            ->where('page', '[a-zA-Z0-9_-]+')
            ->name('admin.pages.edit');

        Route::post('/{page}/{key}', [PageController::class, 'update'])
        ->name('admin.pages.update');

        // Route::post('{page}/sections', [PageSectionController::class, 'create'])
        // ->name('admin.section.create');

        // Route::post('/admin/sections', [PageSectionController::class, 'store'])
        // ->name('admin.sections.store');

        // Route::get('/admin/pages/{page:slug}', [PageController::class, 'show'])
        // ->name('admin.pages.show');

        // Route::get('/admin/pages/{page:slug}', [PageController::class, 'dashboard'])
        // ->name('admin.pages.dashboard');

        // Add section
        Route::post('/{page:slug}/sections', [PageController::class, 'store'])
        ->name('sections.store');
        });

        Route::get('/dashboard/pages/{page:slug}', [PageController::class, 'edit'])
        ->name('admin.pages.edit');

    
    // Route::get('{page:slug}', [PageSectionController::class, 'edit']);

    

    // Route::get('/pages/{page:slug}', [PageController::class, 'show']);

});



Route::middleware(['auth'])->group(function () {

    // Route::get('/cart', function() {
    //     return view('cart.list');
    // })->name('cart');

    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::get('/cart', [CartController::class, 'list'])->name('cart');
        Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::post('/update', [CartController::class, 'update']);
        Route::delete('/{id}', [CartController::class, 'remove'])->name('cart.remove');
        // Route::delete('/remove/{id}', [CartController::class, 'remove']);
        Route::post('/update', [CartController::class, 'update']);
    });

    Route::prefix('orders')->group(function () {
        Route::post('/checkout', [OrderController::class, 'checkout']);
        Route::get('/', [OrderController::class, 'index']);
        Route::get('/{id}', [OrderController::class, 'show']);
    });
});

// Route::post('/cart/add/{id}', [CartController::class, 'add'])
//     ->name('cart.add');

// Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

Route::get('/products', [ProductController::class, 'allProduct'])->name('product.allProduct');

Route::post('/products', [ProductController::class, 'store'])->name('allproduct');

Route::get('/product/item/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/', [ProductController::class, 'index'])->name('home');

Route::resource('products', ProductController::class)->only(['index']);

// Route::get('/{page:slug}', [PageController::class, 'show'])
//     ->name('pages.show');
// Route::get('/{page:slug}', [PageController::class, 'show']);
// Route::get('/{page:slug}', [PageController::class, 'show'])
//     ->name('pages.show');
// Sections for dynamic content
// Route::get('/cms/pages/home', [PageSectionController::class, 'home']);
// Route::post('/cms/pages/home', [PageSectionController::class, 'updateHome']);
// Route::get('/sections/{page}', [AdminController::class, 'getSections'])->name('sections.get');
// Route::post('/sections/{page}', [AdminController::class, 'updateSections'])->name('sections.update');