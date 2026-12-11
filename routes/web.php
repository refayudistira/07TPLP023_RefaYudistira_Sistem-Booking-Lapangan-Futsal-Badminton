<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CourtController as AdminCourtController;
use App\Http\Controllers\Admin\CourtTypeController as AdminCourtTypeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MaintenanceController as AdminMaintenanceController;
use App\Http\Controllers\Admin\OperatingHourController as AdminOperatingHourController;
use App\Http\Controllers\Admin\PaymentVerificationController as AdminPaymentVerificationController;
use App\Http\Controllers\Admin\PricingRuleController as AdminPricingRuleController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\CourtController as CustomerCourtController;
use App\Http\Controllers\Customer\HomeController as CustomerHomeController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PaymentProofController;
use Illuminate\Support\Facades\Route;

// Halaman Publik & Eksplorasi Lapangan
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/courts', [CustomerCourtController::class, 'index'])->name('courts.index');
Route::get('/courts/{court:slug}', [CustomerCourtController::class, 'show'])->name('courts.show');
Route::get('/courts/{court}/schedule-data', [CustomerCourtController::class, 'scheduleJson'])->name('courts.schedule.json');
Route::get('/schedule', [CustomerCourtController::class, 'scheduleBoard'])->name('schedule.board');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Pelanggan
Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'role:customer'])
    ->group(function () {
        Route::get('/home', [CustomerHomeController::class, 'index'])->name('home');

        Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/history', [CustomerBookingController::class, 'history'])->name('bookings.history');
        Route::post('/bookings', [CustomerBookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{booking}', [CustomerBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/cancel', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');

        Route::get('/bookings/{booking}/payment', [CustomerPaymentController::class, 'create'])->name('payments.create');
        Route::post('/bookings/{booking}/payment', [CustomerPaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}/proof', [PaymentProofController::class, 'customer'])->name('payments.proof');

        Route::get('/profile', [CustomerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [CustomerProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [CustomerProfileController::class, 'updatePassword'])->name('profile.password');
    });

// Area Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Manajemen Lapangan & Kategori
        Route::resource('courts', AdminCourtController::class)->except(['show']);
        Route::post('/court-types', [AdminCourtTypeController::class, 'store'])->name('court-types.store');
        Route::put('/court-types/{courtType}', [AdminCourtTypeController::class, 'update'])->name('court-types.update');
        Route::delete('/court-types/{courtType}', [AdminCourtTypeController::class, 'destroy'])->name('court-types.destroy');
        Route::put('/courts/{court}/operating-hours', [AdminOperatingHourController::class, 'update'])->name('operating-hours.update');

        // Pengaturan Tarif Dinamis
        Route::get('/pricing', [AdminPricingRuleController::class, 'index'])->name('pricing.index');
        Route::post('/pricing', [AdminPricingRuleController::class, 'store'])->name('pricing.store');
        Route::put('/pricing/{pricingRule}', [AdminPricingRuleController::class, 'update'])->name('pricing.update');
        Route::delete('/pricing/{pricingRule}', [AdminPricingRuleController::class, 'destroy'])->name('pricing.destroy');

        // Jadwal Pemeliharaan
        Route::get('/maintenances', [AdminMaintenanceController::class, 'index'])->name('maintenances.index');
        Route::post('/maintenances', [AdminMaintenanceController::class, 'store'])->name('maintenances.store');
        Route::put('/maintenances/{maintenance}', [AdminMaintenanceController::class, 'update'])->name('maintenances.update');
        Route::delete('/maintenances/{maintenance}', [AdminMaintenanceController::class, 'destroy'])->name('maintenances.destroy');

        // Manajemen Booking
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/complete', [AdminBookingController::class, 'complete'])->name('bookings.complete');
        Route::post('/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');

        // Verifikasi Pembayaran
        Route::get('/payments', [AdminPaymentVerificationController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [AdminPaymentVerificationController::class, 'show'])->name('payments.show');
        Route::get('/payments/{payment}/proof', [PaymentProofController::class, 'admin'])->name('payments.proof');
        Route::post('/payments/{payment}/approve', [AdminPaymentVerificationController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{payment}/reject', [AdminPaymentVerificationController::class, 'reject'])->name('payments.reject');

        // Laporan & Analitik
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [AdminReportController::class, 'print'])->name('reports.print');
        Route::get('/reports/export-csv', [AdminReportController::class, 'exportCsv'])->name('reports.export-csv');

        // Pengaturan Akun & Rekening
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::put('/account/profile', [AdminUserController::class, 'updateAdminProfile'])->name('account.update');
        Route::post('/bank-accounts', [AdminUserController::class, 'storeBankAccount'])->name('bank-accounts.store');
        Route::post('/bank-accounts/{bankAccount}/toggle', [AdminUserController::class, 'toggleBankAccount'])->name('bank-accounts.toggle');
    });
