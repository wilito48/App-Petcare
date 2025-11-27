<?php
namespace App\Services;
use App\Models\VwNoShowFeatures;

class NoShowHeuristic
{
    public static function scoreForAppointment(int $appointmentId): float
    {
        $r = VwNoShowFeatures::find($appointmentId);
        if (!$r) return 0.2;

        $p = 0.2;
        if (in_array($r->dow, [1,7])) $p += 0.1; // domingo/sábado
        if ($r->antelacion_horas < 12) $p += 0.15;
        if (($r->hora >= 12 && $r->hora <= 14) || ($r->hora >= 18 && $r->hora <= 21)) $p += 0.1;
        if ((int)$r->label_no_show === 1) $p += 0.2;

        return max(0.0, min(1.0, $p));
    }

    public static function bucket(float $p): string
    {
        return $p >= 0.7 ? 'alto' : ($p >= 0.4 ? 'medio' : 'bajo');
    }
}
