<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

/**
 * Servicio centralizado para gestión de caché
 * Elimina duplicación de código en controllers
 */
class CacheService
{
    /**
     * Claves de caché del dashboard
     */
    private const DASHBOARD_STATS = 'dashboard.stats';
    private const DASHBOARD_TOP_PRODUCTS = 'dashboard.top_products';
    private const DASHBOARD_SPECIES = 'dashboard.species';
    private const DASHBOARD_MONTHLY_REGISTRATIONS = 'dashboard.monthly_registrations';
    private const DASHBOARD_LOW_STOCK = 'dashboard.low_stock';

    /**
     * Limpia todos los cachés relacionados con el dashboard
     *
     * @return void
     */
    public function forgetDashboardCache(): void
    {
        Cache::forget(self::DASHBOARD_STATS);
        Cache::forget(self::DASHBOARD_TOP_PRODUCTS);
        Cache::forget(self::DASHBOARD_SPECIES);
        Cache::forget(self::DASHBOARD_MONTHLY_REGISTRATIONS);
        Cache::forget(self::DASHBOARD_LOW_STOCK);
    }

    /**
     * Limpia cachés relacionados con productos
     * Afecta: stats, top_products, low_stock
     *
     * @return void
     */
    public function forgetProductCache(): void
    {
        Cache::forget(self::DASHBOARD_STATS);
        Cache::forget(self::DASHBOARD_TOP_PRODUCTS);
        Cache::forget(self::DASHBOARD_LOW_STOCK);
    }

    /**
     * Limpia cachés relacionados con mascotas
     * Afecta: species, monthly_registrations
     *
     * @return void
     */
    public function forgetPetCache(): void
    {
        Cache::forget(self::DASHBOARD_SPECIES);
        Cache::forget(self::DASHBOARD_MONTHLY_REGISTRATIONS);
    }

    /**
     * Limpia un caché específico por su clave
     *
     * @param string $key
     * @return void
     */
    public function forget(string $key): void
    {
        Cache::forget($key);
    }

    /**
     * Limpia múltiples cachés por sus claves
     *
     * @param array $keys
     * @return void
     */
    public function forgetMultiple(array $keys): void
    {
        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Limpia todo el caché de la aplicación
     *
     * @return void
     */
    public function flush(): void
    {
        Cache::flush();
    }
}
