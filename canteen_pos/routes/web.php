<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Canteen Management System (Group 3 POS)
|--------------------------------------------------------------------------
*/

// Authentication Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('login.quick');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout Route (Authenticated)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Application Routes (Cashiers & Staff)
Route::middleware('auth')->group(function () {
    // Root Redirect based on user role: Cashiers go to POS, Admins go to Dashboard
    Route::get('/', function () {
        $role = strtolower(auth()->user()->role ?? '');
        if (str_contains($role, 'admin') || str_contains($role, 'manager')) {
            return redirect()->route('dashboard');
        }
        return redirect()->route('pos');
    });

    // ==========================================
    // SHARED POS & ORDERS MODULE
    // (Accessible by Cashiers and Administrators)
    // ==========================================

    // 1. Point of Sale (Livewire 3)
    Route::get('/pos', function () {
        return view('pos');
    })->name('pos');

    // 2. Orders History & Detail Viewing
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // 3. Printable Thermal Receipt
    Route::get('/receipt/{order}', [ReceiptController::class, 'show'])->name('receipt.show');

    // ==========================================
    // ADMINISTRATOR ONLY MODULE
    // (Strictly protected by 'admin' middleware)
    // ==========================================
    Route::middleware('admin')->group(function () {
        // Executive Sales Dashboard & Metrics
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Products & Price Management
        Route::post('/products/{product}/toggle', [ProductController::class, 'toggleAvailability'])->name('products.toggle');
        Route::post('/products/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');
        Route::resource('products', ProductController::class);

        // Categories Management
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

        // Order Cancellation / Voiding
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

        // Financial Sales Reports & CSV Audit Export
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export');
    });
});
