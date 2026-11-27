<?php

use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// Halaman Utama Toko Emporium (Template 1)
Route::get('/', function () {
    $products = Schema::hasTable('products')
        ? DB::table('products')->get()
        : collect();

    return view('user', compact('products'));
})->name('home');

// Rute Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute User Terautentikasi (Customer & Admin)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Detail & Edit Profil Mandiri Customer
    Route::get('/profil', [ProfileController::class, 'show'])->name('user.profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('user.profile.update');
});

// Rute Khusus Admin (SB Admin 2)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // CRUD Lengkap Manajemen User & Admin (index, create, store, show, edit, update, destroy)
    Route::resource('users', UserManagementController::class);
});

// Route Sementara Halaman User: Detail Menu, Promo & Ulasan (Rekan Kelompok)
Route::get('/ulasan-promo', function () {
    return view('user.ulasan_promo');
})->name('user.ulasan-promo');

// Route Sementara Halaman Admin: Manajemen Voucher Promo & Moderasi Ulasan (Rekan Kelompok)
Route::get('/admin/promo-ulasan', function () {
    return view('admin.promo_ulasan');
})->name('admin.promo-ulasan');

// Route Halaman Pesanan & Guest Checkout (Yunita)
Route::get('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');
Route::get('/checkout/sukses', [OrderController::class, 'success'])->name('orders.success');
Route::get('/lacak-pesanan', [OrderController::class, 'track'])->name('orders.track');
Route::post('/lacak-pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
// Route Admin: Manajemen Pesanan (Yunita)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderManagementController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [OrderManagementController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/orders/{order}', [OrderManagementController::class, 'destroy'])->name('orders.destroy');
    Route::get('/orders/{order}/nota', [OrderManagementController::class, 'nota'])->name('orders.nota');
});