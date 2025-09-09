<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\CategoryController;


// Public routes
Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Shop landing page (your main shop.index)
Route::get('/shop', [ProductCatalogController::class, 'index'])->name('shop.index');

// Category page with sidebar + products filter
Route::get('/shop/categories', [ProductCatalogController::class, 'categories'])->name('shop.categories');

// Category filter page
Route::get('/shop/category/{category}', [ProductCatalogController::class, 'category'])->name('shop.category');

// Single product page
Route::get('/shop/product/{product}', [ProductCatalogController::class, 'show'])->name('shop.show');



    // User Cart routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
// Protected routes: Only accessible if logged in
Route::middleware('auth')->group(function () {
    // Checkout routes
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // User orders (order history)
    Route::get('/orders/user', [OrderController::class, 'userOrders'])->name('orders.user');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    // Logout route
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});

// Admin routes (only accessible by admin users)
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
Route::resource('admin/categories', CategoryController::class);
    // Admin product management
    Route::resource('products', ProductController::class);

    // Admin orders management
    // Admin orders management
Route::get('orders', [OrderController::class, 'index'])->name('admin.orders.index');

// Update order status
Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');

// Trash management
    Route::get('admin/products/trash', [ProductController::class, 'trash'])->name('products.trash');
    Route::post('admin/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    Route::delete('admin/products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete');

});
