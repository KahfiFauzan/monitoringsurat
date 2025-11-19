<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\SuratStatusController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('landing');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/register/otp', [AuthController::class, 'showRegisterOtpForm'])->name('register.otp.show');
    Route::post('/register/otp', [AuthController::class, 'verifyRegisterOtp'])->name('register.otp.verify');
    Route::post('/register/otp/resend', [AuthController::class, 'resendRegisterOtp'])->name('register.otp.resend');

    Route::get('/password/forgot', [PasswordResetController::class, 'showRequestForm'])->name('password.request');
    Route::post('/password/forgot', [PasswordResetController::class, 'sendResetOtp'])->name('password.email');
    Route::get('/password/reset/otp', [PasswordResetController::class, 'showResetForm'])->name('password.reset.otp.show');
    Route::post('/password/reset/otp', [PasswordResetController::class, 'resetPassword'])->name('password.reset.otp');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

     Route::get('/settings', [ProfileController::class, 'settings'])->name('settings.edit');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/warga', [DashboardController::class, 'warga'])
        ->middleware('role:warga')
        ->name('dashboard.warga');

    Route::get('/warga/surat', [DashboardController::class, 'wargaSuratIndex'])
        ->middleware('role:warga')
        ->name('warga.surat.index');

    Route::get('/dashboard/staff', [DashboardController::class, 'staff'])
        ->middleware('role:staff,admin')
        ->name('dashboard.staff');

    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('dashboard.admin');

    Route::get('/surat', [DashboardController::class, 'suratIndex'])
        ->middleware('role:staff,admin')
        ->name('surat.index');

    Route::get('/surat/{suratRequest}', [DashboardController::class, 'suratShow'])
        ->middleware('role:staff,admin')
        ->name('surat.show');

    Route::get('/warga/surat/{suratRequest}', [DashboardController::class, 'wargaSuratShow'])
        ->middleware('role:warga')
        ->name('warga.surat.show');

    Route::get('/surat/{suratRequest}/download', [DashboardController::class, 'downloadSurat'])
        ->name('surat.download');

    Route::post('/surat/{suratRequest}/status', [SuratStatusController::class, 'update'])
        ->middleware('role:staff,admin')
        ->name('surat.status.update');

    Route::get('/admin/staff', [AdminUserController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.staff.index');

    Route::get('/admin/staff/create', [AdminUserController::class, 'create'])
        ->middleware('role:admin')
        ->name('admin.staff.create');

    Route::post('/admin/staff', [AdminUserController::class, 'store'])
        ->middleware('role:admin')
        ->name('admin.staff.store');
});