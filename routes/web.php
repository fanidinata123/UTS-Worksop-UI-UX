<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SnapController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminBookController;
use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminOrderController;

// ── PUBLIC ──────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login',     [LoginController::class,    'showForm'])->name('login');
Route::post('/login',    [LoginController::class,    'login']);
Route::post('/logout',   [LoginController::class,    'logout'])->name('logout');
Route::get('/register',  [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/katalog',           [BookController::class,    'index'])->name('books.index');
Route::get('/katalog/{book}',    [BookController::class,    'show'])->name('books.show');
Route::get('/artikel',           [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{article}', [ArticleController::class, 'show'])->name('articles.show');

// Midtrans Webhook
Route::post('/midtrans/notification', [SnapController::class, 'notification'])->name('midtrans.notification');

// ── USER (login required) ────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/keranjang',                  [CartController::class,  'index'])->name('cart.index');
    Route::post('/keranjang/tambah',          [CartController::class,  'add'])->name('cart.add');
    Route::patch('/keranjang/{id}',           [CartController::class,  'update'])->name('cart.update');
    Route::delete('/keranjang/{id}',          [CartController::class,  'remove'])->name('cart.remove');
    Route::get('/pembayaran',                 [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/pembayaran',                [OrderController::class, 'store'])->name('order.store');
    Route::post('/pembayaran/token',          [SnapController::class,  'getToken'])->name('order.snap-token');
    Route::post('/pembayaran/update-status',  [SnapController::class,  'updateStatus'])->name('order.update-status');
    Route::get('/history',                    [OrderController::class, 'history'])->name('order.history');
    Route::patch('/history/{order}/cancel',   [OrderController::class, 'cancel'])->name('order.cancel');

    // Ulasan buku
    Route::post('/katalog/{book}/ulasan', [BookController::class, 'review'])->name('books.review');
});

// ── ADMIN ─────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                   [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('books',    AdminBookController::class);
    Route::resource('articles', AdminArticleController::class);
    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::resource('orders',   AdminOrderController::class)->only(['index', 'show', 'update']);
});