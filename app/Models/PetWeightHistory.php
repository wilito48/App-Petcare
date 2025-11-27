<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetWeightHistory extends Model
{
    use HasFactory;

    protected $table = 'pet_weight_history';

    protected $fillable = [
        'pet_id',
        'peso',
        'fecha_medicion',
        'appointment_id',
        'notas',
    ];

    protected $casts = [
        'peso' => 'float',
        'fecha_medicion' => 'date',
    ];

    // Relaciones
    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // Scopes
    public function scopeForPet($query, $petId)
    {
        return $query->where('pet_id', $petId)->orderBy('fecha_medicion', 'desc');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('fecha_medicion', '>=', now()->subDays($days));
    }

    // Helpers
    public function getDiferenciaAttribute()
    {
        $anterior = static::where('pet_id', $this->pet_id)
            ->where('fecha_medicion', '<', $this->fecha_medicion)
            ->orderBy('fecha_medicion', 'desc')
            ->first();

        return $anterior ? round($this->peso - $anterior->peso, 2) : null;
    }
}

