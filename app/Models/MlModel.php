<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MlModel extends Model
{
    use HasFactory;

    protected $table = 'ml_models';

    protected $fillable = [
        'nombre',
        'version',
        'algoritmo',
        'ruta_archivo',
        'metricas',
        'parametros',
        'fecha_entrenamiento',
        'registros_entrenamiento',
        'activo',
        'notas',
    ];

    protected $casts = [
        'metricas' => 'array',
        'parametros' => 'array',
        'fecha_entrenamiento' => 'datetime',
        'registros_entrenamiento' => 'integer',
        'activo' => 'boolean',
    ];

    // Constantes
    public const NOMBRES = [
        'no_show_predictor',
        'product_recommender',
        'demand_forecaster',
        'customer_segmenter',
        'churn_predictor',
    ];

    // Relaciones
    public function predictions()
    {
        return $this->hasMany(MlPrediction::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('activo', true);
    }

    public function scopeByName($query, $nombre)
    {
        return $query->where('nombre', $nombre);
    }

    public function scopeLatestVersion($query, $nombre)
    {
        return $query->where('nombre', $nombre)
            ->orderBy('version', 'desc')
            ->first();
    }

    // Helpers
    public function activate()
    {
        // Desactivar otros modelos del mismo nombre
        static::where('nombre', $this->nombre)
            ->where('id', '!=', $this->id)
            ->update(['activo' => false]);

        $this->update(['activo' => true]);
    }

    public function getAccuracyAttribute()
    {
        return $this->metricas['accuracy'] ?? null;
    }

    public function getPrecisionAttribute()
    {
        return $this->metricas['precision'] ?? null;
    }

    public function getRecallAttribute()
    {
        return $this->metricas['recall'] ?? null;
    }
}

