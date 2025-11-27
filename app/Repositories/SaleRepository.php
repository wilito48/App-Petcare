<?php

namespace App\Repositories;

use App\Models\{Sale, Product, Owner};
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Repository para gestionar queries de Sales
 */
class SaleRepository
{
    /**
     * Obtiene ventas filtradas y paginadas
     */
    public function getFiltered(array $filters): LengthAwarePaginator
    {
        $query = $this->baseQuery();
        
        $this->applyFilters($query, $filters);
        
        return $query->paginate(10)->withQueryString();
    }
    
    /**
     * Obtiene datos necesarios para el formulario de ventas
     */
    public function getFormData(): array
    {
        return [
            'products'    => $this->getActiveProducts(),
            'owners'      => $this->getOwners(),
            'metodosPago' => Sale::MPAGO,
            'canales'     => Sale::CANAL,
        ];
    }
    
    /**
     * Query base con eager loading
     */
    private function baseQuery(): Builder
    {
        return Sale::query()
            ->with(['user:id,name', 'owner:id,nombre'])
            ->latest();
    }
    
    /**
     * Aplica filtros a la query
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        // Filtro por método de pago
        if ($metodo = $filters['metodo_pago'] ?? null) {
            $query->metodo($metodo);
        }
        
        // Filtro por canal
        if ($canal = $filters['canal'] ?? null) {
            $query->canal($canal);
        }
        
        // Filtro por rango de fechas
        if (isset($filters['desde']) || isset($filters['hasta'])) {
            $this->applyDateRangeFilter($query, $filters);
        }
        
        // Búsqueda por texto
        if ($search = $filters['q'] ?? null) {
            $query->where(function($q) use ($search) {
                $q->where('cliente_nombre', 'like', "%{$search}%")
                  ->orWhere('cliente_doc', 'like', "%{$search}%");
            });
        }
    }
    
    /**
     * Aplica filtro de rango de fechas
     */
    private function applyDateRangeFilter(Builder $query, array $filters): void
    {
        $desde = $filters['desde'] ?? null;
        $hasta = $filters['hasta'] ?? null;
        
        $desdeDate = $desde ? ($desde . ' 00:00:00') : '1900-01-01 00:00:00';
        $hastaDate = $hasta ? ($hasta . ' 23:59:59') : (now()->toDateString() . ' 23:59:59');
        
        // Intercambiar si están al revés
        if (strtotime($desdeDate) > strtotime($hastaDate)) {
            [$desdeDate, $hastaDate] = [$hastaDate, $desdeDate];
        }
        
        $query->whereBetween('created_at', [$desdeDate, $hastaDate]);
    }
    
    /**
     * Obtiene productos activos ordenados
     */
    private function getActiveProducts(): Collection
    {
        return Product::where('activo', 1)
            ->orderBy('nombre')
            ->get();
    }
    
    /**
     * Obtiene owners ordenados
     */
    private function getOwners(): Collection
    {
        return Owner::orderBy('nombre')->get();
    }
}
