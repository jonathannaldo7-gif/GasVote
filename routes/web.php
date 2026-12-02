<?php

use App\Http\Controllers\AdminAuditController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AuthPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');

Route::get('/masuk', [AuthPageController::class, 'userLogin'])->name('login');
Route::post('/masuk', [AuthPageController::class, 'authenticateUser'])->name('login.store');

Route::get('/admin/masuk', [AuthPageController::class, 'adminLogin'])->name('admin.login');
Route::post('/admin/masuk', [AuthPageController::class, 'authenticateAdmin'])->name('admin.login.store');

Route::get('/daftar', [AuthPageController::class, 'register'])->name('register');
Route::post('/daftar', [AuthPageController::class, 'storeUser'])->name('register.store');

Route::post('/keluar', [AuthPageController::class, 'logout'])->name('logout');

Route::get('/lupa-kata-sandi', [AuthPageController::class, 'forgotPassword'])->name('password.request');

Route::get('/admin/dashboard', AdminDashboardController::class)->name('admin.dashboard');
Route::get('/admin/kelola-event', [AdminEventController::class, 'index'])->name('admin.events');
Route::post('/admin/events', [AdminEventController::class, 'storeEvent'])->name('admin.events.store');
Route::post('/admin/kelola-event', [AdminEventController::class, 'updateEvent'])->name('admin.events.update');
Route::delete('/admin/events/{event}', [AdminEventController::class, 'destroyEvent'])->name('admin.events.destroy');
Route::post('/admin/events/{event}/candidates', [AdminEventController::class, 'storeCandidate'])->name('admin.candidates.store');
Route::put('/admin/candidates/{candidate}', [AdminEventController::class, 'updateCandidate'])->name('admin.candidates.update');
Route::delete('/admin/candidates/{candidate}', [AdminEventController::class, 'destroyCandidate'])->name('admin.candidates.destroy');
Route::post('/admin/packages', [AdminEventController::class, 'storePackage'])->name('admin.packages.store');
Route::put('/admin/packages/{package}', [AdminEventController::class, 'updatePackage'])->name('admin.packages.update');
Route::delete('/admin/packages/{package}', [AdminEventController::class, 'destroyPackage'])->name('admin.packages.destroy');
Route::get('/admin/audit-voting', AdminAuditController::class)->name('admin.audit');
Route::get('/admin/profil', [AdminProfileController::class, 'show'])->name('admin.profile');
Route::post('/admin/profil', [AdminProfileController::class, 'update'])->name('admin.profile.update');
Route::post('/admin/profil/sandi', [AdminProfileController::class, 'updatePassword'])->name('admin.profile.password');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/dompet', WalletController::class)->name('wallet.index');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.index');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/sandi', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/riwayat', HistoryController::class)->name('history.index');

    Route::get('/paket-data', [PackageController::class, 'index'])->name('packages.index');
    Route::get('/checkout', [PackageController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [PackageController::class, 'storeCheckout'])->name('checkout.store');
    Route::get('/paket/{slug}', [PackageController::class, 'show'])->name('packages.show');
    Route::get('/pembayaran/{invoice}', [PackageController::class, 'showPayment'])->name('payments.show');
    Route::post('/pembayaran/{invoice}/konfirmasi', [PackageController::class, 'confirmPayment'])->name('payments.confirm');

    Route::get('/event-voting', [EventController::class, 'index'])->name('events.index');
    Route::get('/event/{slug}', [EventController::class, 'show'])->name('events.show');
    Route::post('/event/{slug}/vote', [EventController::class, 'vote'])->name('events.vote');
    Route::get('/event/{slug}/live', [EventController::class, 'live'])->name('events.live');
    Route::get('/event/{slug}/hasil', [EventController::class, 'results'])->name('events.results');
});

Route::get('/{page}', [PageController::class, 'show'])
    ->whereIn('page', ['bantuan', 'syarat-ketentuan', 'privasi'])
    ->name('pages.show');
