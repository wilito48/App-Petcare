<?php

namespace App\Services;

use App\Models\Pet;
use App\Models\Owner;
use App\Models\User;
use App\Models\Treatment;
use App\Events\PetCreated;
use App\Notifications\NewPetNotification;
use App\Repositories\PetRepository;

/**
 * Servicio para lógica de negocio de mascotas
 * Maneja operaciones complejas que involucran múltiples modelos
 */
class PetService
{
    public function __construct(
        private PetRepository $petRepository
    ) {}

    /**
     * Crea una mascota manejando la lógica de owner
     *
     * @param array $petData
     * @param string $ownerId
     * @return Pet
     */
    public function createPetWithOwner(array $petData, string $ownerId): Pet
    {
        // Caso 1: Crear owner desde un cliente existente
        if (str_starts_with($ownerId, 'client_')) {
            $clientId = str_replace('client_', '', $ownerId);
            $client = User::findOrFail($clientId);

            $owner = Owner::create([
                'nombre'    => $client->name,
                'correo'    => $client->email,
                'user_id'   => $client->id,
                'telefono'  => 'Sin teléfono',
                'direccion' => 'Sin dirección',
            ]);

            $petData['owner_id'] = $owner->id;
            $petData['adoptable'] = 0;
        }
        // Caso 2: Mascota sin owner (adoptable)
        elseif ($ownerId == 0) {
            $petData['adoptable'] = 1;
            $petData['owner_id'] = null;
        }
        // Caso 3: Owner existente
        else {
            $petData['adoptable'] = 0;
        }

        return $this->petRepository->create($petData);
    }

    /**
     * Maneja la limpieza de owners huérfanos
     *
     * @param int|null $oldOwnerId
     * @param int|null $newOwnerId
     * @return void
     */
    public function handleOwnerCleanup(?int $oldOwnerId, ?int $newOwnerId): void
    {
        if (!$oldOwnerId || $oldOwnerId === $newOwnerId) {
            return;
        }

        $oldOwner = $this->petRepository->findOwner($oldOwnerId);
        
        if ($oldOwner && $oldOwner->pets()->count() === 0) {
            $this->petRepository->deleteOwner($oldOwner);
        }
    }

    /**
     * Envía notificaciones a admins y vets sobre nueva mascota
     *
     * @param Pet $pet
     * @return void
     */
    public function notifyAdminsAndVets(Pet $pet): void
    {
        event(new PetCreated($pet));
        
        $users = User::role(['admin', 'vet'])->get();
        
        foreach ($users as $user) {
            $user->notify(new NewPetNotification($pet));
        }
    }

    /**
     * Asocia un tratamiento a una mascota
     *
     * @param Pet $pet
     * @param array $data
     * @return void
     */
    public function attachTreatment(Pet $pet, array $data): void
    {
        $pet->treatments()->attach($data['treatment_id'], [
            'fecha_aplicacion' => $data['fecha_aplicacion'],
            'observaciones_aplicacion' => $data['observaciones_aplicacion'] ?? null,
        ]);
    }

    /**
     * Desasocia un tratamiento de una mascota
     *
     * @param Pet $pet
     * @param Treatment $treatment
     * @return void
     */
    public function detachTreatment(Pet $pet, Treatment $treatment): void
    {
        $pet->treatments()->detach($treatment->id);
    }
}
