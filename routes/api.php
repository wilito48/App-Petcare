<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ReniecController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Agregar esta nueva ruta para buscar por DNI
Route::get('reniec/buscar/{dni}', [ReniecController::class, 'buscarPorDni']);
Route::get('reniec/buscar-por-nombre/{nombre}', [ReniecController::class, 'buscarPorNombre']);
Route::get('reniec/buscar-apellidos/{apellidoPaterno}/{apellidoMaterno?}', [ReniecController::class, 'buscarPorApellidos']);
