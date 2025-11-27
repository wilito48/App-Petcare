<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\{PetController, TreatmentController, OrderController};

/*
|--------------------------------------------------------------------------
| Rutas de Cliente
|--------------------------------------------------------------------------
| Todas las rutas con prefijo /client y middleware role:client
*/

Route::middleware(['auth', 'verified', 'role:client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Gestión de Mascotas
        Route::patch('/pets/{pet}/rename', [PetController::class, 'rename'])->name('pets.rename');
        
        // Historial Médico
        Route::get('/treatments', [TreatmentController::class, 'clientTreatments'])->name('treatments');
        Route::get('/vaccinations', [TreatmentController::class, 'clientVaccinations'])->name('vaccinations');
    });

// Pedidos del Cliente (sin prefijo client. para compatibilidad con el layout)
Route::middleware(['auth', 'verified', 'role:client'])->group(function () {
    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/crear', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/pedidos', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
});
