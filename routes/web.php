<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ==========================================
// PUBLIC ROUTES (Bisa diakses tanpa login)
// ==========================================
Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

// ==========================================
// USER ROUTES (Wajib Login)
// ==========================================
Route::middleware('auth')->group(function () {

    // Keranjang
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{book}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/item/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/item/{item}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Rating
    Route::post('/books/{book}/rate', [RatingController::class, 'store'])->name('books.rate');

    // Orderan User
    Route::get('/checkout/{book}', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/orders/{book}', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Kartu Member
    Route::get('/member-card', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (empty($user->member_id)) {
            $user->member_id = 'MBR-' . date('Y') . '-' . rand(1000, 9999);
            $user->save();
        }
        return view('member-card', ['user' => $user]);
    })->name('member.card');

    // Chat User
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
});

// ==========================================
// ADMIN ROUTES (Wajib Login & Harus Admin)
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // CRUD Buku & Kategori
    Route::resource('books', \App\Http\Controllers\Admin\BookController::class)->names('books');
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->names('categories'); // <-- TAMBAHAN BARU

    // Orderan Admin
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // User Management
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');

    // Chat Admin
    Route::get('/chat', [ChatController::class, 'adminIndex'])->name('chat.index');
    Route::get('/chat/{conversation}', [ChatController::class, 'adminShow'])->name('chat.show');
    Route::post('/chat/{conversation}/reply', [ChatController::class, 'adminReply'])->name('chat.reply');
});

require __DIR__ . '/auth.php';
