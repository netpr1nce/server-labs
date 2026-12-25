<?php

use App\Http\Controllers\API\ArticleController;
use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/signin', [AuthController::class, 'registration']);
Route::post('/login', [AuthController::class, 'authenticate']);

Route::apiResource('articles', ArticleController::class)
    ->only(['index', 'show'])
    ->names('api.articles')
    ->middlewareFor('show', 'log.article');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('articles', ArticleController::class)
        ->except(['index', 'show'])
        ->names('api.articles');
});