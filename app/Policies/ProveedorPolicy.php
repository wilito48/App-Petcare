<?php

namespace App\Policies;

use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProveedorPolicy
{
    use HandlesAuthorization;

    /**
     * Determina si el usuario puede listar o ver proveedores.
     */
    public function viewAny(User $user): bool
    {
        // Admin y veterinario pueden ver el listado
        return $user->hasAnyRole(['admin', 'vet']);
    }

    /**
     * Determina si el usuario puede ver un proveedor específico.
     */
    public function view(User $user, Proveedor $proveedor): bool
    {
        // Ambos roles (admin y vet) pueden consultar detalles
        return $user->hasAnyRole(['admin', 'vet']);
    }

    /**
     * Determina si el usuario puede crear proveedores.
     */
    public function create(User $user): bool
    {
        // Solo los administradores crean proveedores
        return $user->hasRole('admin');
    }

    /**
     * Determina si el usuario puede actualizar proveedores.
     */
    public function update(User $user, Proveedor $proveedor): bool
    {
        // Solo el administrador puede modificar datos del proveedor
        return $user->hasRole('admin');
    }

    /**
     * Determina si el usuario puede eliminar proveedores.
     */
    public function delete(User $user, Proveedor $proveedor): bool
    {
        // Solo el administrador puede eliminar
        return $user->hasRole('admin');
    }

    /**
     * Restaurar (no usado normalmente, pero coherente).
     */
    public function restore(User $user, Proveedor $proveedor): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Eliminación forzada (soft delete).
     */
    public function forceDelete(User $user, Proveedor $proveedor): bool
    {
        return $user->hasRole('admin');
    }
}
