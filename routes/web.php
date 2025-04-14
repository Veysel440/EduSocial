<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GraduateController;
use App\Http\Controllers\EducatorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TweetController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\AdminCommentController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Auth;


Auth::routes();

Route::middleware(['auth', 'role:öğrenci'])->group(function () {
    Route::get('/student/dashboard', [StudentController::class, 'dashboard']);
});

Route::middleware(['auth', 'role:mezun'])->group(function () {
    Route::get('/graduate/dashboard', [GraduateController::class, 'dashboard']);
});


Route::middleware(['auth', 'role:eğitimci'])->group(function () {
    Route::get('/educator/dashboard', [EducatorController::class, 'dashboard']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('profile/{userId}/edit', [ProfileController::class, 'editProfile'])->name('profile.edit');
    Route::put('profile/{userId}', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');

Route::get('/home', function () {
    return view('home.index');
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

Route::post('/comments/store', [CommentController::class, 'store'])->name('comments.store');

Route::post('/posts/like', [TweetController::class, 'toggleLike'])->name('posts.like');


Route::middleware('auth')->group(function () {
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks');
    Route::post('/bookmarks', [BookmarkController::class, 'store'])->name('bookmarks.store');
    Route::delete('/bookmarks/{id}', [BookmarkController::class, 'destroy'])->name('bookmarks.destroy');
});

Route::post('/posts/bookmark', [PostController::class, 'toggleBookmark'])->name('posts.bookmark');
Route::post('/posts/bookmark', [BookmarkController::class, 'toggleBookmark'])->name('posts.bookmark');


Route::get('/explore', [ExploreController::class, 'index'])->name('explore');
Route::post('/explore/search', [ExploreController::class, 'search'])->name('explore.search');

Route::post('/posts/{posts}/like', [LikeController::class, 'like'])->name('posts.like');

Route::get('/profile/{posts}', [PostController::class, 'edit'])->name('posts.edit');
Route::put('/posts/{postId}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/posts/{postId}', [PostController::class, 'destroy'])->name('posts.delete');

Route::get('/admin', function () {
    return view('admin.index');
})->name('admin');

Route::post('logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function() {
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{id}', [UserController::class, 'destroy'])->name('users.delete');
});


Route::prefix('admin')->name('admin.')->middleware('auth')->group(function() {
    Route::get('posts/create', [AdminPostController::class, 'create'])->name('posts.create');
    Route::post('posts', [AdminPostController::class, 'store'])->name('posts.store');
    Route::get('posts', [AdminPostController::class, 'index'])->name('posts.index');
    Route::get('posts/edit/{id}', [AdminPostController::class, 'edit'])->name('posts.edit');
    Route::put('posts/{id}', [AdminPostController::class, 'update'])->name('posts.update');
    Route::delete('posts/{id}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
});


Route::prefix('admin')->name('admin.')->middleware('auth')->group(function() {
    Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::post('comments', [AdminCommentController::class, 'store'])->name('comments.store');
    Route::get('comments/edit/{id}', [AdminCommentController::class, 'edit'])->name('comments.edit');
    Route::put('comments/{id}', [AdminCommentController::class, 'update'])->name('comments.update');
    Route::delete('comments/{id}', [AdminCommentController::class, 'destroy'])->name('comments.delete');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/{id}/mark-as-read', [MessageController::class, 'markAsRead']);
});

Route::get('/messages/search-users', [MessageController::class, 'searchUsers'])->name('messages.search-users');
Route::post('/post/{postId}/like', [PostController::class, 'like'])->name('posts.like');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/edit', [AdminNotificationController::class, 'edit'])->name('notifications.edit');
    Route::post('/notifications/{id}', [AdminNotificationController::class, 'update'])->name('notifications.update');
    Route::delete('/notifications/{id}', [AdminNotificationController::class, 'destroy'])->name('notifications.delete');
});

Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
