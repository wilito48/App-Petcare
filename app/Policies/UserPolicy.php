<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determina si el usuario puede interactuar con el módulo (botones, vistas, etc.)
     */
    public function interact(User $user)
    {
        return $user->hasAnyRole(['admin', 'vet']) && $user->email_verified_at !== null;
    }

    /**
     * Ver lista de usuarios.
     * - Admin y veterinario pueden verla (vet solo lectura).
     */
    public function viewAny(User $user)
    {
        return $user->hasAnyRole(['admin', 'vet']) && $user->email_verified_at !== null;
    }

    /**
     * Ver detalles de un usuario.
     * - Admin y vet pueden hacerlo.
     */
    public function view(User $user)
    {
        return $user->hasAnyRole(['admin', 'vet']) && $user->email_verified_at !== null;
    }

    /**
     * Crear nuevos usuarios.
     * - Solo administradores.
     */
    public function create(User $user)
    {
        return $user->hasRole('admin') && $user->email_verified_at !== null;
    }

    /**
     * Editar usuarios.
     * - Admin puede editar a cualquiera, excepto a otros admins.
     */
    public function update(User $user, User $model)
    {
        if ($user->hasRole('admin') && $user->email_verified_at !== null) {
            if ($model->hasRole('admin')) {
                return false; // proteger otros administradores
            }
            return true;
        }
        return false;
    }

    /**
     * Eliminar usuarios.
     * - Solo admin, y no puede eliminar a otros admins.
     */
    public function delete(User $user, User $model)
    {
        if ($user->hasRole('admin') && $user->email_verified_at !== null) {
            if ($model->hasRole('admin')) {
                return false;
            }
            return true;
        }
        return false;
    }

    /**
     * Restaurar usuarios eliminados (si se usa SoftDeletes)
     */
    public function restore(User $user, User $model)
    {
        return $user->hasRole('admin');
    }

    /**
     * Eliminación permanente (forceDelete)
     */
    public function forceDelete(User $user, User $model)
    {
        return $user->hasRole('admin');
    }
}
