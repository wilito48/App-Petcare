<?php

namespace App\Repositories;

use App\Models\Adoption;
use App\Models\Pet;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository para Adoption
 * Centraliza todas las queries relacionadas con adopciones
 */
class AdoptionRepository
{
    /**
     * Obtiene mascotas adoptables con filtros opcionales
     *
     * @param array $filters
     * @return Collection
     */
    public function getAdoptablePets(array $filters = []): Collection
    {
        $query = Pet::where('adoptable', 1);

        if (!empty($filters['search'])) {
            $query->where('nombre', 'like', "%{$filters['search']}%");
        }
        if (!empty($filters['specie_id'])) {
            $query->where('specie_id', $filters['specie_id']);
        }
        if (!empty($filters['raza'])) {
            $query->where('raza', 'like', "%{$filters['raza']}%");
        }

        return $query
            ->with(['specie:id,nombre', 'owner:id,nombre'])
            ->select(['id', 'nombre', 'raza', 'color', 'sexo', 'foto', 'adoptable', 'specie_id', 'owner_id', 'nacimiento', 'observaciones'])
            ->orderBy('nombre')
            ->get();
    }

    /**
     * Obtiene todas las adopciones con relaciones cargadas
     *
     * @return Collection
     */
    public function getAllWithRelations(): Collection
    {
        return Adoption::with([
            'pet:id,nombre,foto,raza,sexo,adoptable,owner_id,specie_id,nacimiento',
            'pet.specie',
            'owner:id,nombre,correo'
        ])
        ->orderByDesc('id')
        ->get();
    }

    /**
     * Obtiene adopciones de un owner específico
     *
     * @param int $ownerId
     * @return Collection
     */
    public function getByOwner(int $ownerId): Collection
    {
        return Adoption::with([
            'pet:id,nombre,foto,raza,sexo,adoptable,owner_id,specie_id,nacimiento',
            'pet.specie',
        ])
        ->where('owner_id', $ownerId)
        ->orderByDesc('id')
        ->get();
    }

    /**
     * Verifica si existe una solicitud pendiente para una mascota
     *
     * @param int $petId
     * @return bool
     */
    public function hasPendingAdoption(int $petId): bool
    {
        return Adoption::where('pet_id', $petId)
            ->where('estado', 'pendiente')
            ->exists();
    }

    /**
     * Crea una nueva adopción
     *
     * @param array $data
     * @return Adoption
     */
    public function create(array $data): Adoption
    {
        return Adoption::create($data);
    }

    /**
     * Actualiza una adopción
     *
     * @param Adoption $adoption
     * @param array $data
     * @return bool
     */
    public function update(Adoption $adoption, array $data): bool
    {
        return $adoption->update($data);
    }

    /**
     * Elimina una adopción
     *
     * @param Adoption $adoption
     * @return bool|null
     */
    public function delete(Adoption $adoption): ?bool
    {
        return $adoption->delete();
    }

    /**
     * Obtiene una adopción con relaciones cargadas
     *
     * @param Adoption $adoption
     * @return Adoption
     */
    public function loadRelations(Adoption $adoption): Adoption
    {
        return $adoption->load(['pet', 'owner']);
    }

    /**
     * Obtiene todas las mascotas adoptables ordenadas
     *
     * @return Collection
     */
    public function getAdoptablePetsForForm(): Collection
    {
        return Pet::where('adoptable', 1)
            ->select(['id', 'nombre', 'raza', 'specie_id'])
            ->with('specie:id,nombre')
            ->orderBy('nombre')
            ->get();
    }

    /**
     * Obtiene todos los owners ordenados
     *
     * @return Collection
     */
    public function getAllOwners(): Collection
    {
        return Owner::orderBy('nombre')->get();
    }

    /**
     * Obtiene todas las mascotas ordenadas
     *
     * @return Collection
     */
    public function getAllPets(): Collection
    {
        return Pet::orderBy('nombre')->get();
    }
}
