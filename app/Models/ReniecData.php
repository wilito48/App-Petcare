<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReniecData extends Model
{
    protected $table = 'reniec_data';

    protected $fillable = [
        'dni',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'fecha_nacimiento',
        'direccion',
        'fecha_inscripcion',      // Nuevo
        'fecha_emision',          // Nuevo
        'fecha_caducidad',        // Nuevo
        'ubigeo_direccion',       // Cambiado de 'ubigeo'
        'ubigeo_nacimiento',      // Nuevo
        'sexo',                   // Nuevo
        'estado_civil',           // Nuevo
        'digito_ruc',             // Nuevo
        'nombre_madre',           // Nuevo
        'nombre_padre'            // Nuevo
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date:Y-m-d',
        'fecha_inscripcion' => 'date:Y-m-d',  // Nuevo
        'fecha_emision' => 'date:Y-m-d',      // Nuevo
        'fecha_caducidad' => 'date:Y-m-d'     // Nuevo
    ];

    public $timestamps = true;

    // Métodos existentes
    public function getNombreCompletoAttribute()
    {
        return trim("{$this->nombres} {$this->apellido_paterno} {$this->apellido_materno}");
    }

    public function scopePorDni($query, $dni)
    {
        return $query->where('dni', $dni);
    }

    public function scopeBuscarPorNombre($query, $apellidoPaterno, $apellidoMaterno = null)
    {
        $query->where('apellido_paterno', 'LIKE', "{$apellidoPaterno}%");
        
        if ($apellidoMaterno) {
            $query->where('apellido_materno', 'LIKE', "{$apellidoMaterno}%");
        }
        
        return $query;
    }

    // Nuevos métodos útiles
    public function getEdadAttribute()
    {
        return $this->fecha_nacimiento->age;
    }

    public function esMayorDeEdad()
    {
        return $this->fecha_nacimiento->age >= 18;
    }

    public function getUbigeoCompletoAttribute()
    {
        // Aquí podrías implementar la lógica para obtener el nombre completo del ubigeo
        return $this->ubigeo_direccion; // Ejemplo básico
    }
}