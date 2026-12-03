<?php

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Simple Library Management System (API Only)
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
