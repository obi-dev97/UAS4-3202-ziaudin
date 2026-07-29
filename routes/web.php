<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\Partner\AuthController as PartnerAuthController;
use App\Http\Controllers\Partner\EventController as PartnerEventController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Member\AuthController as MemberAuthController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as EventAdminController;
use App\Http\Controllers\Admin\CategoryController as CategoryAdminController;
use App\Http\Controllers\Admin\PartnerController as PartnerAdminController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\TransactionController;

Route::get('/profil', function () {
    return view('profile');
})->name('profile');

Route::get('/katalog', function () {
    return view('katalog');
})->name('katalog');

Route::get('/bantuan', function () {
    return view('bantuan');
})->name('bantuan');

// Rute User Area
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::post('/events/{event}/reviews', [ReviewController::class, 'store'])->name('events.reviews.store');
Route::get('/checkout/{event}', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout/{event}', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/payment/{order_id}', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::get('/success/{order_id}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/partner', [PartnerController::class, 'index'])->name('partner.home');
Route::get('/partner/apply', [PartnerController::class, 'create'])->name('partner.create');
Route::post('/partner/apply', [PartnerController::class, 'store'])->name('partner.store');
Route::get('/partner/login', [PartnerAuthController::class, 'showLogin'])->name('partner.login');
Route::post('/partner/login', [PartnerAuthController::class, 'login'])->name('partner.login.post');
Route::post('/partner/logout', [PartnerAuthController::class, 'logout'])->name('partner.logout');
Route::middleware(['partner'])->group(function () {
    Route::get('/partner/dashboard', [PartnerEventController::class, 'index'])->name('partner.dashboard');
    Route::get('/partner/events', [PartnerEventController::class, 'index'])->name('partner.events.index');
    Route::get('/partner/events/create', [PartnerEventController::class, 'create'])->name('partner.events.create');
    Route::post('/partner/events', [PartnerEventController::class, 'store'])->name('partner.events.store');
    Route::get('/partner/events/{event}/edit', [PartnerEventController::class, 'edit'])->name('partner.events.edit');
    Route::put('/partner/events/{event}', [PartnerEventController::class, 'update'])->name('partner.events.update');
    Route::delete('/partner/events/{event}', [PartnerEventController::class, 'destroy'])->name('partner.events.destroy');
});
Route::get('/login', [MemberAuthController::class, 'showLogin'])->name('login');
Route::get('/login/google', [MemberAuthController::class, 'redirectToGoogle'])->name('member.login.google');
Route::get('/login/google/callback', [MemberAuthController::class, 'handleGoogleCallback'])->name('member.login.google.callback');
Route::get('/auth/google/callback', [MemberAuthController::class, 'handleGoogleCallback']);
Route::post('/login', [MemberAuthController::class, 'login'])->name('member.login.post');
Route::post('/member/logout', [MemberAuthController::class, 'logout'])->name('member.logout');
Route::get('/dashboard', [MemberAuthController::class, 'dashboard'])->middleware('auth')->name('member.dashboard');
Route::get('/my-ticket', [EventController::class, 'ticket'])->name('ticket');
Route::post('/midtrans/callback', [\App\Http\Controllers\MidtransWebhookController::class, 'handle']);

// Grouping untuk URL berawalan /admin
Route::prefix('admin')->name('admin.')->group(function () {
    // Rute Login bebas akses
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Mengamankan Route Administrasi di balik tembok (Middleware)
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::resource('events', EventAdminController::class);
        Route::resource('categories', CategoryAdminController::class);
        Route::resource('partners', PartnerAdminController::class);
        Route::post('partners/{partner}/approve', [PartnerAdminController::class, 'approve'])->name('partners.approve');
        Route::resource('reviews', AdminReviewController::class)->only(['index', 'update', 'destroy']);
        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    });
});
