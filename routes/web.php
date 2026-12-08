<?php

use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog-varian', [KatalogController::class, 'index'])->name('katalog');
Route::view('/lokasi-toko', 'lokasi')->name('lokasi');
Route::view('/kontak', 'kontak')->name('kontak');

// Kritik & Saran (Publik + User)
Route::get('/kritik-saran', [FeedbackController::class, 'index'])->name('feedback.index');
Route::post('/kritik-saran', [FeedbackController::class, 'store'])->name('feedback.store');

// Auth Routes
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout')->middleware('auth');

// User Account & Chat Routes
Route::middleware('auth')->group(function () {
    Route::get('/akun', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/akun', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/akun/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/chat/messages', [ChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/messages', [ChatController::class, 'store'])->name('chat.send');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/produk', AdminProductController::class)->except(['show']);

    Route::get('/kritik-saran', [AdminFeedbackController::class, 'index'])->name('feedback.index');
    Route::patch('/kritik-saran/{feedback}/read', [AdminFeedbackController::class, 'markRead'])->name('feedback.read');
    Route::delete('/kritik-saran/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('feedback.destroy');

    Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/threads', [AdminChatController::class, 'threads'])->name('chat.threads');
    Route::get('/chat/{user}/messages', [AdminChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/{user}', [AdminChatController::class, 'reply'])->name('chat.reply');
});
