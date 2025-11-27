<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{DashboardController, OrderController};
use App\Http\Controllers\CompanyController;

/*
|--------------------------------------------------------------------------
| Rutas de Administrador
|--------------------------------------------------------------------------
| Todas las rutas con prefijo /admin y middleware role:admin
*/

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // También disponible en /inicio (legacy)
        Route::get('/inicio', [DashboardController::class, 'index'])->name('home');
        
        // Gestión de Pedidos Online
        Route::prefix('pedidos')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('orders.index');
            Route::get('/{order}', [OrderController::class, 'show'])->name('orders.show');
            Route::post('/{order}/aprobar', [OrderController::class, 'approve'])->name('orders.approve');
            Route::post('/{order}/rechazar', [OrderController::class, 'reject'])->name('orders.reject');
        });
        
        // Configuración de Empresa
        Route::get('/empresa', [CompanyController::class, 'edit'])->name('company.settings');
        Route::post('/empresa', [CompanyController::class, 'update'])->name('company.update');
    });
