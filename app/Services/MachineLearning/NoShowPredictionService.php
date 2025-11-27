<?php

namespace App\Services\MachineLearning;

use App\Models\Appointment;
use Illuminate\Support\Facades\Log;

/**
 * Servicio para predicción de no-shows usando ML
 */
class NoShowPredictionService extends MlApiService
{
    /**
     * Predice la probabilidad de no-show para una cita
     *
     * @param Appointment $appointment
     * @return array|null ['probability' => float, 'class' => string, 'confidence' => float]
     */
    public function predict(Appointment $appointment): ?array
    {
        try {
            // Extraer features de la cita
            $features = $this->extractFeatures($appointment);

            // Cache key único para esta predicción
            $cacheKey = "no_show:{$appointment->id}";

            // Llamar al servicio ML
            $endpoint = config('ml.endpoints.no_show_predict');
            $response = $this->post($endpoint, [
                'appointment_id' => $appointment->id,
                'features' => $features,
            ], $cacheKey);

            if (!$response) {
                // Fallback a heurística si ML falla
                if (config('ml.fallback.use_heuristic')) {
                    return $this->fallbackHeuristic($appointment);
                }
                return null;
            }

            // Guardar predicción en BD
            $this->logPrediction(
                config('ml.models.no_show_predictor'),
                'appointment',
                $appointment->id,
                $response,
                $features
            );

            return $response;

        } catch (\Exception $e) {
            Log::error('No-show prediction failed', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage(),
            ]);

            // Fallback a heurística
            if (config('ml.fallback.use_heuristic')) {
                return $this->fallbackHeuristic($appointment);
            }

            return null;
        }
    }

    /**
     * Predice no-shows para múltiples citas (batch)
     *
     * @param \Illuminate\Support\Collection $appointments
     * @return array
     */
    public function predictBatch($appointments): array
    {
        $predictions = [];

        foreach ($appointments as $appointment) {
            $predictions[$appointment->id] = $this->predict($appointment);
        }

        return $predictions;
    }

    /**
     * Actualiza el resultado real de una predicción (feedback loop)
     *
     * @param Appointment $appointment
     * @param string $resultado 'show' | 'no_show'
     * @return bool
     */
    public function updateFeedback(Appointment $appointment, string $resultado): bool
    {
        try {
            $prediction = \App\Models\MlPrediction::forEntity('appointment', $appointment->id)
                ->latest()
                ->first();

            if ($prediction) {
                $prediction->setFeedback($resultado);
                Log::info('No-show prediction feedback updated', [
                    'appointment_id' => $appointment->id,
                    'resultado' => $resultado,
                ]);
                return true;
            }

            return false;

        } catch (\Exception $e) {
            Log::error('Failed to update no-show feedback', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Extrae features de una cita para el modelo ML
     */
    protected function extractFeatures(Appointment $appointment): array
    {
        $pet = $appointment->pet;
        $owner = $appointment->owner;

        return [
            // Features temporales
            'antelacion_horas' => now()->diffInHours($appointment->inicio),
            'dow' => $appointment->inicio->dayOfWeek,
            'hora' => $appointment->inicio->hour,
            'mes' => $appointment->inicio->month,

            // Features de la cita
            'tipo' => $appointment->tipo,
            'canal' => $appointment->canal,
            'precio' => $appointment->precio ?? 0,
            'confirmado' => $appointment->confirmado_at ? 1 : 0,
            'metodo_confirmacion' => $appointment->confirmacion_metodo,

            // Features de la mascota
            'specie_id' => $pet->specie_id ?? null,
            'edad_meses' => $pet->nacimiento ? now()->diffInMonths($pet->nacimiento) : null,
            'peso_actual' => $pet->peso_actual,
            'vacunas_al_dia' => $pet->vacunas_al_dia ? 1 : 0,

            // Features del dueño
            'num_mascotas' => $owner->pets()->count(),
            'edad_owner' => $owner->edad,

            // Features históricas
            'citas_previas' => $owner->appointments()->where('estado', 'COMPLETADA')->count(),
            'no_shows_previos' => $owner->appointments()->where('estado', 'NO_SHOW')->count(),
        ];
    }

    /**
     * Heurística de fallback cuando ML no está disponible
     */
    protected function fallbackHeuristic(Appointment $appointment): array
    {
        // Usar el NoShowRiskCalculator existente
        $calculator = app(\App\Services\NoShowRiskCalculator::class);
        $appointments = collect([$appointment]);
        $result = $calculator->calculateForAppointments($appointments);
        
        $appointmentWithRisk = $result->first();

        return [
            'probability' => $appointmentWithRisk->riesgo_no_show ?? 0.2,
            'class' => $appointmentWithRisk->riesgo_bucket ?? 'bajo',
            'confidence' => 0.6, // Baja confianza para heurística
            'source' => 'heuristic_fallback',
        ];
    }
}
