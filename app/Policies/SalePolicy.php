<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalePolicy
{
    use HandlesAuthorization;

    /**
     * Admin y Vet pueden listar.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin','vet']);
    }

    /**
     * Ver una venta:
     * - Admin: cualquiera
     * - Vet: sólo si la registró él mismo (user_id)
     */
    public function view(User $user, Sale $sale): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet'))   return $sale->user_id === $user->id;
        return false;
    }

    /**
     * Crear venta: Admin o Vet.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin','vet']);
    }

    /**
     * Actualizar venta:
     * - Admin: siempre
     * - Vet: sólo si es el autor y no han pasado 60 minutos
     *   (útil para corregir errores inmediatos).
     */
    public function update(User $user, Sale $sale): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet') && $sale->user_id === $user->id) {
            return now()->diffInMinutes($sale->created_at) <= 60;
        }
        return false;
    }

    /**
     * Eliminar / Anular venta: sólo Admin.
     * Nota: Usamos esta habilidad para permitir la ANULACIÓN (rollback de stock).
     */
    public function delete(User $user, Sale $sale): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Restaurar / borrar forzadamente: sólo Admin.
     */
    public function restore(User $user, Sale $sale): bool
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, Sale $sale): bool
    {
        return $user->hasRole('admin');
    }
}
