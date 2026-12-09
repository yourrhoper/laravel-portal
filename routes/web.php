<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MainController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PostVideoController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\CategoryController as SiteCategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController as SitePostController; // публичный контроллер: псевдоним, чтобы имена не совпали
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TagController as SiteTagController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// клиентская часть: главная, страница статьи, категория, тег
Route::get('/', [SitePostController::class, 'index'])->name('home');
Route::get('/article/{slug}', [SitePostController::class, 'show'])->name('posts.single');
Route::post('/article/{post:slug}/comments', [CommentController::class, 'store'])
    ->middleware(['auth', 'throttle:10,1']) // только авторизованные пользователи
    ->name('posts.comments.store'); // редирект на загрузку комментов
Route::get('/category/{slug}', [SiteCategoryController::class, 'show'])->name('categories.single');
Route::get('/tag/{slug}', [SiteTagController::class, 'show'])->name('tags.single');
Route::get('/search', [SearchController::class, 'index'])->name('search');

// админка: только для вошедших пользователей с is_admin = 1
Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {
    Route::get('/', [MainController::class, 'index'])->name('admin.index');
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class);
    Route::post('/posts/upload-image', [PostController::class, 'uploadImage'])->name('posts.upload-image');
    Route::post('/posts/upload-video', PostVideoController::class)->name('posts.upload-video');
    Route::resource('posts', PostController::class);
});

// регистрация и вход: только для гостей (вошедших перенаправит на главную)
Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [UserController::class, 'create'])->name('register.create');
    Route::post('/register', [UserController::class, 'store'])->name('register.store');
    Route::get('/login', [UserController::class, 'loginForm'])->name('login.create');
    Route::post('/login', [UserController::class, 'login'])->name('login');
});

// выход: только для вошедших
Route::get('/logout', [UserController::class, 'logout'])->name('logout')->middleware('auth');
