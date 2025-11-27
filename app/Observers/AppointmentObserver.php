<?php

namespace App\Observers;

use App\Models\Appointment;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AppointmentObserver
{
    /**
     * Handle the Appointment "created" event.
     */
    public function created(Appointment $appointment)
    {
        $this->log($appointment, 'CREAR', 'Cita creada');
    }

    /**
     * Handle the Appointment "updated" event.
     */
    public function updated(Appointment $appointment)
    {
        // Detectar cambios importantes
        $changes = [];
        if ($appointment->isDirty('estado')) {
            $changes[] = "Estado: {$appointment->getOriginal('estado')} -> {$appointment->estado}";
        }
        if ($appointment->isDirty('inicio')) {
            $changes[] = "Fecha: {$appointment->getOriginal('inicio')} -> {$appointment->inicio}";
        }

        $description = empty($changes) ? 'Cita actualizada' : implode(', ', $changes);

        $this->log($appointment, 'ACTUALIZAR', $description);
    }

    /**
     * Handle the Appointment "deleted" event.
     */
    public function deleted(Appointment $appointment)
    {
        $this->log($appointment, 'ELIMINAR', 'Cita eliminada permanentemente');
    }

    /**
     * Helper para guardar el log
     */
    private function log(Appointment $appointment, string $action, string $description)
    {
        if (Auth::check()) {
            AuditLog::create([
                'user_id'        => Auth::id(),
                'appointment_id' => $appointment->id,
                'action'         => $action,
                'description'    => $description,
            ]);
        }
    }
}
