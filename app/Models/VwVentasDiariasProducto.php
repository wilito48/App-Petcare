<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VwVentasDiariasProducto extends Model
{
    protected $table = 'vw_ventas_diarias_producto';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = null; // sin PK real

    protected $casts = [
        'fecha'            => 'date',
        'unidades_vendidas'=> 'int',
        'ventas_soles'     => 'float',
    ];
}
