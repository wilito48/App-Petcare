<?php

namespace App\Policies;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PetPolicy
{
    use HandlesAuthorization;

    /**
     * Determina si el usuario puede ver cualquier mascota.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin','vet','client']);
    }

    /**
     * Determina si el usuario puede ver una mascota específica.
     */
    public function view(User $user, Pet $pet): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('vet')) {
            // Por ahora permitimos que los veterinarios vean todas.
            // Luego lo ajustamos a sus propios pacientes.
            return true;
        }

        if ($user->hasRole('client')) {
            // Solo ve sus propias mascotas
            return optional($pet->owner)->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determina si puede crear mascotas.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin','vet']);
    }

    /**
     * Determina si puede actualizar mascotas.
     */
    public function update(User $user, Pet $pet): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet')) return true;

        // Un cliente no debería actualizar directamente (solo su info visible)
        return false;
    }

    /**
     * Determina si puede eliminar mascotas.
     */
    public function delete(User $user, Pet $pet): bool
    {
        return $user->hasRole('admin');
    }

    public function rename(User $user, \App\Models\Pet $pet): bool
{
    // Debe ser cliente y la mascota debe pertenecerle
    if (!$user->hasRole('client')) return false;
    $ownerId = optional($user->owner)->id;
    return $ownerId && $pet->owner_id === $ownerId;
}

}
