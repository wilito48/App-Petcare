<?php

namespace App\Services\MachineLearning;

use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * Servicio para predicción de demanda de productos usando ML
 */
class DemandForecastService extends MlApiService
{
    /**
     * Predice la demanda futura de un producto
     *
     * @param Product $product
     * @param int $days Días a predecir
     * @return array|null
     */
    public function forecast(Product $product, int $days = 30): ?array
    {
        try {
            $features = $this->extractProductFeatures($product);

            $cacheKey = "demand_forecast:{$product->id}:{$days}";

            $endpoint = config('ml.endpoints.demand_forecast');
            $response = $this->post($endpoint, [
                'product_id' => $product->id,
                'features' => $features,
                'forecast_days' => $days,
            ], $cacheKey, 3600); // Cache 1 hora

            if (!$response) {
                if (config('ml.fallback.use_heuristic')) {
                    return $this->fallbackForecast($product, $days);
                }
                return null;
            }

            return $response;

        } catch (\Exception $e) {
            Log::error('Demand forecast failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage(),
            ]);

            if (config('ml.fallback.use_heuristic')) {
                return $this->fallbackForecast($product, $days);
            }

            return null;
        }
    }

    /**
     * Calcula punto de reorden óptimo
     *
     * @param Product $product
     * @return array|null
     */
    public function calculateReorderPoint(Product $product): ?array
    {
        try {
            $forecast = $this->forecast($product, $product->lead_time_dias ?? 7);

            if (!$forecast) {
                return $this->fallbackReorderPoint($product);
            }

            $demandaDuranteLeadTime = array_sum(array_slice($forecast['forecast'] ?? [], 0, $product->lead_time_dias ?? 7));
            $stockSeguridad = $demandaDuranteLeadTime * 0.5; // 50% de seguridad

            return [
                'reorder_point' => ceil($demandaDuranteLeadTime + $stockSeguridad),
                'demand_during_lead_time' => $demandaDuranteLeadTime,
                'safety_stock' => $stockSeguridad,
                'current_stock' => $product->existencias,
                'should_reorder' => $product->existencias <= ($demandaDuranteLeadTime + $stockSeguridad),
            ];

        } catch (\Exception $e) {
            Log::error('Reorder point calculation failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage(),
            ]);

            return $this->fallbackReorderPoint($product);
        }
    }

    /**
     * Identifica productos con riesgo de stock-out
     *
     * @param int $days Días a analizar
     * @return array
     */
    public function identifyStockoutRisks(int $days = 7): array
    {
        $products = Product::where('activo', 1)
            ->where('existencias', '>', 0)
            ->get();

        $risks = [];

        foreach ($products as $product) {
            $forecast = $this->forecast($product, $days);
            
            if ($forecast) {
                $demandaEstimada = array_sum($forecast['forecast'] ?? []);
                
                if ($product->existencias < $demandaEstimada) {
                    $risks[] = [
                        'product_id' => $product->id,
                        'nombre' => $product->nombre,
                        'stock_actual' => $product->existencias,
                        'demanda_estimada' => $demandaEstimada,
                        'deficit' => $demandaEstimada - $product->existencias,
                        'dias_hasta_stockout' => $this->calculateDaysUntilStockout($product, $forecast['forecast'] ?? []),
                    ];
                }
            }
        }

        usort($risks, fn($a, $b) => $a['dias_hasta_stockout'] <=> $b['dias_hasta_stockout']);

        return $risks;
    }

    /**
     * Extrae features del producto para forecasting
     */
    protected function extractProductFeatures(Product $product): array
    {
        // Obtener ventas históricas
        $ventas = DB::table('vw_ventas_diarias_producto')
            ->where('product_id', $product->id)
            ->orderBy('fecha', 'desc')
            ->limit(90) // Últimos 90 días
            ->get();

        return [
            'product_id' => $product->id,
            'categoria' => $product->categoria,
            'subcategoria' => $product->subcategoria,
            'precio_actual' => $product->precio_venta,
            'estacional' => $product->estacional,
            'temporada' => $product->temporada,
            
            // Ventas históricas
            'ventas_historicas' => $ventas->pluck('unidades_vendidas')->toArray(),
            'fechas' => $ventas->pluck('fecha')->toArray(),
            
            // Estadísticas
            'promedio_diario' => $ventas->avg('unidades_vendidas'),
            'desviacion_std' => $this->calculateStd($ventas->pluck('unidades_vendidas')->toArray()),
            'tendencia' => $this->calculateTrend($ventas->pluck('unidades_vendidas')->toArray()),
            
            // Stock
            'stock_actual' => $product->existencias,
            'stock_minimo' => $product->stock_minimo,
            'lead_time_dias' => $product->lead_time_dias,
        ];
    }

    /**
     * Fallback: Forecast simple basado en promedio móvil
     */
    protected function fallbackForecast(Product $product, int $days): array
    {
        $ventas = DB::table('vw_ventas_diarias_producto')
            ->where('product_id', $product->id)
            ->orderBy('fecha', 'desc')
            ->limit(30)
            ->get();

        $promedio = $ventas->avg('unidades_vendidas') ?? 0;
        
        // Ajustar por tendencia
        $tendencia = $this->calculateTrend($ventas->pluck('unidades_vendidas')->toArray());
        
        $forecast = [];
        for ($i = 0; $i < $days; $i++) {
            $forecast[] = max(0, $promedio + ($tendencia * $i));
        }

        return [
            'forecast' => $forecast,
            'confidence' => 0.5,
            'source' => 'fallback_moving_average',
        ];
    }

    /**
     * Fallback: Punto de reorden simple
     */
    protected function fallbackReorderPoint(Product $product): array
    {
        $leadTime = $product->lead_time_dias ?? 7;
        
        $ventas = DB::table('vw_ventas_diarias_producto')
            ->where('product_id', $product->id)
            ->orderBy('fecha', 'desc')
            ->limit(30)
            ->get();

        $promedioDiario = $ventas->avg('unidades_vendidas') ?? 0;
        $demandaDuranteLeadTime = $promedioDiario * $leadTime;
        $stockSeguridad = $demandaDuranteLeadTime * 0.5;

        return [
            'reorder_point' => ceil($demandaDuranteLeadTime + $stockSeguridad),
            'demand_during_lead_time' => $demandaDuranteLeadTime,
            'safety_stock' => $stockSeguridad,
            'current_stock' => $product->existencias,
            'should_reorder' => $product->existencias <= ($demandaDuranteLeadTime + $stockSeguridad),
            'source' => 'fallback_simple',
        ];
    }

    /**
     * Calcula días hasta stock-out
     */
    protected function calculateDaysUntilStockout(Product $product, array $forecast): int
    {
        $stock = $product->existencias;
        $days = 0;

        foreach ($forecast as $demanda) {
            $stock -= $demanda;
            $days++;
            
            if ($stock <= 0) {
                return $days;
            }
        }

        return count($forecast) + 1; // Más allá del forecast
    }

    /**
     * Calcula desviación estándar
     */
    protected function calculateStd(array $values): float
    {
        if (empty($values)) return 0;
        
        $mean = array_sum($values) / count($values);
        $variance = array_sum(array_map(fn($x) => pow($x - $mean, 2), $values)) / count($values);
        
        return sqrt($variance);
    }

    /**
     * Calcula tendencia (pendiente de regresión lineal simple)
     */
    protected function calculateTrend(array $values): float
    {
        if (count($values) < 2) return 0;
        
        $n = count($values);
        $x = range(0, $n - 1);
        $y = $values;
        
        $sumX = array_sum($x);
        $sumY = array_sum($y);
        $sumXY = array_sum(array_map(fn($xi, $yi) => $xi * $yi, $x, $y));
        $sumX2 = array_sum(array_map(fn($xi) => $xi * $xi, $x));
        
        $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        
        return $slope;
    }
}
