<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CreatorPageController;
use App\Http\Controllers\CreatorProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WithdrawController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// トップページ（HomeController を使う場合）
Route::get('/', [HomeController::class, 'index'])->name('home');

// 新規登録・ログイン
Auth::routes();

// 一般閲覧ページ
Route::get('/creators/{creator}', [CreatorPageController::class, 'show'])->name('creators.show');
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

// ログイン必須ルート
Route::middleware('auth')->group(function () {

    Route::post('/creators/{creator}/follow', [CreatorPageController::class, 'follow'])->name('creators.follow');
    Route::delete('/creators/{creator}/follow', [CreatorPageController::class, 'unfollow'])->name('creators.unfollow');
    Route::get('/creators/{creator}/studio', [CreatorPageController::class, 'studio'])->name('creators.studio');

    // 新着情報 modal
    Route::get('/creators/{creator}/visit', [CreatorPageController::class, 'visit'])->name('creators.visit');
    // 新着情報・スケジュールのmodal
    Route::post('/creators/{creator}/news', [CreatorPageController::class, 'storeNews'])->name('creators.news.store');
    Route::patch('/creators/{creator}/news/{newsId}', [CreatorPageController::class, 'updateNews'])->name('creators.news.update');
    Route::delete('/creators/{creator}/news/{newsId}', [CreatorPageController::class, 'destroyNews'])->name('creators.news.destroy');

    // スケジュール modal
    Route::post('/creators/{creator}/schedules', [CreatorPageController::class, 'storeSchedule'])->name('creators.schedules.store');
    Route::patch('/creators/{creator}/schedules/{scheduleId}', [CreatorPageController::class, 'updateSchedule'])->name('creators.schedules.update');
    Route::delete('/creators/{creator}/schedules/{scheduleId}', [CreatorPageController::class, 'destroySchedule'])->name('creators.schedules.destroy');

    Route::controller(CreatorProfileController::class)->group(function () {
        Route::get('/profile/edit', 'edit')->name('profile.edit');
        Route::put('/profile', 'update')->name('profile.update');
    });

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('profile.index');
        Route::get('/profile/followers', 'followers')->name('profile.followers');
        Route::get('/profile/following', 'following')->name('profile.following');
    });

    Route::controller(ChatController::class)->group(function () {
        Route::get('/messages', 'index')->name('messages.index');
        Route::post('/messages', 'store')->name('messages.store');
    });

    Route::controller(NotificationController::class)->group(function () {
        Route::get('/notifications', 'index')->name('notifications.index');
    });

    // 退会手続き画面の表示/キャンセル復元
    Route::controller(WithdrawController::class)->group(function () {
        Route::get('/profile/withdraw', 'show')->name('profile.withdraw');
        Route::post('/profile/withdraw', 'requestWithdraw')->name('profile.withdraw.request');
        Route::post('/profile/withdraw/cancel', 'cancel')->name('profile.withdraw.cancel');
    });
});

// 管理画面ルート（※必要に応じて auth や管理者ミドルウェアを追加）
Route::prefix('admin')->name('admin.')->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/home', 'home')->name('home');
        Route::get('/contents', 'contents')->name('contents');
        Route::get('/messages', 'messages')->name('messages');
        Route::get('/users', 'users')->name('users');
    });
}); 
