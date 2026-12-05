<?php

use App\Http\Controllers\BlockController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Route;

// Giriş, kayıt, çıkış ve parola sıfırlama rotaları Fortify'dan gelir (/login, /register, /logout, /forgot-password).

Route::view('/', 'welcome')->middleware('guest')->name('welcome');
Route::get('/tasarim', DesignController::class)->name('design');

// Doğrulanmamış e-postayla yalnız doğrulama ekranı ve çıkış açıktır (M48).
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/akis', FeedController::class)->name('feed');
    Route::get('/kesfet', [ExploreController::class, 'index'])->name('explore');
    Route::get('/kesfet/kisiler', [ExploreController::class, 'people'])->middleware('throttle:search')->name('people.search');
    Route::get('/defterim', BookmarkController::class)->name('bookmarks');

    Route::middleware('throttle:writes')->group(function () {
        Route::post('/gonderiler', [PostController::class, 'store'])->name('posts.store');
        Route::put('/gonderiler/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::post('/gonderiler/{post}/yorumlar', [CommentController::class, 'store'])->name('comments.store');
        Route::post('/mesajlar/{user}', [MessageController::class, 'store'])->name('messages.store');
        Route::post('/bildir', [ReportController::class, 'store'])->name('reports.store');
    });

    Route::get('/gonderiler/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/gonderiler/{post}/duzenle', [PostController::class, 'edit'])->name('posts.edit');
    Route::delete('/gonderiler/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::delete('/yorumlar/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::middleware('throttle:reactions')->controller(ReactionController::class)->group(function () {
        Route::put('/gonderiler/{post}/begeni', 'like')->name('posts.like');
        Route::delete('/gonderiler/{post}/begeni', 'unlike')->name('posts.unlike');
        Route::put('/gonderiler/{post}/defter', 'bookmark')->name('posts.bookmark');
        Route::delete('/gonderiler/{post}/defter', 'unbookmark')->name('posts.unbookmark');
    });

    Route::middleware('throttle:reactions')->controller(BlockController::class)->group(function () {
        Route::put('/profil/{user}/engel', 'store')->name('blocks.store');
        Route::delete('/profil/{user}/engel', 'destroy')->name('blocks.destroy');
    });

    Route::get('/aile', [FamilyController::class, 'index'])->name('family.index');
    Route::post('/aile/davet', [FamilyController::class, 'invite'])->middleware('throttle:writes')->name('family.invite');
    Route::post('/aile/baglan', [FamilyController::class, 'redeem'])->middleware('throttle:guardian-code')->name('family.redeem');
    Route::delete('/aile/{link}', [FamilyController::class, 'destroy'])->name('family.destroy');

    Route::get('/bildirimler', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/bildirimler/okundu', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/bildirimler/{notification}/okundu', [NotificationController::class, 'read'])->name('notifications.read');

    Route::get('/mesajlar', [MessageController::class, 'index'])->name('messages.index');

    Route::get('/profil/duzenle', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profil/engellenenler', [BlockController::class, 'index'])->name('blocks.index');
    Route::get('/profil/guvenlik', [SecurityController::class, 'show'])->middleware('password.confirm')->name('profile.security');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profil/{user}', [ProfileController::class, 'show'])->name('profile.show');
});
