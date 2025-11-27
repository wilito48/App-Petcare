<?php

namespace App\Services;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AppointmentService
{
    /**
     * Verifica que el vet no tenga traslapes.
     * $bufferMin: minutos de colchón entre citas.
     */
    public function assertNoOverlap(
        int $vetId,
        Carbon $inicio,
        Carbon $fin,
        int $bufferMin = 10,
        ?int $ignoreAppointmentId = null
    ): void {
        $start = (clone $inicio)->subMinutes($bufferMin);
        $end   = (clone $fin)->addMinutes($bufferMin);

        $q = Appointment::where('vet_id', $vetId)
            ->whereNotIn('estado', [
                Appointment::EST_CANC_ADMIN,
                Appointment::EST_CANC_VET,
                Appointment::EST_CANC_CLIENTE, // <- constante consistente
            ])
            ->where(function ($qq) use ($start, $end) {
                // traslape clásico
                $qq->whereBetween('inicio', [$start, $end])
                   ->orWhereBetween('fin',   [$start, $end])
                   ->orWhere(function ($q3) use ($start, $end) {
                       $q3->where('inicio', '<=', $start)
                          ->where('fin', '>=', $end);
                   });
            });

        if ($ignoreAppointmentId) {
            $q->where('id', '!=', $ignoreAppointmentId);
        }

        if ($q->exists()) {
            throw ValidationException::withMessages([
                'inicio' => 'El veterinario ya tiene una cita en ese rango (considerando un buffer de '.$bufferMin.' min).'
            ]);
        }
    }

    /**
     * Genera slots para un vet en una fecha.
     * Puedes adaptar horario por vet/agenda en DB si lo deseas.
     */
    public function generateSlots(int $vetId, Carbon $fecha, string $tipo = 'consulta'): array
    {
        // Config base
        $inicioJornada = '09:00';
        $finJornada    = '18:00';
        $durMin        = match ($tipo) {
            'cirugia'    => 90,
            'emergencia' => 45,
            default      => 30,
        };

        $start = Carbon::parse($fecha->format('Y-m-d') . ' ' . $inicioJornada);
        $end   = Carbon::parse($fecha->format('Y-m-d') . ' ' . $finJornada);

        // Rango sargable del día (evita whereDate para usar índices)
        $dayStart = $fecha->copy()->startOfDay();
        $dayEnd   = $fecha->copy()->endOfDay();

        // Citas existentes del vet ese día (sargable)
        $citas = Appointment::where('vet_id', $vetId)
            ->whereBetween('inicio', [$dayStart, $dayEnd])
            ->whereNotIn('estado', [
                Appointment::EST_CANC_ADMIN,
                Appointment::EST_CANC_VET,
                Appointment::EST_CANC_CLIENTE,
            ])
            ->get(['inicio', 'fin']);

        $bloquesOcupados = [];
        foreach ($citas as $c) {
            $bloquesOcupados[] = [$c->inicio->copy(), $c->fin->copy()];
        }

        $slots  = [];
        $cursor = $start->copy();

        while ($cursor->lt($end)) {
            $slotStart = $cursor->copy();
            $slotEnd   = $cursor->copy()->addMinutes($durMin);

            if ($slotEnd->gt($end)) {
                break;
            }

            // chequear traslape con ocupados
            $libre = true;
            foreach ($bloquesOcupados as [$oIni, $oFin]) {
                if ($slotStart->lt($oFin) && $slotEnd->gt($oIni)) {
                    $libre = false;
                    break;
                }
            }

            // solo slots futuros (tolerancia 5 min)
            if ($libre && $slotStart->gte(now()->addMinutes(5))) {
                $slots[] = [
                    'inicio' => $slotStart->toIso8601String(),
                    'fin'    => $slotEnd->toIso8601String(),
                    'dur'    => $durMin,
                ];
            }

            $cursor->addMinutes($durMin); // step del slot
        }

        return $slots;
    }

    /**
     * Mapea estado de BD -> estado UI para el calendario
     */
    public function mapEstadoToUiStatus(string $estado): string
    {
        return match ($estado) {
            'PENDIENTE' => 'pending',
            'CONFIRMADA' => 'confirmed',
            'EN_CONSULTA' => 'in_consultation',
            'COMPLETADA' => 'completed',
            'CANCELADA', 'CANCELADA_ADMIN', 'CANCELADA_VET', 'CANCELADA_CLIENTE' => 'cancelled',
            'NO_SHOW' => 'no_show',
            default => 'pending',
        };
    }

    /**
     * Mapea Appointment a evento de calendario
     */
    public function mapAppointmentToCalendarEvent(Appointment $appointment): array
    {
        $uiStatus = $this->mapEstadoToUiStatus($appointment->estado);
        $title = (optional($appointment->pet)->nombre ?: 'Cita') . ' (' . ($appointment->tipo ?: 'consulta') . ')';
        
        $color = match ($uiStatus) {
            'pending' => '#F2A900',
            'confirmed' => '#2EA043',
            'in_consultation' => '#1E90FF',
            'completed' => '#28A745',
            'cancelled' => '#D73A49',
            'no_show' => '#6C757D',
            default => '#6C757D',
        };

        return [
            'id' => $appointment->id,
            'title' => $title,
            'start' => $appointment->inicio instanceof Carbon 
                ? $appointment->inicio->toIso8601String()
                : Carbon::parse($appointment->inicio)->toIso8601String(),
            'end' => $appointment->fin instanceof Carbon
                ? $appointment->fin->toIso8601String()
                : Carbon::parse($appointment->fin)->toIso8601String(),
            'url' => route('appointments.show', $appointment),
            'backgroundColor' => $color,
            'borderColor' => $color,
            'extendedProps' => ['status' => $uiStatus],
        ];
    }

    /**
     * Transición: Confirmar Cita
     */
    public function confirm(Appointment $appointment, int $bufferMin = 10): void
    {
        if ($appointment->estado !== 'PENDIENTE') {
            throw ValidationException::withMessages(['error' => 'Solo puedes confirmar citas pendientes.']);
        }

        // Re-validar overlap al confirmar por seguridad
        $this->assertNoOverlap(
            $appointment->vet_id,
            $appointment->inicio,
            $appointment->fin,
            $bufferMin,
            $appointment->id
        );

        $appointment->estado = 'CONFIRMADA';
        $appointment->save();

        $this->createAuditLog($appointment, 'confirmar', 'Cita confirmada');
    }

    /**
     * Transición: Check-in (En Consulta)
     */
    public function checkin(Appointment $appointment): void
    {
        if ($appointment->estado !== 'CONFIRMADA') {
            throw ValidationException::withMessages(['error' => 'Solo puedes iniciar consulta desde una cita CONFIRMADA.']);
        }

        $appointment->estado = 'EN_CONSULTA';
        $appointment->save();

        $this->createAuditLog($appointment, 'checkin', 'Cita en consulta');
    }

    /**
     * Transición: Finalizar
     */
    public function finish(Appointment $appointment): void
    {
        if ($appointment->estado !== 'EN_CONSULTA') {
            throw ValidationException::withMessages(['error' => 'Solo puedes finalizar una cita que esté EN_CONSULTA.']);
        }

        $appointment->estado = 'COMPLETADA';
        $appointment->save();

        $this->createAuditLog($appointment, 'finalizar', 'Cita finalizada');
    }

    /**
     * Transición: No Show
     */
    public function noShow(Appointment $appointment): void
    {
        if ($appointment->estado !== 'CONFIRMADA') {
            throw ValidationException::withMessages(['error' => 'La cita debe estar CONFIRMADA para marcar como NO_SHOW.']);
        }

        $minTime = (new Carbon($appointment->inicio))->addMinutes(15);
        if (now()->lessThan($minTime)) {
            throw ValidationException::withMessages(['error' => 'Debe esperar al menos 15 minutos desde el inicio de la cita.']);
        }

        $appointment->estado = 'NO_SHOW';
        $appointment->save();

        $this->createAuditLog($appointment, 'noShow', 'Cita marcada como NO_SHOW');
    }

    /**
     * Transición: Cancelar
     */
    public function cancel(Appointment $appointment, string $motivo, $user): void
    {
        if ($user->hasRole('admin')) {
            $newState = 'CANCELADA_ADMIN';
        } elseif ($user->hasRole('vet') && $appointment->vet_id === $user->id) {
            $newState = 'CANCELADA_VET';
        } elseif ($user->hasRole('client') && $appointment->owner_id === optional($user->owner)->id) {
            $newState = 'CANCELADA_CLIENTE';
        } else {
            throw new \Exception('No autorizado para cancelar esta cita.', 403);
        }

        $appointment->estado = $newState;
        $appointment->notas = trim(($appointment->notas ?? '') . "\nCancelación: " . $motivo);
        $appointment->save();

        $this->createAuditLog($appointment, 'cancelar', 'Cita cancelada');
    }

    /**
     * Helper: Crea audit log
     */
    private function createAuditLog(Appointment $appointment, string $action, string $description): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'appointment_id' => $appointment->id,
            'action' => $action,
            'description' => $description . ' por ' . Auth::user()->name
        ]);
    }
}
