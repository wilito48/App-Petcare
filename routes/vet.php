<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vet\DashboardController;

/*
|--------------------------------------------------------------------------
| Rutas de Veterinario
|--------------------------------------------------------------------------
| Dashboard y funcionalidades específicas para veterinarios
*/

Route::middleware(['auth', 'verified', 'role:vet'])
    ->prefix('vet')
    ->name('vet.')
    ->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Aquí se pueden agregar más módulos específicos del veterinario
    });
