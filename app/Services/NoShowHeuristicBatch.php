<?php
namespace App\Services;

use App\Models\VwNoShowFeatures;

class NoShowHeuristicBatch
{
    public static function scoresFor(array $appointmentIds): array
    {
        if (empty($appointmentIds)) return [];
        $rows = VwNoShowFeatures::whereIn('appointment_id', $appointmentIds)->get()
            ->keyBy('appointment_id');

        $scores = [];
        foreach ($appointmentIds as $id) {
            $r = $rows->get($id);
            $p = 0.2;
            if ($r) {
                if (in_array((int)$r->dow, [1,7])) $p += 0.1;                    // fin de semana
                if ((int)$r->antelacion_horas < 12) $p += 0.15;                  // poca antelación
                $h = (int)$r->hora;
                if (($h >= 12 && $h <= 14) || ($h >= 18 && $h <= 21)) $p += 0.1; // horas pico
                if ((int)$r->label_no_show === 1) $p += 0.2;                     // histórico
            }
            $p = max(0.0, min(1.0, $p));
            $scores[$id] = [
                'p'      => $p,
                'bucket' => $p >= 0.7 ? 'alto' : ($p >= 0.4 ? 'medio' : 'bajo'),
            ];
        }
        return $scores;
    }
}
