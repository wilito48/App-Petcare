<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'dosis',
        'fecha_caducidad',
        'tipo',
        'descripcion',       
        'frecuencia',        
        'estado',            
        'user_id'            
    ];

    public function pets()
    {
        return $this->belongsToMany(Pet::class)
            ->withPivot('fecha_aplicacion', 'observaciones_aplicacion')
            ->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the badge configuration for the current status.
     */
    public function getStatusBadgeConfigAttribute()
    {
        $estadoConfig = [
            'activo'     => ['color' => 'success', 'icon' => 'fa-check-circle', 'pulse' => true],
            'suspendido' => ['color' => 'warning', 'icon' => 'fa-pause-circle', 'pulse' => false],
            'inactivo'   => ['color' => 'secondary', 'icon' => 'fa-times-circle', 'pulse' => false]
        ];

        return $estadoConfig[$this->estado] ?? $estadoConfig['inactivo'];
    }

    /**
     * Check if the treatment is expired.
     */
    public function getIsExpiredAttribute()
    {
        return \Illuminate\Support\Carbon::parse($this->fecha_caducidad)->isPast();
    }

    /**
     * Get formatted expiration date.
     */
    public function getFormattedExpirationAttribute()
    {
        return \Illuminate\Support\Carbon::parse($this->fecha_caducidad)->format('d/m/Y');
    }
}
