<?php

namespace App\Services;

use App\Models\VwNoShowFeatures;
use Illuminate\Support\Collection;

/**
 * Calcula el riesgo de no-show (no presentarse) para citas
 */
class NoShowRiskCalculator
{
    /**
     * Calcula el riesgo para una colección de citas
     */
    public function calculateForAppointments(Collection $appointments): Collection
    {
        $ids = $appointments->pluck('id')->all();
        
        if (empty($ids)) {
            return $appointments;
        }
        
        $features = VwNoShowFeatures::whereIn('appointment_id', $ids)
            ->get()
            ->keyBy('appointment_id');
        
        return $appointments->map(function ($appointment) use ($features) {
            $feature = $features->get($appointment->id);
            $probability = $this->calculateProbability($feature);
            
            $appointment->riesgo_no_show = $probability;
            $appointment->riesgo_bucket = $this->getBucket($probability);
            
            return $appointment;
        });
    }

    /**
     * Calcula la probabilidad de no-show basado en características
     */
    private function calculateProbability($feature): float
    {
        $probability = 0.2; // Base risk
        
        if (!$feature) {
            return $probability;
        }
        
        // Factor: Fin de semana (L=1, D=7)
        if (in_array((int)$feature->dow, [1, 7])) {
            $probability += 0.1;
        }
        
        // Factor: Poca antelación
        if ((int)$feature->antelacion_horas < 12) {
            $probability += 0.15;
        }
        
        // Factor: Horas pico
        $hour = (int)$feature->hora;
        if (($hour >= 12 && $hour <= 14) || ($hour >= 18 && $hour <= 21)) {
            $probability += 0.1;
        }
        
        // Factor: Histórico de no-show
        if ((int)$feature->label_no_show === 1) {
            $probability += 0.2;
        }
        
        // Limitar entre 0 y 1
        return max(0.0, min(1.0, $probability));
    }

    /**
     * Determina el bucket de riesgo según la probabilidad
     */
    private function getBucket(float $probability): string
    {
        if ($probability >= 0.7) {
            return 'alto';
        }
        
        if ($probability >= 0.4) {
            return 'medio';
        }
        
        return 'bajo';
    }
}
