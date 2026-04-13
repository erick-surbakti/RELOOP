<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\SellerOrderController;
use App\Models\Product;
use App\Http\Controllers\CheckoutController;   // ← ADD THIS LINE

Route::middleware('auth')->group(function () {

    // Profile Routes (Required by your navigation dropdown)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard & Home
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // Your Seller Orders Route
    Route::get('/pesanan-saya', [SellerOrderController::class, 'index'])
         ->name('seller.orders');

    // Product Routes
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{product}/sold', [ProductController::class, 'markSold'])->name('products.sold');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // My Products (you had a closure, better to move to controller later)
    Route::get('/my-products', function () {
        return Product::where('user_id', Auth::id())
                      ->latest()
                      ->get();
    })->name('my.products');   // ← added name for safety

    // AI Chatbot & Recommendation
    Route::post('/ai/chat', [ChatbotController::class, 'send'])->name('ai.chat');
    Route::post('/ai/recommend', [RecommendationController::class, 'recommend'])->name('ai.recommend');

    // Messages
    Route::get('/messages/contacts', [MessageController::class, 'index']);
    Route::get('/messages/unread', [MessageController::class, 'unreadCount']);
    Route::get('/messages/{user}', [MessageController::class, 'conversation']);
    Route::post('/messages/send', [MessageController::class, 'send']);

    
    // === CHECKOUT ROUTES ===
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

require __DIR__.'/auth.php';