<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\Customer\CartController as CustomerCartController;
use App\Http\Controllers\Customer\CheckoutController as CustomerCheckoutController;
use App\Http\Controllers\Customer\HomeController as CustomerHomeController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\ProductController as CustomerProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokuPaymentController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/admin', '/admin/login')->middleware('guest');

Route::post('/payments/doku/notification', [DokuPaymentController::class, 'notification'])->name('payments.doku.notification');
Route::get('/payments/doku/return', [DokuPaymentController::class, 'return'])->name('payments.doku.return');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
    Route::get('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminAuthenticate'])->name('admin.login.authenticate');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegistration'])->name('register.store');
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
    Route::get('/admin/auth/google', [AuthController::class, 'redirectToGoogle'])->name('admin.auth.google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('customer.home');
    })->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('/barang', BarangController::class);
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('/orders/{order}/sync-payment', [AdminOrderController::class, 'syncPayment'])->name('orders.sync-payment');
        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    });

    Route::middleware('admin')->group(function () {
        Route::get('/pencatatan', [InventoryController::class, 'index'])->name('pencatatan.index');
        Route::post('/pencatatan/barang', [InventoryController::class, 'store'])->name('pencatatan.store');
        Route::post('/pencatatan/barang/{item}/mutasi', [InventoryController::class, 'movement'])->name('pencatatan.movement');

        Route::get('/barang-masuk', [BarangMasukController::class, 'index'])->name('barang-masuk.index');
        Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('barang-masuk.store');
        Route::get('/barang-masuk/{barangMasuk}', [BarangMasukController::class, 'show'])->name('barang-masuk.show');
        Route::patch('/barang-masuk/{barangMasuk}/status', [BarangMasukController::class, 'updateStatus'])->name('barang-masuk.status');

        Route::get('/barang-keluar', [BarangKeluarController::class, 'index'])->name('barang-keluar.index');
        Route::post('/barang-keluar', [BarangKeluarController::class, 'store'])->name('barang-keluar.store');
        Route::get('/barang-keluar/{barangKeluar}', [BarangKeluarController::class, 'show'])->name('barang-keluar.show');
        Route::patch('/barang-keluar/{barangKeluar}/status', [BarangKeluarController::class, 'updateStatus'])->name('barang-keluar.status');

        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/csv', [ReportController::class, 'csv'])->name('laporan.csv');

        Route::redirect('/komunikasi', '/notifikasi');
        Route::get('/notifikasi', [CommunicationController::class, 'index'])->name('komunikasi.index');
        Route::post('/notifikasi', [CommunicationController::class, 'store'])->name('komunikasi.store');
        Route::patch('/notifikasi/{communication}/read', [CommunicationController::class, 'markRead'])->name('komunikasi.read');
    });

    Route::prefix('customer')->name('customer.')->middleware('customer')->group(function () {
        Route::get('/home', CustomerHomeController::class)->name('home');
        Route::get('/produk', [CustomerProductController::class, 'index'])->name('products.index');
        Route::get('/produk/{product}', [CustomerProductController::class, 'show'])->name('products.show');
        Route::get('/keranjang', [CustomerCartController::class, 'index'])->name('carts.index');
        Route::post('/keranjang/produk/{product}', [CustomerCartController::class, 'store'])->name('carts.store');
        Route::patch('/keranjang/{cart}', [CustomerCartController::class, 'update'])->name('carts.update');
        Route::delete('/keranjang/{cart}', [CustomerCartController::class, 'destroy'])->name('carts.destroy');
        Route::get('/checkout', [CustomerCheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CustomerCheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/pay', [CustomerOrderController::class, 'pay'])->name('orders.pay');
        Route::post('/orders/{order}/sync-payment', [CustomerOrderController::class, 'syncPayment'])->name('orders.sync-payment');
    });
});
