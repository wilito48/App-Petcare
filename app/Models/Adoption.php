<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adoption extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_id','owner_id','estado','fecha_solicitud','fecha_resolucion','notas','motivo_rechazo',
    ];

    public function pet()   { return $this->belongsTo(\App\Models\Pet::class); }
    public function owner() { return $this->belongsTo(\App\Models\Owner::class); }
}