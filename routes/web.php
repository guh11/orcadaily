<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentConfirmationController;
use App\Http\Controllers\Admin\PaymentVerificationController;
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

// ===== Katalog & Produk (Rendy) =====
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductsController::class, 'show'])->name('products.show');

// Route Sementara Halaman Admin: Manajemen Voucher Promo & Moderasi Ulasan (Rekan Kelompok)
Route::get('/admin/promo-ulasan', function () {
    return view('admin.promo_ulasan');
})->name('admin.promo-ulasan');

// Route Halaman Pesanan & Guest Checkout (Yunita)
Route::post('/cart/sync', [OrderController::class, 'syncCart'])->name('cart.sync');
Route::post('/checkout/voucher', [OrderController::class, 'applyVoucher'])->name('orders.voucher.apply');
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
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/products', [ProductsController::class, 'adminIndex'])->name('products.index');
    Route::resource('products', ProductsController::class)->only(['store', 'update', 'destroy']);
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
});

// ===== Promo, Voucher & Ulasan (Tiyara) =====
Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');
Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])
    ->middleware('auth')
    ->name('products.reviews.store');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('promotions', PromotionController::class)->except('show');
    Route::resource('vouchers', VoucherController::class)->except('show');

    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/featured', [AdminReviewController::class, 'toggleFeatured'])->name('reviews.featured');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
});
// User: Unggah Bukti Transfer by No. Invoice
Route::get('/konfirmasi-pembayaran', [PaymentConfirmationController::class, 'index'])->name('payment.confirm');
Route::post('/konfirmasi-pembayaran', [PaymentConfirmationController::class, 'store'])->name('payment.confirm.store');

// Admin: Daftar, Verifikasi, Update Status & Hapus Bukti TF
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/konfirmasi-pembayaran', [PaymentVerificationController::class, 'index'])->name('payments.index');
    Route::patch('/konfirmasi-pembayaran/{payment}/status', [PaymentVerificationController::class, 'updateStatus'])->name('payments.updateStatus');
    Route::delete('/konfirmasi-pembayaran/{payment}', [PaymentVerificationController::class, 'destroy'])->name('payments.destroy');
    Route::delete('/konfirmasi-pembayaran-cleanup', [PaymentVerificationController::class, 'cleanupExpired'])->name('payments.cleanup');
});