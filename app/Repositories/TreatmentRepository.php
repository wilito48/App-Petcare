<?php

namespace App\Repositories;

use App\Models\Treatment;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository para Treatment
 * Centraliza todas las queries relacionadas con tratamientos
 */
class TreatmentRepository
{
    /**
     * Obtiene todos los tratamientos con usuario cargado
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return Treatment::with('user')->orderBy('nombre')->get();
    }

    /**
     * Obtiene tratamientos de mascotas específicas con filtros opcionales
     *
     * @param array $petIds
     * @param array $filters
     * @return Collection
     */
    public function getByOwnerPets(array $petIds, array $filters = []): Collection
    {
        $query = Treatment::whereHas('pets', function($q) use ($petIds) {
            $q->whereIn('pets.id', $petIds);
        });

        // Filtro: solo vacunas
        if (!empty($filters['tipo'])) {
            $query->where('tipo', $filters['tipo']);
        }

        // Orden por fecha de caducidad
        $order = $filters['order'] ?? 'desc';
        $query->orderBy('fecha_caducidad', $order);

        return $query->get();
    }

    /**
     * Crea un nuevo tratamiento
     *
     * @param array $data
     * @return Treatment
     */
    public function create(array $data): Treatment
    {
        return Treatment::create($data);
    }

    /**
     * Actualiza un tratamiento existente
     *
     * @param Treatment $treatment
     * @param array $data
     * @return bool
     */
    public function update(Treatment $treatment, array $data): bool
    {
        return $treatment->update($data);
    }

    /**
     * Elimina un tratamiento
     *
     * @param Treatment $treatment
     * @return bool|null
     */
    public function delete(Treatment $treatment): ?bool
    {
        return $treatment->delete();
    }

    /**
     * Obtiene un tratamiento con usuario cargado
     *
     * @param Treatment $treatment
     * @return Treatment
     */
    public function loadUser(Treatment $treatment): Treatment
    {
        return $treatment->load('user');
    }
}
