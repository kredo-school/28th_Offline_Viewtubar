<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CreatorPageController;
use App\Http\Controllers\CreatorProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::view('/', 'home')->name('home');

// 必要に応じて残す（他画面やナビゲーションで使っている場合）
Route::get('/', [HomeController::class, 'index'])->name('home.index');

// 新規登録・ログイン
Auth::routes();

// クリエイター閲覧ページ（一般閲覧）
Route::get('/creators/{id}', [CreatorPageController::class, 'show'])->name('creators.show');

// ユーザー詳細ページ
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

// ログイン必須ルート
Route::middleware('auth')->group(function () {

    Route::post('/creators/{creator}/follow', [CreatorPageController::class, 'follow'])->name('creators.follow');
    Route::delete('/creators/{creator}/follow', [CreatorPageController::class, 'unfollow'])->name('creators.unfollow');
    Route::get('/creators/{creator}/studio', [CreatorPageController::class, 'studio'])->name('creators.studio');

    Route::controller(CreatorProfileController::class)->group(function () {
        Route::get('/profile/edit', 'edit')->name('profile.edit');
        Route::put('/profile', 'update')->name('profile.update');
    });

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('profile.index');
        // フォロワー一覧・フォロー中一覧
        Route::get('/profile/followers', 'followers')->name('profile.followers');
        Route::get('/profile/following', 'following')->name('profile.following');
    });

    Route::controller(ChatController::class)->group(function () {
        Route::get('/messages', 'index')->name('messages.index');
        Route::post('/messages', 'store')->name('messages.store');
    });

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/home', 'home')->name('home');
        Route::get('/contents', 'contents')->name('contents');
        Route::get('/messages', 'messages')->name('messages');
        Route::get('/users', 'users')->name('users');
    });
});
