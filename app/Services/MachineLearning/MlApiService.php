<?php

namespace App\Services\MachineLearning;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\MlModel;
use App\Models\MlPrediction;

/**
 * Servicio base para comunicación con el microservicio ML de Python
 */
class MlApiService
{
    protected $baseUrl;
    protected $timeout;
    protected $retryTimes;
    protected $retrySleep;

    public function __construct()
    {
        $this->baseUrl = config('ml.base_url');
        $this->timeout = config('ml.timeout');
        $this->retryTimes = config('ml.retry.times');
        $this->retrySleep = config('ml.retry.sleep');
    }

    /**
     * Verifica si el servicio ML está habilitado
     */
    public function isEnabled(): bool
    {
        return config('ml.enabled', false);
    }

    /**
     * Health check del servicio ML
     */
    public function healthCheck(): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get($this->buildUrl('/health'));

            return [
                'status' => $response->successful() ? 'healthy' : 'unhealthy',
                'response_time' => $response->transferStats?->getTransferTime() ?? null,
                'data' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('ML Service health check failed', ['error' => $e->getMessage()]);
            
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Realiza una petición POST al servicio ML
     */
    protected function post(string $endpoint, array $data, ?string $cacheKey = null, ?int $cacheTtl = null)
    {
        // Verificar si está habilitado
        if (!$this->isEnabled()) {
            throw new \Exception('ML Service is not enabled. Set ML_ENABLED=true in .env');
        }

        // Verificar cache si está habilitado
        if ($cacheKey && config('ml.cache.enabled')) {
            $cached = Cache::get($this->getCacheKey($cacheKey));
            if ($cached) {
                Log::info('ML prediction served from cache', ['key' => $cacheKey]);
                return $cached;
            }
        }

        try {
            $response = Http::timeout($this->timeout)
                ->retry($this->retryTimes, $this->retrySleep)
                ->post($this->buildUrl($endpoint), $data);

            if (!$response->successful()) {
                throw new \Exception("ML API error: " . $response->body());
            }

            $result = $response->json();

            // Guardar en cache si está habilitado
            if ($cacheKey && config('ml.cache.enabled')) {
                $ttl = $cacheTtl ?? config('ml.cache.ttl');
                Cache::put($this->getCacheKey($cacheKey), $result, $ttl);
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('ML API request failed', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
                'data' => $data,
            ]);

            if (config('ml.fallback.throw_exceptions')) {
                throw $e;
            }

            return null;
        }
    }

    /**
     * Realiza una petición GET al servicio ML
     */
    protected function get(string $endpoint, array $params = [])
    {
        if (!$this->isEnabled()) {
            throw new \Exception('ML Service is not enabled');
        }

        try {
            $response = Http::timeout($this->timeout)
                ->retry($this->retryTimes, $this->retrySleep)
                ->get($this->buildUrl($endpoint), $params);

            if (!$response->successful()) {
                throw new \Exception("ML API error: " . $response->body());
            }

            return $response->json();

        } catch (\Exception $e) {
            Log::error('ML API GET request failed', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            if (config('ml.fallback.throw_exceptions')) {
                throw $e;
            }

            return null;
        }
    }

    /**
     * Guarda la predicción en la base de datos
     */
    protected function logPrediction(
        string $modelName,
        string $tipoEntidad,
        int $entidadId,
        array $prediccion,
        ?array $features = null
    ): ?MlPrediction {
        try {
            // Obtener el modelo activo
            $mlModel = MlModel::active()
                ->byName($modelName)
                ->first();

            if (!$mlModel) {
                Log::warning("No active ML model found for: {$modelName}");
                return null;
            }

            return MlPrediction::create([
                'ml_model_id' => $mlModel->id,
                'tipo_entidad' => $tipoEntidad,
                'entidad_id' => $entidadId,
                'prediccion' => $prediccion,
                'features_usados' => $features,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to log ML prediction', [
                'model' => $modelName,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Construye la URL completa
     */
    protected function buildUrl(string $path): string
    {
        return rtrim($this->baseUrl, '/') . '/' . ltrim($path, '/');
    }

    /**
     * Genera la clave de cache
     */
    protected function getCacheKey(string $key): string
    {
        return config('ml.cache.prefix') . $key;
    }

    /**
     * Limpia el cache de predicciones
     */
    public function clearCache(?string $pattern = null): void
    {
        if ($pattern) {
            Cache::forget($this->getCacheKey($pattern));
        } else {
            // Limpiar todo el cache ML (requiere Redis/Memcached)
            Log::info('ML cache cleared');
        }
    }
}
