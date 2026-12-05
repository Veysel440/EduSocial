<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// bootstrap/app.php: prefix /yonetim, ad öneki admin., middleware auth + can:access-admin.

Route::get('/', DashboardController::class)->name('dashboard');

Route::get('/kullanicilar', [UserController::class, 'index'])->name('users.index');
Route::get('/kullanicilar/{user}', [UserController::class, 'edit'])->name('users.edit');
Route::put('/kullanicilar/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('/kullanicilar/{user}', [UserController::class, 'destroy'])->name('users.destroy');
Route::put('/kullanicilar/{user}/askiya-al', [UserController::class, 'suspend'])->name('users.suspend');
Route::delete('/kullanicilar/{user}/askiya-al', [UserController::class, 'unsuspend'])->name('users.unsuspend');

Route::get('/sikayetler', [ReportController::class, 'index'])->name('reports.index');
Route::post('/sikayetler/{type}/{id}/karar', [ReportController::class, 'decide'])->whereNumber('id')->name('reports.decide');
Route::get('/kayitlar', AuditLogController::class)->name('audit');

Route::get('/gonderiler', [ContentController::class, 'posts'])->name('posts.index');
Route::delete('/gonderiler/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
Route::get('/yorumlar', [ContentController::class, 'comments'])->name('comments.index');
Route::delete('/yorumlar/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
