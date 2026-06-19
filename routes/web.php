<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// About
Route::get('/about', function () {
    return view('user.about');
})->name('about');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth.session');

// Product Routes (Catalog) - Public
Route::get('/catalog', [ProdukController::class, 'index'])->name('catalog');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
Route::get('/kategori/{id}/produk', [ProdukController::class, 'filterByKategori'])->name('produk.by.kategori');

// Cart Routes - User Only
Route::middleware(['auth.session', 'user'])->group(function () {
    Route::get('/cart', [KeranjangController::class, 'index'])->name('cart');
    Route::post('/cart/add', [KeranjangController::class, 'add'])->name('cart.add');
    Route::put('/cart/{id}', [KeranjangController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [KeranjangController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [KeranjangController::class, 'clear'])->name('cart.clear');
});

// Transaction Routes - User Only
Route::middleware(['auth.session', 'user'])->group(function () {
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/checkout', [TransaksiController::class, 'checkout'])->name('checkout');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::put('/transaksi/{id}/payment', [TransaksiController::class, 'updatePayment'])->name('transaksi.payment');
    Route::delete('/transaksi/{id}/cancel', [TransaksiController::class, 'cancelOrder'])->name('transaksi.cancel');
});

// Profile Routes - User Only
Route::middleware(['auth.session', 'user'])->group(function () {
    Route::get('/profil', [AuthController::class, 'profil'])->name('profil');
    Route::put('/profil', [AuthController::class, 'updateProfil'])->name('profil.update');
});

// Admin Routes - Admin Only
Route::middleware(['auth.session', 'admin'])->prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Product Management
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/{id}/edit-data', [AdminController::class, 'getProductData'])->name('admin.products.edit-data');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    
    // Category Management
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
    
    // Order Management
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{id}/detail', [AdminController::class, 'getOrderDetail'])->name('admin.orders.detail');
    Route::put('/orders/{id}/paid', [AdminController::class, 'markAsPaid'])->name('admin.orders.paid');
    Route::delete('/orders/{id}/cancel', [AdminController::class, 'cancelOrder'])->name('admin.orders.cancel');
    
    // History
    Route::get('/history', [AdminController::class, 'history'])->name('admin.history');
    
    // Alternative: Menggunakan resource controller yang sudah ada
    // Route::resource('produk', ProdukController::class)->except(['index', 'show']);
    // Route::resource('kategori', KategoriController::class);
});