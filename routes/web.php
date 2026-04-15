<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TokoSettingController;
use App\Http\Controllers\KategoriProdukController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DetailProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\IndoregionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ApplyPedagangController;
use App\Http\Controllers\Admin\ApplyPedagangAdminController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RatingController;

Route::get('/', [DashboardController::class, 'user'])->name('dashboard');
Route::get('/produk/{id}/detail', [DetailProdukController::class, 'show'])->name('produk.detail');
Route::post('/rating/{id}/helpful', [RatingController::class, 'helpful'])->name('rating.helpful');

// Profil toko publik
Route::get('/toko/{id}/profil', [TokoSettingController::class, 'profil'])->name('toko.profil');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/pedagang/dashboard', [DashboardController::class, 'pedagang'])->name('pedagang.dashboard');

    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::post('/profile', [UserController::class, 'updateProfile']);

    /*
    |--------------------
    | APPLY PEDAGANG (USER)
    |--------------------
    */
    Route::get('/apply-pedagang', [ApplyPedagangController::class, 'index'])->name('apply-pedagang.index');
    Route::post('/apply-pedagang', [ApplyPedagangController::class, 'store'])->name('apply-pedagang.store');

    /*
    |--------------------
    | APPLY PEDAGANG (ADMIN)
    |--------------------
    */
    Route::get('/admin/apply-pedagang', [ApplyPedagangAdminController::class, 'index'])->name('admin.apply-pedagang.index');
    Route::patch('/admin/apply-pedagang/{id}/approve', [ApplyPedagangAdminController::class, 'approve'])->name('admin.apply-pedagang.approve');
    Route::patch('/admin/apply-pedagang/{id}/reject', [ApplyPedagangAdminController::class, 'reject'])->name('admin.apply-pedagang.reject');

    /*
    |--------------------
    | KELOLA USER (ADMIN)
    |--------------------
    */
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/admin/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    /*
    |--------------------
    | TOKO SETTING
    |--------------------
    */
    Route::get('/toko', [TokoSettingController::class, 'index'])->name('toko.index');
    Route::get('/toko/create', [TokoSettingController::class, 'create'])->name('toko.create');
    Route::post('/toko', [TokoSettingController::class, 'store'])->name('toko.store');
    Route::get('/toko/edit', [TokoSettingController::class, 'edit'])->name('toko.edit');
    Route::put('/toko', [TokoSettingController::class, 'update'])->name('toko.update');

    /*
    |--------------------
    | KATEGORI & PRODUK (PEDAGANG)
    |--------------------
    */
    Route::resource('kategori', KategoriProdukController::class)->except(['show']);
    Route::resource('produk', ProdukController::class)->except(['show']);

    Route::get('/produk/{id}/stok', [ProdukController::class, 'stok'])->name('produk.stok');
    Route::post('/produk/{id}/stok', [ProdukController::class, 'tambahStok'])->name('produk.tambah-stok');

    /*
    |--------------------
    | KERANJANG (USER)
    |--------------------
    */
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
    Route::get('/keranjang/checkout', [KeranjangController::class, 'checkout'])->name('keranjang.checkout');
    Route::post('/keranjang/checkout', [KeranjangController::class, 'prosesCheckout'])->name('keranjang.prosesCheckout');

    /*
    |--------------------
    | PAYMENT MANUAL (QRIS)
    |--------------------
    */
    Route::get('/payment/{orderId}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{orderId}/sudah-bayar', [PaymentController::class, 'sudahBayar'])->name('payment.sudahBayar');
    Route::post('/payment/{orderId}/approve', [PaymentController::class, 'approve'])->name('payment.approve');
    Route::post('/payment/{orderId}/reject', [PaymentController::class, 'reject'])->name('payment.reject');

    /*
    |--------------------
    | TRANSAKSI / PESANAN
    |--------------------
    */
    Route::get('/pesanan', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
    Route::patch('/pesanan/{id}/terima', [TransaksiController::class, 'konfirmasiTerima'])->name('transaksi.terima');

    Route::get('/admin/pesanan', [TransaksiController::class, 'adminIndex'])->name('admin.transaksi.index');
    Route::patch('/admin/pesanan/{id}/kirim', [TransaksiController::class, 'kirim'])->name('admin.transaksi.kirim');

    /*
    |--------------------
    | RATING & ULASAN
    |--------------------
    */
    Route::post('/rating', [RatingController::class, 'store'])->name('rating.store');
    Route::get('/admin/rating', [RatingController::class, 'merchantIndex'])->name('admin.rating.index');
    Route::patch('/admin/rating/{id}/toggle', [RatingController::class, 'toggleVisibility'])->name('admin.rating.toggle');
    Route::patch('/admin/rating/{id}/reply', [RatingController::class, 'reply'])->name('admin.rating.reply');

});

Route::get('/api/reverse-geocode', [IndoregionController::class, 'reverseGeocode']);
Route::get('/api/cities/{provinceId}', [IndoregionController::class, 'cities']);
Route::get('/api/districts/{cityId}', [IndoregionController::class, 'districts']);
Route::get('/api/villages/{districtId}', [IndoregionController::class, 'villages']);