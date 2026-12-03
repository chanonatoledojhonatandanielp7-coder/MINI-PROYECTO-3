<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

// Inicio y cierre de sesión.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
});

// Rutas para usuarios autenticados.
Route::middleware('auth')->group(function () {
    
Route::get('/catalogo', function () {
    $user = auth()->user();

    return view('catalogo.index', [
        'canManageCategories' => $user->isAdmin() || $user->isManager(),
        'canManageProducts' => $user->isClient(),
    ]);
})->name('catalogo.panel');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Catálogo de categorías y productos.
    Route::prefix('catalogo')
        ->name('catalogo.')
        ->group(function () {

            Route::apiResource('categorias', CategoryController::class)
                ->parameters(['categorias' => 'category']);

            Route::apiResource('productos', ProductController::class)
                ->parameters(['productos' => 'product']);
        });
});
