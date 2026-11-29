<?php

use App\Http\Controllers\Internal\ActivityLogController;
use App\Http\Controllers\Internal\Auth\LoginController;
use App\Http\Controllers\Internal\DashboardController;
use App\Http\Controllers\Internal\NotificationController;
use App\Http\Controllers\Internal\ReportController;
use App\Http\Controllers\Internal\SettingController;
use App\Http\Controllers\Internal\StaffController;
use App\Http\Controllers\Internal\UserController;
use App\Http\Controllers\Internal\VisitCategoryController;
use App\Http\Controllers\Internal\VisitorController;
use App\Http\Controllers\Public\VisitorCheckOutController;
use App\Http\Controllers\Public\VisitorPassController;
use App\Http\Controllers\Public\VisitorRegistrationController;
use App\Http\Controllers\Public\WelcomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC AREA (no authentication required)
|--------------------------------------------------------------------------
*/
Route::get('/', WelcomeController::class)->name('welcome');

Route::prefix('registrasi')->name('registrasi.')->group(function () {
    Route::get('/', [VisitorRegistrationController::class, 'create'])->name('create');
    Route::post('/', [VisitorRegistrationController::class, 'store'])->name('store')->middleware('throttle:5,1');
    Route::get('/konfirmasi/{visit}', [VisitorRegistrationController::class, 'confirmation'])->name('confirmation');
});

Route::prefix('pas')->name('pas.')->group(function () {
    Route::get('/{visit}', [VisitorPassController::class, 'show'])->name('show');
    Route::get('/{visit}/pdf', [VisitorPassController::class, 'pdf'])->name('pdf');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [VisitorCheckOutController::class, 'index'])->name('index');
    Route::post('/', [VisitorCheckOutController::class, 'store'])->name('store')->middleware('throttle:10,1');
    Route::get('/sukses/{visit}', [VisitorCheckOutController::class, 'success'])->name('success');
});

/*
|--------------------------------------------------------------------------
| INTERNAL AREA (authentication + RBAC required)
|--------------------------------------------------------------------------
*/
Route::prefix('internal')->name('internal.')->group(function () {
    // Auth
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Authenticated routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::prefix('kunjungan')->name('kunjungan.')->group(function () {
            Route::get('/', [VisitorController::class, 'index'])->name('index');
            Route::get('/create', [VisitorController::class, 'create'])->name('create');
            Route::post('/', [VisitorController::class, 'store'])->name('store');
            Route::get('/{visit}', [VisitorController::class, 'show'])->name('show');
            Route::get('/{visit}/edit', [VisitorController::class, 'edit'])->name('edit');
            Route::put('/{visit}', [VisitorController::class, 'update'])->name('update');
            Route::delete('/{visit}', [VisitorController::class, 'destroy'])->name('destroy');
            Route::post('/{visit}/check-in', [VisitorController::class, 'checkIn'])->name('checkin');
            Route::post('/{visit}/check-out', [VisitorController::class, 'checkOut'])->name('checkout');
        });

        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/export/csv', [ReportController::class, 'exportCsv'])->name('export.csv');
            Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
        });

        Route::prefix('staff')->name('staff.')->group(function () {
            Route::get('/', [StaffController::class, 'index'])->name('index');
            Route::get('/create', [StaffController::class, 'create'])->name('create');
            Route::post('/', [StaffController::class, 'store'])->name('store');
            Route::get('/{staff}/edit', [StaffController::class, 'edit'])->name('edit');
            Route::put('/{staff}', [StaffController::class, 'update'])->name('update');
            Route::delete('/{staff}', [StaffController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('kategori')->name('kategori.')->group(function () {
            Route::get('/', [VisitCategoryController::class, 'index'])->name('index');
            Route::get('/create', [VisitCategoryController::class, 'create'])->name('create');
            Route::post('/', [VisitCategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [VisitCategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [VisitCategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [VisitCategoryController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('users')->name('users.')->middleware(['permission:manage users'])->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
            Route::get('/', [NotificationController::class, 'index'])->name('index');
        });

        Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
            Route::get('/', [ActivityLogController::class, 'index'])->name('index');
        });

        Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
            Route::get('/', [SettingController::class, 'index'])->name('index');
            Route::put('/', [SettingController::class, 'update'])->name('update');
        });
    });
});
