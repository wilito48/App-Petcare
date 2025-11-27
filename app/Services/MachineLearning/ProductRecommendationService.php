<?php

namespace App\Services\MachineLearning;

use App\Models\Owner;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

/**
 * Servicio para recomendación de productos usando ML
 */
class ProductRecommendationService extends MlApiService
{
    /**
     * Obtiene recomendaciones de productos para un cliente
     *
     * @param Owner $owner
     * @param int $limit Número de productos a recomendar
     * @return array|null
     */
    public function recommendForOwner(Owner $owner, int $limit = 10): ?array
    {
        try {
            $features = $this->extractOwnerFeatures($owner);

            $cacheKey = "product_rec:owner:{$owner->id}:{$limit}";

            $endpoint = config('ml.endpoints.product_recommend');
            $response = $this->post($endpoint, [
                'owner_id' => $owner->id,
                'features' => $features,
                'limit' => $limit,
            ], $cacheKey, 1800); // Cache 30 minutos

            if (!$response) {
                // Fallback a recomendaciones simples
                if (config('ml.fallback.use_heuristic')) {
                    return $this->fallbackRecommendations($owner, $limit);
                }
                return null;
            }

            return $response;

        } catch (\Exception $e) {
            Log::error('Product recommendation failed', [
                'owner_id' => $owner->id,
                'error' => $e->getMessage(),
            ]);

            if (config('ml.fallback.use_heuristic')) {
                return $this->fallbackRecommendations($owner, $limit);
            }

            return null;
        }
    }

    /**
     * Obtiene productos frecuentemente comprados juntos
     *
     * @param Product $product
     * @param int $limit
     * @return array|null
     */
    public function frequentlyBoughtTogether(Product $product, int $limit = 5): ?array
    {
        try {
            $cacheKey = "product_fbt:{$product->id}:{$limit}";

            $endpoint = config('ml.endpoints.product_recommend');
            $response = $this->post($endpoint, [
                'product_id' => $product->id,
                'type' => 'frequently_bought_together',
                'limit' => $limit,
            ], $cacheKey, 3600); // Cache 1 hora

            if (!$response) {
                return $this->fallbackFrequentlyBought($product, $limit);
            }

            return $response;

        } catch (\Exception $e) {
            Log::error('Frequently bought together failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage(),
            ]);

            return $this->fallbackFrequentlyBought($product, $limit);
        }
    }

    /**
     * Recomendaciones basadas en especie de mascota
     *
     * @param int $specieId
     * @param int $limit
     * @return array|null
     */
    public function recommendBySpecie(int $specieId, int $limit = 10): ?array
    {
        try {
            $cacheKey = "product_rec:specie:{$specieId}:{$limit}";

            $endpoint = config('ml.endpoints.product_recommend');
            $response = $this->post($endpoint, [
                'specie_id' => $specieId,
                'type' => 'by_specie',
                'limit' => $limit,
            ], $cacheKey, 7200); // Cache 2 horas

            if (!$response) {
                return $this->fallbackBySpecie($specieId, $limit);
            }

            return $response;

        } catch (\Exception $e) {
            Log::error('Specie-based recommendation failed', [
                'specie_id' => $specieId,
                'error' => $e->getMessage(),
            ]);

            return $this->fallbackBySpecie($specieId, $limit);
        }
    }

    /**
     * Extrae features del cliente para recomendaciones
     */
    protected function extractOwnerFeatures(Owner $owner): array
    {
        $pets = $owner->pets;
        $sales = $owner->sales()->where('estado', 'COMPLETADA')->get();

        return [
            // Features del cliente
            'owner_id' => $owner->id,
            'edad' => $owner->edad,
            'num_mascotas' => $pets->count(),
            'especies' => $pets->pluck('specie_id')->unique()->values()->toArray(),

            // Features de compras
            'total_compras' => $sales->count(),
            'valor_total' => $sales->sum('total'),
            'ticket_promedio' => $sales->avg('total'),
            'ultima_compra_dias' => $sales->max('created_at') 
                ? now()->diffInDays($sales->max('created_at'))
                : 999,

            // Productos comprados previamente
            'productos_comprados' => $sales->flatMap(fn($s) => $s->items->pluck('product_id'))
                ->unique()
                ->values()
                ->toArray(),

            // Categorías preferidas
            'categorias_compradas' => $sales->flatMap(fn($s) => 
                $s->items->map(fn($i) => $i->product->categoria)
            )->filter()->unique()->values()->toArray(),
        ];
    }

    /**
     * Fallback: Recomendaciones simples basadas en popularidad
     */
    protected function fallbackRecommendations(Owner $owner, int $limit): array
    {
        // Productos más vendidos que el cliente no ha comprado
        $comprados = $owner->sales()
            ->where('estado', 'COMPLETADA')
            ->with('items')
            ->get()
            ->flatMap(fn($s) => $s->items->pluck('product_id'))
            ->unique()
            ->toArray();

        $populares = Product::where('activo', 1)
            ->whereNotIn('id', $comprados)
            ->withCount(['saleItems' => function($q) {
                $q->whereHas('sale', fn($q) => $q->where('estado', 'COMPLETADA'));
            }])
            ->orderBy('sale_items_count', 'desc')
            ->limit($limit)
            ->get();

        return [
            'products' => $populares->map(fn($p) => [
                'product_id' => $p->id,
                'nombre' => $p->nombre,
                'precio' => $p->precio_venta,
                'score' => 0.5, // Score bajo para fallback
                'reason' => 'popular',
            ])->toArray(),
            'source' => 'fallback_popularity',
        ];
    }

    /**
     * Fallback: Productos frecuentemente comprados juntos
     */
    protected function fallbackFrequentlyBought(Product $product, int $limit): array
    {
        // Productos comprados en las mismas órdenes
        $related = \DB::table('sale_items as si1')
            ->join('sale_items as si2', 'si1.sale_id', '=', 'si2.sale_id')
            ->join('products', 'products.id', '=', 'si2.product_id')
            ->where('si1.product_id', $product->id)
            ->where('si2.product_id', '!=', $product->id)
            ->where('products.activo', 1)
            ->select('si2.product_id', 'products.nombre', 'products.precio_venta', \DB::raw('COUNT(*) as frequency'))
            ->groupBy('si2.product_id', 'products.nombre', 'products.precio_venta')
            ->orderBy('frequency', 'desc')
            ->limit($limit)
            ->get();

        return [
            'products' => $related->map(fn($p) => [
                'product_id' => $p->product_id,
                'nombre' => $p->nombre,
                'precio' => $p->precio_venta,
                'score' => min(1.0, $p->frequency / 10),
                'reason' => 'frequently_bought_together',
            ])->toArray(),
            'source' => 'fallback_association',
        ];
    }

    /**
     * Fallback: Productos por especie
     */
    protected function fallbackBySpecie(int $specieId, int $limit): array
    {
        $products = Product::where('activo', 1)
            ->whereJsonContains('especies_aplicables', (string)$specieId)
            ->orWhereNull('especies_aplicables')
            ->limit($limit)
            ->get();

        return [
            'products' => $products->map(fn($p) => [
                'product_id' => $p->id,
                'nombre' => $p->nombre,
                'precio' => $p->precio_venta,
                'score' => 0.6,
                'reason' => 'specie_match',
            ])->toArray(),
            'source' => 'fallback_specie',
        ];
    }
}
