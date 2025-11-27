<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'ruc',
        'telefono',
        'correo',
        'direccion',
    ];

    // Relación inversa
    public function productos()
    {
        return $this->hasMany(Product::class, 'proveedor_id');
    }
}
