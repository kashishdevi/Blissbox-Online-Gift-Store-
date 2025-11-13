<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Test route to check session
Route::get('/test-session', function() {
    $cart = session('cart', []);
    $wishlist = session('wishlist', []);
    
    return response()->json([
        'cart' => $cart,
        'wishlist' => $wishlist,
        'cart_count' => array_sum(array_column($cart, 'quantity')),
        'wishlist_count' => count($wishlist)
    ]);
});

// Page routes (static pages)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Product routes (all product-related functionality)
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/category/{category}', [ProductController::class, 'category'])->name('category');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/search', [ProductController::class, 'search'])->name('search'); // Fixed: changed index to search

// Specific category routes - FIXED: Using ProductController instead of PageController
Route::get('/for-him', [ProductController::class, 'forHim'])->name('for.him');
Route::get('/for-her', [ProductController::class, 'forHer'])->name('for.her');
Route::get('/birthday', [ProductController::class, 'birthday'])->name('birthday');
Route::get('/anniversary', [ProductController::class, 'anniversary'])->name('anniversary');
Route::get('/corporate', [ProductController::class, 'corporate'])->name('corporate');

// Featured and popular products
Route::get('/featured', [ProductController::class, 'featured'])->name('featured');
Route::get('/popular', [ProductController::class, 'popular'])->name('popular');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
// REMOVED: Route::get('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add.get'); // Duplicate route
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/cart/process-checkout', [CartController::class, 'processCheckout'])->name('cart.processCheckout');
Route::get('/checkout/success', [CartController::class, 'checkoutSuccess'])->name('checkout.success');

// Wishlist routes
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/add/{productId}', [WishlistController::class, 'add'])->name('wishlist.add');
// REMOVED: Route::get('/wishlist/add/{productId}', [WishlistController::class, 'add'])->name('wishlist.add.get'); // Duplicate route
Route::post('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
Route::post('/wishlist/move-to-cart/{id}', [WishlistController::class, 'moveToCart'])->name('wishlist.moveToCart');

// Profile routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // E-commerce specific profile routes
    Route::get('/profile/orders', [ProfileController::class, 'orders'])->name('profile.orders');
    // REMOVED: Route::get('/profile/wishlist', [ProfileController::class, 'wishlist'])->name('profile.wishlist'); // Conflict with main wishlist route
    Route::get('/profile/addresses', [ProfileController::class, 'addresses'])->name('profile.addresses');
    Route::patch('/profile/newsletter', [ProfileController::class, 'updateNewsletter'])->name('profile.newsletter');
    Route::patch('/profile/shipping-address', [ProfileController::class, 'updateShippingAddress'])->name('profile.shipping-address');
    Route::patch('/profile/billing-address', [ProfileController::class, 'updateBillingAddress'])->name('profile.billing-address');
});

// Auth routes
require __DIR__.'/auth.php';