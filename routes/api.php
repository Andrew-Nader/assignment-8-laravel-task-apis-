<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CategoryController;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Assignment 8: Simple Library Management System
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return response()->json([
        'status' => true,
        'message' => 'Simple Library Management System REST API is running.',
        'database' => [
            'users_count' => User::count(),
            'categories_count' => Category::count(),
            'books_count' => Book::count(),
        ],
        'endpoints' => [
            'authentication' => [
                'register' => 'POST /api/register',
                'login' => 'POST /api/login',
                'profile' => 'GET /api/profile (auth:sanctum)',
                'logout' => 'POST /api/logout (auth:sanctum)',
            ],
            'categories_crud' => [
                'list' => 'GET /api/categories (auth:sanctum)',
                'create' => 'POST /api/categories (auth:sanctum)',
                'show' => 'GET /api/categories/{id} (auth:sanctum)',
                'update' => 'PUT /api/categories/{id} (auth:sanctum)',
                'delete' => 'DELETE /api/categories/{id} (auth:sanctum)',
            ],
            'books_crud_and_bonus' => [
                'list_paginated' => 'GET /api/books?page=1 (auth:sanctum)',
                'search_by_title' => 'GET /api/books?search={title} (auth:sanctum)',
                'filter_by_category' => 'GET /api/books?category_id={id} (auth:sanctum)',
                'create' => 'POST /api/books (auth:sanctum)',
                'show' => 'GET /api/books/{id} (auth:sanctum)',
                'update' => 'PUT /api/books/{id} (auth:sanctum)',
                'delete' => 'DELETE /api/books/{id} (auth:sanctum)',
            ],
        ],
    ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
});

// 1. Public Authentication Endpoints
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Protected Endpoints (auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Authentication (Get user profile & Logout)
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::get('/user', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Categories CRUD
    Route::apiResource('categories', CategoryController::class);

    // Books CRUD (with Bonus: Search by title, Pagination, Filter by category)
    Route::apiResource('books', BookController::class);
});
