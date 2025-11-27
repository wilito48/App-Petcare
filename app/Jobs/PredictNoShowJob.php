<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\MachineLearning\NoShowPredictionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PredictNoShowJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $appointmentId;
    public $tries = 3;
    public $timeout = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(int $appointmentId)
    {
        $this->appointmentId = $appointmentId;
    }

    /**
     * Execute the job.
     */
    public function handle(NoShowPredictionService $predictionService): void
    {
        $appointment = Appointment::find($this->appointmentId);

        if (!$appointment) {
            Log::warning("Appointment not found for no-show prediction", [
                'appointment_id' => $this->appointmentId
            ]);
            return;
        }

        try {
            $prediction = $predictionService->predict($appointment);

            if ($prediction) {
                Log::info("No-show prediction completed", [
                    'appointment_id' => $this->appointmentId,
                    'probability' => $prediction['probability'] ?? null,
                    'class' => $prediction['class'] ?? null,
                ]);

                // Aquí podrías enviar notificaciones si el riesgo es alto
                if (($prediction['probability'] ?? 0) > 0.7) {
                    // TODO: Enviar recordatorio adicional
                    Log::info("High no-show risk detected", [
                        'appointment_id' => $this->appointmentId,
                    ]);
                }
            }

        } catch (\Exception $e) {
            Log::error("No-show prediction job failed", [
                'appointment_id' => $this->appointmentId,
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
        Log::error("No-show prediction job failed permanently", [
            'appointment_id' => $this->appointmentId,
            'error' => $exception->getMessage(),
        ]);
    }
}
