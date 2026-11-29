<?php

use App\Http\Controllers\AcademyController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\ArenaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\SkylabyuController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Stage 3 Community & Riau Focus Pillars
Route::get('/skylabyu', [SkylabyuController::class, 'index'])->name('skylabyu.index');

Route::get('/academy', [AcademyController::class, 'index'])->name('academy.index');
Route::middleware('auth')->group(function () {
    Route::post('/academy/{courseEvent}/enroll', [AcademyController::class, 'enroll'])->name('academy.enroll');
    Route::get('/academy/enrollments/{enrollment}/payment', [AcademyController::class, 'payment'])->name('academy.payment');
    Route::post('/academy/enrollments/{enrollment}/confirm', [AcademyController::class, 'confirmPayment'])->name('academy.payment.confirm');
});

Route::get('/partner', [PartnerController::class, 'index'])->name('partner.index');
Route::post('/partner', [PartnerController::class, 'store'])->name('partner.store');
Route::get('/partner-smk', [PartnerController::class, 'index'])->name('partner-smk.index');

// ── Stage 4: Agency ───────────────────────────────────────────────────────
Route::get('/agency', [AgencyController::class, 'index'])->name('agency.index');
Route::post('/agency', [AgencyController::class, 'store'])->name('agency.store');

// ── Stage 4: Arena (guest checkout allowed) ───────────────────────────────
Route::get('/arena', [ArenaController::class, 'index'])->name('arena.index');
Route::post('/arena', [ArenaController::class, 'store'])->name('arena.store');

// ── Stage 4: Checkout (public — Arena guests need this) ───────────────────
Route::get('/checkout/{invoiceCode}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{invoiceCode}', [CheckoutController::class, 'confirm'])->name('checkout.confirm');

// ── Stage 4: Order Tracking (fully public) ────────────────────────────────
Route::get('/track', [TrackController::class, 'index'])->name('track.index');
Route::post('/track/search', [TrackController::class, 'search'])->name('track.search');
Route::get('/track/{invoiceCode}', [TrackController::class, 'show'])->name('track.show');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated Dashboard & Role-Protected Placeholder Routes
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::view('/admin/panel', 'placeholders.coming-soon', [
        'title' => 'Panel Admin Talentopia',
        'badge' => 'Admin Workspace',
        'description' => 'Area manajemen layanan, verifikasi escrow, pengguna, B2B inquiry, dan pencairan dana.',
    ])->middleware('role:admin')->name('admin.dashboard');

    Route::view('/qc/panel', 'placeholders.coming-soon', [
        'title' => 'Panel Quality Control Skylabyu',
        'badge' => 'QC Workspace',
        'description' => 'Area verifikasi hasil pengerjaan Agency & Arena sebelum rilis ke klien dan pencairan escrow.',
    ])->middleware('role:qc')->name('qc.dashboard');

    Route::view('/talent/panel', 'placeholders.coming-soon', [
        'title' => 'Panel Worker & Booster',
        'badge' => 'Talent Workspace',
        'description' => 'Job board terbuka, upload bukti progres, dan penarikan saldo wallet.',
    ])->middleware('role:worker,booster')->name('talent.dashboard');

    Route::view('/customer/panel', 'placeholders.coming-soon', [
        'title' => 'Panel Customer Talentopia',
        'badge' => 'Customer Workspace',
        'description' => 'Riwayat pesanan Agency/Arena, sertifikat Academy, dan unduh hasil karya.',
    ])->middleware('role:customer')->name('customer.dashboard');
});
