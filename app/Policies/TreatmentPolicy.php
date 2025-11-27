<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Treatment;
use Illuminate\Auth\Access\HandlesAuthorization;

class TreatmentPolicy
{
    use HandlesAuthorization;

    public function before(User $user, $ability)
    {
        // Superpoder: Si es admin, permite todo
        if ($user->hasRole('admin')) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        // Admin, veterinario y cliente pueden ver el listado
        return $user->hasAnyRole(['admin','vet','client']);
    }

    public function view(User $user, Treatment $treatment): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet')) return true;
        
        // Cliente solo puede ver tratamientos de sus propias mascotas
        if ($user->hasRole('client')) {
            $pet = $treatment->pet;
            return $pet && optional($pet->owner)->user_id === $user->id;
        }
        
        return false;
    }

    public function create(User $user): bool
    {
        // Solo admin y veterinario pueden crear
        return $user->hasAnyRole(['admin','vet']);
    }

    public function update(User $user, Treatment $treatment): bool
    {
        // Solo admin y veterinario pueden editar
        return $user->hasAnyRole(['admin','vet']);
    }

    public function delete(User $user, Treatment $treatment): bool
    {
        // Solo admin y veterinario pueden eliminar
        return $user->hasAnyRole(['admin','vet']);
    }
}
