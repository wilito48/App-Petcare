<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderItem;

class OrderRepository
{
    /**
     * Obtener pedidos de un cliente específico con paginación
     */
    public function getByOwner($ownerId, $perPage = 10)
    {
        return Order::where('owner_id', $ownerId)
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Crear una nueva orden
     */
    public function create(array $data)
    {
        return Order::create($data);
    }

    /**
     * Crear un item de orden
     */
    public function createItem(array $data)
    {
        return OrderItem::create($data);
    }

    /**
     * Actualizar una orden existente
     */
    public function update(Order $order, array $data)
    {
        $order->update($data);
        return $order;
    }

    /**
     * Encontrar orden por ID
     */
    public function find($id)
    {
        return Order::find($id);
    }
}
