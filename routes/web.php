<?php

use Illuminate\Support\Facades\Route;
// Import Controller yang diperlukan
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\ProductController; // <--- JANGAN LUPA INI
use App\Http\Controllers\Admin\CategoryController; // <--- JANGAN LUPA INI
use App\Http\Controllers\Admin\OrderController; // <--- JANGAN LUPA INI
use App\Http\Controllers\Admin\UserController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect halaman depan langsung ke login admin (opsional)
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// Grouping untuk URL awalan "/admin"
Route::prefix('admin')->name('admin.')->group(function () {

    // 1. Route untuk Tamu (Belum Login)

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');


    // 2. Route Logout (Bisa diakses jika sudah login)
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // 3. Route Terproteksi (Hanya untuk Admin yang sudah Login)
    Route::middleware('auth')->group(function () {

        // Dashboard Utama
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // ==========================================
        // MANAJEMEN PRODUK (Full CRUD)
        // ==========================================
        // Ini akan membuat route:
        // - admin.products.index   (Daftar)
        // - admin.products.create  (Form Tambah)
        // - admin.products.store   (Simpan Data)
        // - admin.products.edit    (Form Edit)
        // - admin.products.update  (Simpan Perubahan)
        // - admin.products.destroy (Hapus)
        Route::resource('products', ProductController::class);

        Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');


        // User Management Routes
        // Resource ini mencakup: index, store, update, destroy
        Route::resource('users', UserController::class)->names([
            'index'   => 'users.index',
            'store'   => 'users.store',
            'update'  => 'users.update',
            'destroy' => 'users.destroy',
        ]);

        // Custom Route untuk Update Status Dropdown (Active/Blocked)
        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.updateStatus');
    });
});