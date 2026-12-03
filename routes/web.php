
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

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    // Verificación 2FA.
    Route::get('/verify-otp', [AuthController::class, 'showOtp'])
        ->name('otp.form');

    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
        ->middleware('throttle:5,1')
        ->name('otp.verify');
});

// Rutas para usuarios autenticados.
Route::middleware('auth')->group(function () {

    // Catálogo principal.
    Route::get('/catalogo', function () {
        $user = auth()->user();

        return view('catalogo.index', [
            'canManageCategories' => $user->can(
                'create',
                \App\Models\Category::class
            ),
            'canManageProducts' => $user->can(
                'create',
                \App\Models\Product::class
            ),
            'canPurchaseProducts' => $user->isClient(),
        ]);
    })->name('catalogo.panel');

    // Dashboard.
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Cerrar sesión.
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // CRUD web de categorías y productos.
    Route::prefix('catalogo')
        ->name('catalogo.')
        ->group(function () {

            Route::resource('categorias', CategoryController::class)
                ->parameters([
                    'categorias' => 'category',
                ]);

            Route::resource('productos', ProductController::class)
                ->parameters([
                    'productos' => 'product',
                ]);
        });

    // Ventas.
    Route::get('/ventas', [SaleController::class, 'index'])
        ->name('sales.index');

    Route::get('/ventas/crear', [SaleController::class, 'create'])
        ->name('sales.create');

    Route::post('/ventas', [SaleController::class, 'store'])
        ->block(30, 10)
        ->name('sales.store');

    Route::get('/ventas/{sale}', [SaleController::class, 'show'])
        ->name('sales.show');

    Route::patch('/ventas/{sale}/validar', [SaleController::class, 'validateSale'])
        ->name('sales.validate');

    // Tickets.
    Route::post('/sales/{sale}/ticket', [TicketController::class, 'generate'])
        ->name('tickets.generate');

    Route::get('/tickets/{ticket}/download', [TicketController::class, 'download'])
        ->name('tickets.download');
});
