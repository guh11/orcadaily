<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;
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

// ===== Katalog & Produk (Rendy) =====
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductsController::class, 'show'])->name('products.show');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/products', [ProductsController::class, 'adminIndex'])->name('products.index');
    Route::resource('products', ProductsController::class)->only(['store', 'update', 'destroy']);
});