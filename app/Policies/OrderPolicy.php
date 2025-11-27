<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user)
    {
        // Admin y vet pueden ver todos los pedidos
        // Clientes solo ven sus propios pedidos (se maneja en el controller)
        return $user->hasAnyRole(['admin', 'vet', 'client']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order)
    {
        // Admin y vet pueden ver cualquier pedido
        if ($user->hasAnyRole(['admin', 'vet'])) {
            return true;
        }

        // Cliente solo puede ver sus propios pedidos
        if ($user->hasRole('client')) {
            return $order->owner_id === optional($user->owner)->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        // Solo clientes con owner_id pueden crear pedidos
        return $user->hasRole('client') && $user->owner !== null;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order)
    {
        // Cliente puede actualizar solo si está pendiente y es suyo
        if ($user->hasRole('client')) {
            return $order->estado === 'pendiente' 
                && $order->owner_id === optional($user->owner)->id;
        }

        // Admin y vet pueden actualizar cualquier pedido
        return $user->hasAnyRole(['admin', 'vet']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order)
    {
        // Solo admin puede eliminar pedidos
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can approve the order.
     */
    public function approve(User $user, Order $order)
    {
        // Solo admin y vet pueden aprobar
        return $user->hasAnyRole(['admin', 'vet']);
    }

    /**
     * Determine whether the user can reject the order.
     */
    public function reject(User $user, Order $order)
    {
        // Solo admin y vet pueden rechazar
        return $user->hasAnyRole(['admin', 'vet']);
    }
}
