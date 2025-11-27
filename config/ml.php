<?php

return [
    /*
    |--------------------------------------------------------------------------
    | ML Microservice Configuration
    |--------------------------------------------------------------------------
    |
    | Configuración para comunicación con el microservicio de Machine Learning
    | implementado en Python (FastAPI/Flask).
    |
    */

    'enabled' => env('ML_ENABLED', false),

    'base_url' => env('ML_SERVICE_URL', 'http://localhost:8000'),

    'timeout' => env('ML_SERVICE_TIMEOUT', 30), // segundos

    'retry' => [
        'times' => env('ML_RETRY_TIMES', 3),
        'sleep' => env('ML_RETRY_SLEEP', 1000), // milisegundos
    ],

    /*
    |--------------------------------------------------------------------------
    | API Endpoints
    |--------------------------------------------------------------------------
    */

    'endpoints' => [
        'no_show_predict' => '/api/v1/predict/no-show',
        'product_recommend' => '/api/v1/recommend/products',
        'demand_forecast' => '/api/v1/forecast/demand',
        'customer_segment' => '/api/v1/segment/customer',
        'model_info' => '/api/v1/models/{name}',
        'health_check' => '/health',
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    */

    'cache' => [
        'enabled' => env('ML_CACHE_ENABLED', true),
        'ttl' => env('ML_CACHE_TTL', 3600), // 1 hora por defecto
        'prefix' => 'ml_prediction:',
    ],

    /*
    |--------------------------------------------------------------------------
    | Model Names
    |--------------------------------------------------------------------------
    */

    'models' => [
        'no_show_predictor' => 'no_show_predictor',
        'product_recommender' => 'product_recommender',
        'demand_forecaster' => 'demand_forecaster',
        'customer_segmenter' => 'customer_segmenter',
        'churn_predictor' => 'churn_predictor',
    ],

    /*
    |--------------------------------------------------------------------------
    | Fallback Behavior
    |--------------------------------------------------------------------------
    |
    | Qué hacer cuando el servicio ML no está disponible
    |
    */

    'fallback' => [
        'use_heuristic' => true, // Usar heurística si ML falla
        'log_failures' => true,
        'throw_exceptions' => env('ML_THROW_EXCEPTIONS', false),
    ],
];
