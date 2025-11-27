<?php

namespace App\Services;

use App\Models\Adoption;
use App\Models\Pet;
use App\Models\User;
use App\Notifications\AdoptionStatusNotification;
use App\Notifications\NewAdoptionRequest;
use App\Mail\AdoptionStatusChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * Servicio para lógica de negocio de adopciones
 * Maneja operaciones complejas como aprobar, rechazar y cancelar adopciones
 */
class AdoptionService
{
    /**
     * Aprueba una solicitud de adopción
     * Asigna el owner a la mascota y marca como no adoptable
     *
     * @param Adoption $adoption
     * @return void
     * @throws \Exception
     */
    public function approve(Adoption $adoption): void
    {
        if ($adoption->estado !== 'pendiente') {
            throw new \Exception('La solicitud ya fue resuelta.');
        }

        if (!$adoption->owner_id) {
            throw new \Exception('Debe asignar un dueño antes de aprobar.');
        }

        $pet = Pet::findOrFail($adoption->pet_id);
        
        if ((int)$pet->adoptable !== 1) {
            throw new \Exception('La mascota ya no está disponible para adopción.');
        }

        DB::transaction(function () use ($adoption, $pet) {
            $adoption->update([
                'estado'           => 'aprobada',
                'fecha_resolucion' => now()->toDateString(),
            ]);
            
            $pet->update([
                'owner_id'  => $adoption->owner_id,
                'adoptable' => 0,
            ]);
        });

        $adoption->refresh();

        // Enviar notificaciones
        $this->notifyOwner($adoption);
        $this->sendEmail($adoption);
    }

    /**
     * Rechaza una solicitud de adopción
     *
     * @param Adoption $adoption
     * @param string|null $motivo
     * @return void
     * @throws \Exception
     */
    public function reject(Adoption $adoption, ?string $motivo = null): void
    {
        if ($adoption->estado !== 'pendiente') {
            throw new \Exception('La solicitud ya fue resuelta.');
        }

        DB::transaction(function () use ($adoption, $motivo) {
            $adoption->update([
                'estado'            => 'rechazada',
                'fecha_resolucion'  => now()->toDateString(),
                'motivo_rechazo'    => $motivo,
            ]);

            // Enviar notificaciones
            $this->notifyOwner($adoption);
            $this->sendEmail($adoption);
        });
    }

    /**
     * Cancela una solicitud de adopción (por el solicitante)
     *
     * @param Adoption $adoption
     * @return void
     * @throws \Exception
     */
    public function cancel(Adoption $adoption): void
    {
        if ($adoption->estado !== 'pendiente') {
            throw new \Exception('Solo se pueden cancelar solicitudes pendientes.');
        }

        DB::transaction(function () use ($adoption) {
            $adoption->update([
                'estado'           => 'rechazada',
                'motivo_rechazo'   => 'Cancelada por el solicitante',
                'fecha_resolucion' => now()->toDateString(),
            ]);
        });
    }

    /**
     * Notifica a admins y vets sobre nueva solicitud
     *
     * @param Adoption $adoption
     * @return void
     */
    public function notifyAdminsAndVets(Adoption $adoption): void
    {
        $admins = User::role(['admin','vet'])->get();
        
        foreach ($admins as $admin) {
            $admin->notify(new NewAdoptionRequest($adoption));
        }
    }

    /**
     * Notifica al owner sobre cambio de estado
     *
     * @param Adoption $adoption
     * @return void
     */
    private function notifyOwner(Adoption $adoption): void
    {
        $user = $adoption->owner->user ?? null;
        
        if ($user) {
            $user->notify(new AdoptionStatusNotification($adoption));
        }
    }

    /**
     * Envía email al owner sobre cambio de estado
     *
     * @param Adoption $adoption
     * @return void
     */
    private function sendEmail(Adoption $adoption): void
    {
        Mail::to($adoption->owner->correo)->send(new AdoptionStatusChanged($adoption));
    }

    /**
     * Ajusta fechas según el estado de la adopción
     *
     * @param array $data
     * @return array
     */
    public function adjustDates(array $data): array
    {
        // Si se aprueba o rechaza y no tiene fecha de resolución, asignarla
        if (in_array($data['estado'], ['aprobada','rechazada']) && empty($data['fecha_resolucion'])) {
            $data['fecha_resolucion'] = now()->toDateString();
        }
        
        // Si vuelve a pendiente, limpiar fecha de resolución
        if ($data['estado'] === 'pendiente') {
            $data['fecha_resolucion'] = null;
        }

        return $data;
    }
}
