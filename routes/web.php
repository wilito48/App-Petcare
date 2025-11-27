<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// Controladores principales
use App\Http\Controllers\{
    ProfileController,
    DashboardController,
    PetController,
    OwnerController,
    ProductController,
    TreatmentController,
    UserController,
    AdoptionController,
    SaleController,
    NotificationController,
    ReportController,
    ProveedorController,
    AppointmentController
};

/*
|--------------------------------------------------------------------------
| Perfil de Usuario
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/user/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/user/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/user/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/user/profile/photo', [ProfileController::class, 'removePhoto'])->name('profile.photo.destroy');
});

/*
|--------------------------------------------------------------------------
| Verificación de correo
|--------------------------------------------------------------------------
*/
Route::get('/email/verify', fn() => view('auth.verify-email'))
    ->middleware('auth')
    ->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

/*
|--------------------------------------------------------------------------
| Landing / Inicio
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('welcome'));

/*
|--------------------------------------------------------------------------
| Dashboard Unificado (redirige según rol)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Módulos Principales (Autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Mascotas
    Route::post('/pet/{pet}/add-treatment', [PetController::class, 'addTreatment'])->name('pet.add-treatment');
    Route::delete('/pet/{pet}/{treatment}/delete-treatment', [PetController::class, 'deleteTreatment'])->name('pet.delete-treatment');
    Route::resource('pet', PetController::class);
    
    // Dueños (owner)
    Route::post('/owner', [OwnerController::class, 'store']);
    Route::patch('/owner/{owner}/{pet}', [OwnerController::class, 'update']);
    
    // Productos
    Route::resource('product', ProductController::class);
    
    // Tratamientos
    Route::resource('treatment', TreatmentController::class);
    
    // Notificaciones
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

/*
|--------------------------------------------------------------------------
| Usuarios (solo admin)
|--------------------------------------------------------------------------
*/
Route::resource('user', UserController::class)->middleware(['auth', 'role:admin']);

/*
|--------------------------------------------------------------------------
| Ventas (solo admin/vet)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin|vet'])->group(function () {
    Route::resource('sale', SaleController::class)->only(['index', 'create', 'store', 'show'])->middleware('throttle:critical');
    Route::post('/sale/{sale}/entregar', [SaleController::class, 'markAsDelivered'])->name('sale.deliver');
    Route::get('/sale/{sale}/boleta', [SaleController::class, 'generateInvoice'])->name('sale.invoice');
    Route::get('/sale/{sale}/print', [SaleController::class, 'print'])->name('sale.print');
    Route::get('/sale/{sale}/pdf', [SaleController::class, 'pdf'])->name('sale.pdf');
});

Route::post('/sale/{sale}/cancel', [SaleController::class, 'cancel'])
    ->name('sale.cancel')
    ->middleware(['auth', 'verified', 'role:admin', 'throttle:critical']);

/*
|--------------------------------------------------------------------------
| Proveedores (admin/vet)
|--------------------------------------------------------------------------
*/
Route::resource('proveedor', ProveedorController::class)
    ->middleware(['auth', 'verified', 'role:admin|vet']);

/*
|--------------------------------------------------------------------------
| Reportes (admin/vet)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin|vet'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
});

/*
|--------------------------------------------------------------------------
| Adopciones
|--------------------------------------------------------------------------
*/
// Catálogo público
Route::get('/adoptions', [AdoptionController::class, 'publicIndex'])
    ->middleware('throttle:public')
    ->name('adoption.public');

// Solicitud cliente
Route::post('/adoption', [AdoptionController::class, 'store'])
    ->name('adoption.store')
    ->middleware(['auth', 'verified', 'role:client', 'throttle:critical']);

// Listado general
Route::get('/adoption', [AdoptionController::class, 'index'])
    ->name('adoption.index')
    ->middleware(['auth', 'verified']);

// Panel admin/vet
Route::prefix('panel')->middleware(['auth', 'verified', 'role:admin|vet'])->group(function () {
    Route::post('/adoption/{adoption}/approve', [AdoptionController::class, 'approve'])->name('panel.adoption.approve');
    Route::post('/adoption/{adoption}/reject', [AdoptionController::class, 'reject'])->name('panel.adoption.reject');
    Route::get('/adoption/{adoption}', [AdoptionController::class, 'show'])->name('panel.adoption.show');
    Route::get('/adoption/{adoption}/edit', [AdoptionController::class, 'edit'])->name('panel.adoption.edit');
    Route::put('/adoption/{adoption}', [AdoptionController::class, 'update'])->name('panel.adoption.update');
    Route::delete('/adoption/{adoption}', [AdoptionController::class, 'destroy'])->name('panel.adoption.destroy');
});

// Cliente - Adopciones
Route::middleware(['auth', 'verified', 'role:client'])->group(function () {
    Route::get('/adoption/{adoption}', [AdoptionController::class, 'show'])->name('adoption.show.client');
    Route::delete('/adoption/{adoption}/cancel', [AdoptionController::class, 'cancel'])->name('adoption.cancel');
});

/*
|--------------------------------------------------------------------------
| Rutas Modulares por Rol
|--------------------------------------------------------------------------
| Se cargan archivos separados para mejor organización
*/
require __DIR__ . '/admin.php';
require __DIR__ . '/client.php';
require __DIR__ . '/vet.php';
require __DIR__ . '/appointments.php';
require __DIR__ . '/shop.php';
