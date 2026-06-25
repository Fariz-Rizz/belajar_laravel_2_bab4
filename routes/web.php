<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;

require __DIR__.'/auth.php';

// ROUTE PARAMETERS
Route::get('/users/{id}', function (int $id) {
    return "User ID: {$id}";
});

Route::get('/users/{id}/posts/{postId?}', function (
    int $id,
    ?int $postId = null
) {
    if ($postId) {
        return "Post #{$postId} milik User #{$id}";
    }
    return "Semua post milik User #{$id}";
});

// ADMIN ROUTES
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');
        Route::get('/users', fn () => 'Admin Users')
            ->name('users');
    });

// RESOURCE ROUTES
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class)
    ->only(['index','create', 'store','edit','update', 'destroy']);
Route::resource('orders', OrderController::class)
    ->except(['create', 'edit']);

// NESTED RESOURCE
Route::resource(
    'categories.products',
    CategoryProductController::class
)->only(['index', 'create', 'store']);

// REDIRECT & FALLBACK
Route::redirect('/old-url', '/new-url', 301);
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');
        Route::get('/users', fn () => 'Admin Users')
            ->name('users');
    });
