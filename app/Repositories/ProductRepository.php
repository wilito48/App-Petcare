<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Proveedor;
use Illuminate\Database\Eloquent\Collection;

/**
 * Repository para Product
 * Centraliza todas las queries relacionadas con productos
 */
class ProductRepository
{
    /**
     * Obtiene todos los productos con filtros opcionales
     *
     * @param array $filters
     * @return Collection
     */
    public function getAllWithFilters(array $filters = []): Collection
    {
        $query = Product::query()->with('proveedor')->orderBy('nombre');

        // Filtro: solo productos con stock crítico
        if (!empty($filters['solo_criticos'])) {
            $query->stockCritico();
        }

        // Filtro: por proveedor
        if (!empty($filters['proveedor_id'])) {
            $query->deProveedor($filters['proveedor_id']);
        }

        return $query->get();
    }

    /**
     * Obtiene todos los proveedores ordenados por nombre
     *
     * @return Collection
     */
    public function getProveedores(): Collection
    {
        return Proveedor::orderBy('nombre')->get();
    }

    /**
     * Crea un nuevo producto
     *
     * @param array $data
     * @return Product
     */
    public function create(array $data): Product
    {
        return Product::create($data);
    }

    /**
     * Actualiza un producto existente
     *
     * @param Product $product
     * @param array $data
     * @return bool
     */
    public function update(Product $product, array $data): bool
    {
        return $product->update($data);
    }

    /**
     * Elimina un producto
     *
     * @param Product $product
     * @return bool|null
     */
    public function delete(Product $product): ?bool
    {
        return $product->delete();
    }

    /**
     * Obtiene un producto con su proveedor cargado
     *
     * @param Product $product
     * @return Product
     */
    public function loadProveedor(Product $product): Product
    {
        return $product->load('proveedor');
    }
}
