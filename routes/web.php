<?php
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index']);
Route::get('/gallery/{id}', [MainController::class, 'gallery']);

Route::get('/about', function () {
    return view('about');
});

Route::get('/contacts', function () {
    $contacts = [
        ['type' => 'Телефон', 'value' => '+7 (999) 666-88-67'],
        ['type' => 'Email',   'value' => 'gfasdf@tutamail.com'],
        ['type' => 'Адрес',   'value' => 'г. Москва, ул. Первомайская, д. 11'],
    ];

    return view('contacts', ['contacts' => $contacts]);
});
Route::get('/signin', [AuthController::class, 'create']);
Route::post('/signin', [AuthController::class, 'registration']);
Route::get('/articles', [ArticleController::class, 'index']);