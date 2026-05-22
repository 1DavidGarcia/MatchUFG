<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Match E-commerce (Monolito MVC)
|--------------------------------------------------------------------------
| Seguridad:
|   - 'guest'      → Solo usuarios NO autenticados (login, registro)
|   - 'auth'       → Solo usuarios autenticados
|   - 'role:admin' → Solo usuarios con el rol admin (RoleMiddleware)
|--------------------------------------------------------------------------
*/
Route::get('/', static fn () => redirect('/login'))->name('home');

// ─── Autenticación (solo invitados) ───────────────────────────────────────────
Route::middleware('guest')->group(static function (): void {
    // Login
    Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',  [AuthController::class, 'login'])->name('login.submit');

    // Registro
    Route::get('/registro',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

// ─── Logout (solo autenticados, método POST para proteger contra CSRF) ────────
Route::post('/logout', [AuthController::class, 'logout'])
     ->name('logout')
     ->middleware('auth');

// ─── Catálogo Público (sin autenticación requerida) ───────────────────────────
Route::prefix('productos')->name('products.')->group(static function (): void {
    Route::get('/', [\App\Http\Controllers\ProductController::class, 'index'])->name('index');
    Route::get('/{slug}', [\App\Http\Controllers\ProductController::class, 'show'])
         ->where('slug', '[a-z0-9\-]+')
         ->name('show');
});

// ─── Probador Virtual IA (requiere autenticación) ─────────────────────────────
Route::post('/probador-virtual', [\App\Http\Controllers\VirtualFittingController::class, 'store'])
     ->name('virtual-fittings.store')
     ->middleware('auth');

// ─── Carrito de Compras (sesión — sin auth requerida) ───────────────────────
Route::prefix('carrito')->name('cart.')->group(static function (): void {
    Route::get('/',                        [\App\Http\Controllers\CartController::class, 'index'])->name('index');
    Route::post('/agregar',                [\App\Http\Controllers\CartController::class, 'add'])->name('add');
    Route::post('/eliminar/{productId}',   [\App\Http\Controllers\CartController::class, 'remove'])->name('remove');
    Route::post('/vaciar',                 [\App\Http\Controllers\CartController::class, 'clear'])->name('clear');
});

// ─── Checkout & Pagos (Wompi) ───────────────────────────────────────────────
Route::prefix('checkout')->name('checkout.')->group(static function (): void {
    Route::post('/iniciar', [\App\Http\Controllers\CheckoutController::class, 'initiate'])->name('initiate');
    Route::get('/resultado', [\App\Http\Controllers\CheckoutController::class, 'callback'])->name('callback');
});


Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(
    static function (): void {
        Route::get('/', [\App\Http\Controllers\AdminDashboardController::class, 'index'])->name('dashboard');
        
        Route::resource('categories', \App\Http\Controllers\CategoryController::class);
        Route::delete('products/{product}/images/{image}', [\App\Http\Controllers\Admin\ProductController::class, 'deleteImage'])->name('products.images.destroy');
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
        
        Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    }
);

// ─── Área de Cliente (auth + rol customer o admin) ────────────────────────────
Route::prefix('mi-cuenta')->name('account.')->middleware(['auth', 'role:customer,admin'])->group(
    static function (): void {
        Route::get('/probador', [\App\Http\Controllers\AccountController::class, 'fittings'])->name('fittings');
        Route::get('/notificaciones', [\App\Http\Controllers\FittingStatusController::class, 'index'])->name('notifications');
        Route::get('/pedidos', [\App\Http\Controllers\User\OrderController::class, 'index'])->name('orders.index');

    }
);

// ─── Fitting: Polling de notificaciones y Reintento ──────────────────────────
Route::middleware('auth')->group(static function (): void {
    Route::get('/fitting/poll',       [\App\Http\Controllers\FittingStatusController::class, 'poll'])->name('fitting.poll');
    Route::post('/fitting/mark-read', [\App\Http\Controllers\FittingStatusController::class, 'markRead'])->name('fitting.mark-read');
    Route::post('/fitting/{fitting}/retry', [\App\Http\Controllers\FittingStatusController::class, 'retry'])->name('fitting.retry');
});

use App\Http\Controllers\Admin\BannerController;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {
        Route::patch('banners/{banner}/toggle', [BannerController::class, 'toggle'])
            ->name('banners.toggle');

        Route::resource('banners', BannerController::class);

        // ── Pedidos (Orders) ──────────────────────────────────────────────────
        Route::get('/pedidos', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::patch('/pedidos/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update_status');

        // ── Auditoría (Audit Logs) ───────────────────────────────────────────
        Route::get('/auditoria', [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('audit.index');
    });



