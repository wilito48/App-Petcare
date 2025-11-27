<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{ShopController, CartController};

/*
|--------------------------------------------------------------------------
| Rutas de Tienda Online
|--------------------------------------------------------------------------
| Catálogo público y carrito de compras
*/

// Catálogo Público (sin autenticación)
Route::get('/tienda', [ShopController::class, 'index'])->name('shop.index');
Route::get('/tienda/{product}', [ShopController::class, 'show'])->name('shop.show');

// Carrito (requiere autenticación)
Route::middleware(['auth', 'verified'])->prefix('carrito')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::get('/items', [CartController::class, 'getItems'])->name('cart.items');
    Route::post('/agregar', [CartController::class, 'add'])->name('cart.add');
    Route::post('/actualizar', [CartController::class, 'update'])->name('cart.update');
    Route::post('/eliminar', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/vaciar', [CartController::class, 'clear'])->name('cart.clear');
});
