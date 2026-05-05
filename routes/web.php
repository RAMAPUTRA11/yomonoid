<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// --- PUBLIC ROUTES ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog User (Pake userIndex biar gak masuk ke Inventory Admin)
Route::get('/shop', [ProductController::class, 'userIndex'])->name('product.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {
        $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->get();
        return view('user.dashboard', compact('orders'));
    })->name('dashboard');

    // Fitur Belanja (Gak gue hapus!)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    
    Route::get('/my-orders', function() {
        $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->get();
        return view('user.orders', compact('orders'));
    })->name('user.orders');

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- ADMIN ROUTES ---
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            if (auth()->user()->role !== 'admin') return redirect('/');
            return view('admin.dashboard'); 
        })->name('dashboard');

        // Ini untuk Inventory Admin (Tabel Hapus/Edit)
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);

        Route::get('/orders', [CheckoutController::class, 'adminIndex'])->name('orders.index');
        Route::patch('/orders/{order}', [CheckoutController::class, 'adminUpdate'])->name('orders.update');
    });
});

require __DIR__.'/auth.php';