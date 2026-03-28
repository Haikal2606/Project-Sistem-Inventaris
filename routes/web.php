<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

// --- GUEST ONLY (Login & Register) ---
Route::middleware('guest')->group(function () {
    // Halaman View
    Route::get('/login', function () { return view('auth.login'); })->name('login');
    Route::get('/register', function () { return view('auth.register'); })->name('register');

    // Proses Logika (Ditambahkan)
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// --- USER ONLY (Peminjam) ---
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user.catalog');
    Route::post('/borrow', [UserController::class, 'borrow'])->name('user.borrow'); // Tambahkan ini
    Route::get('/history', [UserController::class, 'history'])->name('user.history');
});

// --- ADMIN ONLY (Pengelola) ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // URL: /admin/dashboard
    Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
    
    // URL: /admin/items
    Route::get('/items', [ItemController::class, 'index'])->name('admin.items');
    Route::post('/items', [ItemController::class, 'store'])->name('admin.items.store');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('admin.items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('admin.items.destroy');
    
    // URL: /admin/categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    
    // URL: /admin/borrowings
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('admin.borrowings');
    Route::patch('/borrowings/{borrowing}/{status}', [BorrowingController::class, 'updateStatus'])->name('admin.borrowings.update');

    // URL: /admin/reports
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');
});
// --- LOGOUT (Umum untuk Auth) ---
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');