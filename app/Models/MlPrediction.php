<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MlPrediction extends Model
{
    use HasFactory;

    protected $table = 'ml_predictions';
    
    public $timestamps = false; // Solo tiene created_at

    protected $fillable = [
        'ml_model_id',
        'tipo_entidad',
        'entidad_id',
        'prediccion',
        'features_usados',
        'resultado_real',
    ];

    protected $casts = [
        'prediccion' => 'array',
        'features_usados' => 'array',
        'created_at' => 'datetime',
    ];

    // Constantes
    public const TIPOS_ENTIDAD = ['appointment', 'product', 'customer', 'pet'];

    // Relaciones
    public function mlModel()
    {
        return $this->belongsTo(MlModel::class);
    }

    // Relación polimórfica (opcional, para acceso directo a la entidad)
    public function entidad()
    {
        $models = [
            'appointment' => Appointment::class,
            'product' => Product::class,
            'customer' => Owner::class,
            'pet' => Pet::class,
        ];

        $modelClass = $models[$this->tipo_entidad] ?? null;
        
        if (!$modelClass) return null;

        return $modelClass::find($this->entidad_id);
    }

    // Scopes
    public function scopeForModel($query, $modelId)
    {
        return $query->where('ml_model_id', $modelId);
    }

    public function scopeForEntity($query, $tipo, $id)
    {
        return $query->where('tipo_entidad', $tipo)
            ->where('entidad_id', $id);
    }

    public function scopeWithFeedback($query)
    {
        return $query->whereNotNull('resultado_real');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Helpers
    public function getProbabilityAttribute()
    {
        return $this->prediccion['probability'] ?? null;
    }

    public function getClassAttribute()
    {
        return $this->prediccion['class'] ?? null;
    }

    public function setFeedback($resultadoReal)
    {
        $this->update(['resultado_real' => $resultadoReal]);
    }

    public function isCorrect()
    {
        if (!$this->resultado_real) return null;
        
        return $this->class === $this->resultado_real;
    }
}

