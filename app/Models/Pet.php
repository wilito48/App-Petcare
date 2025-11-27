<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'foto',
        'nombre',
        'raza',
        'color',
        'specie_id',
        'observaciones',
        'fecha_consulta',
        'sexo',
        'adoptable',
        'owner_id',
        'nacimiento',
        'peso_actual',
        'vacunas_al_dia',
        'alergias',
        'activo',
        // ML Fields
        'microchip',
        'esterilizado',
        'fecha_esterilizacion',
        'condiciones_cronicas',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }

    public function treatments()
    {
        return $this->belongsToMany(Treatment::class);
    }

    public function specie()
    {
        return $this->belongsTo(Specie::class, 'specie_id');
    }

    public function appointments()
    {
        return $this->hasMany(\App\Models\Appointment::class);
    }

    public function weightHistory()
    {
        return $this->hasMany(\App\Models\PetWeightHistory::class)->orderBy('fecha_medicion', 'desc');
    }

    // Accesor para calcular la edad automáticamente
    public function getEdadAttribute()
    {
        if (!$this->nacimiento) return null;
        $date = Carbon::parse($this->nacimiento);
        $now = Carbon::now();
        $years = $date->diffInYears($now);
        $months = $date->diffInMonths($now) % 12;
        if ($years > 0 && $months > 0) {
            return "{$years} años, {$months} meses";
        } elseif ($years > 0) { 
            return "{$years} años";
        } elseif ($months > 0) {    
            return "{$months} meses";
        } else {    
            return "Menos de 1 mes";
        }
    }
    
    /**
     * Mutator: Convierte condiciones crónicas de textarea a JSON
     */
    public function setCondicionesCronicasAttribute($value)
    {
        if (is_string($value)) {
            // Convierte texto con saltos de línea a array JSON
            $lines = array_filter(array_map('trim', explode("\n", $value)));
            $this->attributes['condiciones_cronicas'] = !empty($lines) ? json_encode(array_values($lines)) : null;
        } elseif (is_array($value)) {
            $this->attributes['condiciones_cronicas'] = json_encode($value);
        } else {
            $this->attributes['condiciones_cronicas'] = $value;
        }
    }
    
    /**
     * Accessor: Devuelve condiciones crónicas como array
     */
    public function getCondicionesCronicasArrayAttribute()
    {
        if (!$this->condiciones_cronicas) {
            return [];
        }
        
        $decoded = json_decode($this->condiciones_cronicas, true);
        return is_array($decoded) ? $decoded : [];
    }
}
