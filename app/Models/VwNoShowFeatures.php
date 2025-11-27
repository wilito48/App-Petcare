<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VwNoShowFeatures extends Model
{
    protected $table = 'vw_no_show_features';
    public $timestamps = false;

    // La vista devuelve una fila por cita -> PK lógico
    protected $primaryKey = 'appointment_id';
    public $incrementing = false;     // es una vista
    protected $keyType = 'int';       // por claridad (normalmente Eloquent ya asume int)

    // Solo lectura; evita mass assignment por accidente
    protected $guarded = [];

    protected $casts = [
        'precio'            => 'float',
        'created_at'        => 'datetime',
        'inicio'            => 'datetime',
        'antelacion_horas'  => 'int',
        'dow'               => 'int',
        'hora'              => 'int',
        'label_no_show'     => 'int',
        'specie_id'         => 'int',
        'edad_meses'        => 'int',
        'peso_actual'       => 'float',
    ];

    // Azúcar sintáctico para reusar en el index
    public function scopeForAppointments($q, array $ids)
    {
        return $q->whereIn('appointment_id', $ids);
    }
}
