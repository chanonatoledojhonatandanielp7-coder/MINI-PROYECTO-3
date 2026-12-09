
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\DashboardController;

Route::view('/', 'welcome')->name('home');

// Rutas para usuarios no autenticados.
Route::middleware('guest')->group(function () {

    // Inicio de sesión.
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    // Verificación de segundo factor (2FA).
    Route::get('/verify-otp', [AuthController::class, 'showOtp'])
        ->name('otp.form');

    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
        ->middleware('throttle:5,1')
        ->name('otp.verify');
});

// Rutas para usuarios autenticados.
Route::middleware('auth')->group(function () {

    // Panel principal del catálogo.
    Route::get('/catalogo', function () {
        $user = auth()->user();

        return view('catalogo.index', [
            'canManageCategories' => $user->isAdmin() || $user->isManager(),
            'canManageProducts' => $user->isClient(),
        ]);
    })->name('catalogo.panel');

    // Dashboard.
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Cerrar sesión.
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // CRUD de categorías y productos.
    Route::prefix('catalogo')
        ->name('catalogo.')
        ->group(function () {

            Route::apiResource('categorias', CategoryController::class)
                ->parameters(['categorias' => 'category']);

            Route::apiResource('productos', ProductController::class)
                ->parameters(['productos' => 'product']);
        });

    Route::get('/ventas', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/ventas/crear', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/ventas', [SaleController::class, 'store'])
        ->block(30, 10)
        ->name('sales.store');
    Route::get('/ventas/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::patch('/ventas/{sale}/validar', [SaleController::class, 'validateSale'])
        ->name('sales.validate');

    // Generación y descarga de tickets.
    Route::post('/sales/{sale}/ticket', [TicketController::class, 'generate'])
        ->name('tickets.generate');

    Route::get('/tickets/{ticket}/download', [TicketController::class, 'download'])
        ->name('tickets.download');
});
