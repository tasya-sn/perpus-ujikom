<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;

/*
|--------------------------------------------------------------------------
| PUBLIK & AUTHENTICATION
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'));

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerStore'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USERS
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Otomatis arahkan ke dashboard yang sesuai saat login
    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('student.dashboard');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ROLE: ADMIN
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {
        
        // Dashboard Utama Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // CRUD BUKU
        Route::get('/books', [BookController::class, 'index'])->name('admin.books');
        Route::get('/books/create', [BookController::class, 'create'])->name('buku.create');
        Route::post('/books', [BookController::class, 'store'])->name('buku.store');
        Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('buku.edit');
        Route::put('/books/{id}', [BookController::class, 'update'])->name('buku.update');
        Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('buku.destroy');

        // CRUD ANGGOTA (SISWA)
        Route::get('/member', [MemberController::class, 'index'])->name('admin.member');
        Route::get('/member/create', [MemberController::class, 'create'])->name('member.create');
        Route::post('/member', [MemberController::class, 'store'])->name('member.store');
        Route::get('/member/{id}/edit', [MemberController::class, 'edit'])->name('member.edit');
        Route::put('/member/{id}', [MemberController::class, 'update'])->name('member.update');
        Route::delete('/member/{id}', [MemberController::class, 'destroy'])->name('member.destroy');

        // SISTEM PERSETUJUAN PEMINJAMAN (Approval)
        Route::get('/loans', [LoanController::class, 'index'])->name('admin.loans');
        Route::post('/loans/{id}/approve', [LoanController::class, 'approve'])->name('admin.loans.approve');
        Route::post('/loans/{id}/reject', [LoanController::class, 'reject'])->name('admin.loans.reject');
        
        // Riwayat Peminjaman (Opsional)
        Route::get('/history', [LoanController::class, 'allHistory'])->name('admin.history');
    });

    /*
    |--------------------------------------------------------------------------
    | ROLE: SISWA (STUDENT)
    |--------------------------------------------------------------------------
    */
    Route::prefix('student')->group(function () {

        // Dashboard Siswa
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
        
        // Katalog Buku
        Route::get('/katalog', [StudentDashboardController::class, 'katalog'])->name('student.katalog');

        // Proses Request Pinjam (Penting: Nama route harus pinjam.request)
        Route::post('/request-pinjam', [StudentDashboardController::class, 'storeRequest'])->name('pinjam.request');

        // Riwayat Peminjaman Siswa
        Route::get('/history', [StudentDashboardController::class, 'aktivitas'])->name('student.aktivitas');
        
        // Fitur Kembalikan
        Route::put('/kembalikan/{id}', [StudentDashboardController::class, 'kembalikan'])->name('student.kembalikan');
    });

});