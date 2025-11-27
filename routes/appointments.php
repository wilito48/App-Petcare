<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;

/*
|--------------------------------------------------------------------------
| Rutas de Citas (Appointments)
|--------------------------------------------------------------------------
| Sistema completo de gestión de citas médicas
*/

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Listado y Calendario
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/calendar', [AppointmentController::class, 'calendarView'])->name('appointments.calendar');
    Route::get('/appointments/calendar/events', [AppointmentController::class, 'calendarEvents'])->name('appointments.calendar.events');
    
    // CRUD
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->middleware('throttle:critical')
        ->name('appointments.store');
    
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::patch('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    
    // Flujo de Estados (solo admin/vet)
    Route::middleware('role:admin|vet')->group(function () {
        Route::post('/appointments/{appointment}/confirmar', [AppointmentController::class, 'confirmar'])->name('appointments.confirmar');
        Route::post('/appointments/{appointment}/checkin', [AppointmentController::class, 'checkin'])->name('appointments.checkin');
        Route::post('/appointments/{appointment}/finalizar', [AppointmentController::class, 'finalizar'])->name('appointments.finalizar');
        Route::post('/appointments/{appointment}/no-show', [AppointmentController::class, 'noShow'])->name('appointments.noshow');
    });
    
    // Cancelar (todos pueden, la Policy decide)
    Route::post('/appointments/{appointment}/cancelar', [AppointmentController::class, 'cancelar'])->name('appointments.cancelar');
    
    // Slots disponibles por veterinario (AJAX)
    Route::get('/vets/{vet}/slots', [AppointmentController::class, 'slots'])->name('appointments.slots');
});
