<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\FineReportController;
use App\Http\Controllers\LoanReportController;
use App\Http\Controllers\ReturnLoanController;
use App\Http\Middleware\CheckRole;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Middleware: auth:staff
Route::middleware('auth:staff')->group(function () {

    // Dashboard bisa diakses semua
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Menu umum untuk semua staff
    Route::resource('authors', AuthorController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('publishers', PublisherController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('books', BookController::class)->only(['index','store','update','destroy']);
    Route::resource('members', MemberController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('loans', LoanController::class)->except(['create', 'edit', 'update']);
    Route::get('loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
    Route::post('loans/{id}/return', [LoanController::class, 'returnLoan'])->name('loans.return');
    Route::get('/returns', [ReturnLoanController::class, 'index'])->name('returns.index');
    Route::get('/returns/{id}', [ReturnLoanController::class, 'show'])->name('returns.show');

    // Routes khusus Admin
    Route::middleware([CheckRole::class.':Admin'])->group(function () {
        Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);
        Route::resource('staff', StaffController::class);
        Route::get('/reports/fines', [FineReportController::class, 'index'])->name('reports.fines');
        Route::get('/reports/fines/pdf', [FineReportController::class, 'exportPdf'])->name('reports.fines.pdf');
        Route::get('reports/loans', [LoanReportController::class, 'index'])->name('reports.loans');
        Route::get('reports/loans/pdf', [LoanReportController::class, 'exportPdf'])->name('reports.loans.pdf');
    });

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
