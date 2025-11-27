<?php

namespace App\Repositories;

use App\Models\Pet;
use App\Models\Owner;
use App\Models\Specie;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository para Pet
 * Centraliza todas las queries relacionadas con mascotas
 */
class PetRepository
{
    /**
     * Obtiene todas las mascotas según el rol del usuario
     *
     * @param User $user
     * @return Collection
     */
    public function getAllForUser(User $user): Collection
    {
        if ($user->hasAnyRole(['admin','vet'])) {
            return Pet::with(['owner:id,nombre','specie:id,nombre'])->get();
        }
        
        if ($user->hasRole('client')) {
            return Pet::with(['owner:id,nombre','specie:id,nombre'])
                ->whereHas('owner', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->get();
        }

        return collect();
    }

    /**
     * Obtiene todos los owners ordenados por nombre
     *
     * @return Collection
     */
    public function getOwners(): Collection
    {
        return Owner::with('user')->orderBy('nombre')->get();
    }

    /**
     * Obtiene todas las especies ordenadas por nombre
     *
     * @return Collection
     */
    public function getSpecies(): Collection
    {
        return Specie::orderBy('nombre')->get();
    }

    /**
     * Obtiene clientes que no tienen owner asociado
     *
     * @return Collection
     */
    public function getClientsWithoutOwner(): Collection
    {
        return User::role('client')
            ->whereDoesntHave('owner')
            ->orderBy('name')
            ->get();
    }

    /**
     * Crea una nueva mascota
     *
     * @param array $data
     * @return Pet
     */
    public function create(array $data): Pet
    {
        return Pet::create($data);
    }

    /**
     * Actualiza una mascota existente
     *
     * @param Pet $pet
     * @param array $data
     * @return bool
     */
    public function update(Pet $pet, array $data): bool
    {
        return Pet::where('id', $pet->id)->update($data);
    }

    /**
     * Elimina una mascota
     *
     * @param Pet $pet
     * @return bool|null
     */
    public function delete(Pet $pet): ?bool
    {
        return Pet::destroy($pet->id);
    }

    /**
     * Obtiene un owner por ID
     *
     * @param int $ownerId
     * @return Owner|null
     */
    public function findOwner(int $ownerId): ?Owner
    {
        return Owner::find($ownerId);
    }

    /**
     * Elimina un owner
     *
     * @param Owner $owner
     * @return bool|null
     */
    public function deleteOwner(Owner $owner): ?bool
    {
        return $owner->delete();
    }
}
