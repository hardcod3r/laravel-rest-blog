<?php

declare(strict_types=1);

use App\Interface\Http\Controllers\Api\AuthController;
use App\Interface\Http\Controllers\Api\CategoryController;
use App\Interface\Http\Controllers\Api\CommentController;
use App\Interface\Http\Controllers\Api\PostController;
use App\Interface\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::get('posts', [PostController::class, 'index']);
Route::get('posts/{id}/{slug}', [PostController::class, 'show']);
Route::get('categories', [CategoryController::class, 'index']);

Route::get('users/{userId}/posts', [UserController::class, 'posts']);
Route::get('users/{userId}/comments', [UserController::class, 'comments']);

Route::middleware('auth:sanctum')->group(function() {
    Route::post('posts', [PostController::class, 'store']);
    Route::put('posts/{id}', [PostController::class, 'update']);
    Route::delete('posts/{id}', [PostController::class, 'destroy']);
    Route::post('posts/{postId}/comments', [CommentController::class, 'store']);
});
Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);
