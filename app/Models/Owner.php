<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'user_id',
        'dni',
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'fecha_nacimiento',
        'sexo',
        'estado_civil',
        'direccion',
        'ubigeo_direccion',
        'telefono',
        'correo',
        // ML Fields
        'preferencia_contacto',
        'acepta_marketing',
        'ultima_interaccion',
        'tipo_interaccion',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pets()
    {
        return $this->hasMany(\App\Models\Pet::class);
    }

    public function adoptions()
    {
        return $this->hasMany(\App\Models\Adoption::class);
    }

    public function appointments()
    {
        return $this->hasMany(\App\Models\Appointment::class);
    }

    public function interactions()
    {
        return $this->hasMany(\App\Models\CustomerInteraction::class)->orderBy('created_at', 'desc');
    }

    // Scopes
    public function scopeSelectNameConcatenated($query)
    {
        return $query->selectRaw("id, CONCAT(nombre, ' ', COALESCE(apellido_paterno, '')) as nombre_completo");
    }

    // Accesor para la edad (puedes usar $owner->edad)
    public function getEdadAttribute()
    {
        if ($this->fecha_nacimiento) {
            return \Carbon\Carbon::parse($this->fecha_nacimiento)->age;
        }
        return null;
    }
}
