<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;

// Открытые страницы
Route::get('/', [MainController::class, 'index']);
Route::get('/gallery/{id}', [MainController::class, 'gallery']);

Route::get('/about', function () {
    return view('about');
});

Route::get('/contacts', function () {
    $contacts = [
        ['type' => 'Телефон', 'value' => '+7 (999) 123-45-67'],
        ['type' => 'Email',   'value' => 'info@example.com'],
        ['type' => 'Адрес',   'value' => 'г. Москва, ул. Примерная, д. 1'],
    ];

    return view('contacts', ['contacts' => $contacts]);
});

// Регистрация и вход
Route::get('/signin', [AuthController::class, 'create']);
Route::post('/signin', [AuthController::class, 'registration']);
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/welcome', fn () => view('welcome'));

// Только для авторизованных (права дальше проверяют шлюзы и политики)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications/{id}', [NotificationController::class, 'read']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);

    Route::post('/articles/{article}/comments', [CommentController::class, 'store']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    Route::get('/comments/moderation', [CommentController::class, 'moderation']);
    Route::post('/comments/{comment}/approve', [CommentController::class, 'approve']);
    Route::delete('/comments/{comment}/reject', [CommentController::class, 'reject']);
});

// Просмотр новостей доступен всем
Route::resource('articles', ArticleController::class)
    ->only(['index', 'show'])
    ->middlewareFor('show', 'log.article');