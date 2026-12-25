<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Publik: beranda dan cek status tanpa login
Route::get('/', [TrackingController::class, 'home'])->name('home');
Route::get('/cek', [TrackingController::class, 'check'])->middleware('throttle:20,1')->name('track');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Karyawan dan owner
    Route::middleware('role:owner,karyawan')->group(function () {
        Route::get('/pelanggan', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/pelanggan/cari', [CustomerController::class, 'search'])->name('customers.search');
Route::get('/pelanggan/{customer}', [CustomerController::class, 'show'])->name('customers.show');

        Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/baru', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/pesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/pesanan/{order}/lunas', [OrderController::class, 'markPaid'])->name('orders.pay');
    });

    // Khusus owner
    Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
        Route::resource('services', ServiceController::class)->except(['show', 'create', 'edit']);
        Route::resource('employees', EmployeeController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('expenses', ExpenseController::class)->only(['index', 'store', 'destroy']);
        Route::get('reports', [ReportController::class, 'index'])->name('reports');
    });

    // Khusus pelanggan
    Route::middleware('role:pelanggan')->prefix('akun')->name('portal.')->group(function () {
        Route::get('pesanan', [PortalController::class, 'index'])->name('orders');
        Route::get('pesanan/{order}', [PortalController::class, 'show'])->name('show');
    });
});