<?php

use App\Models\Menu;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\{
    MenuController,
    OrderController,
    DiscountController,
    PaymentController,
    CommentController
};
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// صفحه اصلی → ریدایرکت به login یا داشبورد
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->is_admin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }

    $menus = Menu::where('is_active', 1)->get();
    return view('welcome', compact('menus'));
})->name('welcome');


// Auth routes (login, register, logout, reset password)
Auth::routes();

// Login و Register سفارشی (اگه نیاز داری override کنی)
Route::get('/login', [LoginController::class,'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class,'login']);
Route::post('/logout', [LoginController::class,'logout'])->name('logout');

Route::get('/register', [RegisterController::class,'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class,'register']);

// --------------------
// User-only routes
// --------------------
Route::middleware('auth')->group(function () {
    // نمایش منو و سفارش
    Route::resource('menus', MenuController::class)->only(['index','show']);
    Route::resource('orders', OrderController::class)->only(['index','store']);

    // پرداخت
    Route::get('/payments', [PaymentController::class,'index'])->name('payments.index');
    Route::post('/payments/{order}/pay', [PaymentController::class,'pay'])->name('payments.pay');
    Route::post('/orders/{order}/pay/confirm', [OrderController::class,'confirm'])->name('orders.confirm');

    // کامنت‌گذاری
    Route::post('/menus/{menu}/comment', [CommentController::class,'store'])->name('comments.store');
});

// --------------------
// Admin-only routes
// --------------------
Route::prefix('admin')->middleware(['auth','can:isAdmin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('discounts', DiscountController::class);

    Route::prefix('reports')->group(function () {
        Route::get('/', fn() => view('admin.reports.index'))->name('reports.index');
        Route::get('/orders', [ReportController::class,'ordersByStatus'])->name('reports.orders');
        Route::get('/top-menus', [ReportController::class,'topMenus'])->name('reports.topMenus');
        Route::get('/payments', [ReportController::class,'paymentsSummary'])->name('reports.payments');
    });
});

// --------------------
// User dashboard
// --------------------
Route::get('/dashboard', function () {
    return view('user.dashboard');
})->name('user.dashboard')->middleware('auth');
