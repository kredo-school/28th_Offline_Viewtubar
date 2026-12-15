<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CreatorPageController;
use App\Http\Controllers\CreatorProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;


<<<<<<< HEAD
Route::get('/', [HomeController::class, 'index'])->name('home');
=======

Route::view('/', 'home')->name('home');
>>>>>>> master

// 必要に応じて残す（他画面やナビゲーションで使っている場合）
Route::get('/home', [HomeController::class, 'index'])->name('home.index');

// 新規登録・ログイン
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');


Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// クリエイター閲覧ページ（一般閲覧）
Route::get('/creators/{id}', [CreatorPageController::class, 'show'])->name('creators.show');

// ユーザー詳細ページ
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

// ログイン必須ルート
Route::middleware('auth')->group(function () {
    Route::get('/creators/{creator}/studio', [CreatorPageController::class, 'studio'])->name('creators.studio');

    Route::get('/profile/edit', [CreatorProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [CreatorProfileController::class, 'update'])->name('profile.update');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    // フォロワー一覧・フォロー中一覧
    Route::get('/profile/followers', [ProfileController::class, 'followers'])->name('profile.followers');
    Route::get('/profile/following', [ProfileController::class, 'following'])->name('profile.following');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
});
   
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/home', [AdminController::class, 'home'])->name('home');
    Route::get('/contents', [AdminController::class, 'contents'])->name('contents');
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
});