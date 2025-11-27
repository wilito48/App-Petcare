<?php

namespace App\Jobs;

use App\Models\MlModel;
use App\Models\MlPrediction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdateModelMetricsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $modelId;
    public $tries = 2;
    public $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(int $modelId)
    {
        $this->modelId = $modelId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $model = MlModel::find($this->modelId);

        if (!$model) {
            Log::warning("ML Model not found for metrics update", [
                'model_id' => $this->modelId
            ]);
            return;
        }

        try {
            // Obtener predicciones con feedback
            $predictions = MlPrediction::forModel($model->id)
                ->withFeedback()
                ->recent(30) // Últimos 30 días
                ->get();

            if ($predictions->isEmpty()) {
                Log::info("No predictions with feedback found", [
                    'model_id' => $model->id,
                ]);
                return;
            }

            // Calcular métricas de producción
            $totalPredictions = $predictions->count();
            $correctPredictions = $predictions->filter->isCorrect()->count();
            $accuracy = $correctPredictions / $totalPredictions;

            // Calcular precision y recall (para clasificación binaria)
            $truePositives = $predictions->filter(function($p) {
                return $p->class === 'alto' && $p->resultado_real === 'alto';
            })->count();

            $falsePositives = $predictions->filter(function($p) {
                return $p->class === 'alto' && $p->resultado_real !== 'alto';
            })->count();

            $falseNegatives = $predictions->filter(function($p) {
                return $p->class !== 'alto' && $p->resultado_real === 'alto';
            })->count();

            $precision = ($truePositives + $falsePositives) > 0 
                ? $truePositives / ($truePositives + $falsePositives)
                : 0;

            $recall = ($truePositives + $falseNegatives) > 0
                ? $truePositives / ($truePositives + $falseNegatives)
                : 0;

            $f1Score = ($precision + $recall) > 0
                ? 2 * ($precision * $recall) / ($precision + $recall)
                : 0;

            // Actualizar métricas del modelo
            $currentMetrics = $model->metricas ?? [];
            $currentMetrics['production_accuracy'] = round($accuracy, 4);
            $currentMetrics['production_precision'] = round($precision, 4);
            $currentMetrics['production_recall'] = round($recall, 4);
            $currentMetrics['production_f1'] = round($f1Score, 4);
            $currentMetrics['production_sample_size'] = $totalPredictions;
            $currentMetrics['last_updated'] = now()->toIso8601String();

            $model->update(['metricas' => $currentMetrics]);

            Log::info("Model metrics updated successfully", [
                'model_id' => $model->id,
                'accuracy' => $accuracy,
                'sample_size' => $totalPredictions,
            ]);

        } catch (\Exception $e) {
            Log::error("Model metrics update failed", [
                'model_id' => $this->modelId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Model metrics update job failed permanently", [
            'model_id' => $this->modelId,
            'error' => $exception->getMessage(),
        ]);
    }
}
