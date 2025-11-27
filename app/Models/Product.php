<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Campos asignables.
     */
    protected $fillable = [
        'sku','nombre','descripcion',
        'precio_compra','precio_venta',
        'existencias','stock_minimo','unidad',
        'impuesto','activo','foto',
        'proveedor_id','lead_time_dias',
        // ML Fields
        'categoria','subcategoria','especies_aplicables',
        'estacional','temporada',
        // Discount Fields
        'descuento_porcentaje','fecha_fin_descuento',
    ];

    /**
     * Casts.
     */
    protected $casts = [
        'precio_compra'  => 'decimal:2',
        'precio_venta'   => 'decimal:2',
        'existencias'    => 'integer',
        'stock_minimo'   => 'integer',
        'impuesto'       => 'decimal:2',
        'activo'         => 'boolean',
        'proveedor_id'   => 'integer',
        'lead_time_dias' => 'integer',
        'estacional'     => 'boolean',
        'descuento_porcentaje' => 'decimal:2',
        'fecha_fin_descuento'  => 'date',
    ];

    /**
     * Atributos agregados al array/json.
     * (Opcional: agrego los de descuento para APIs/JSON)
     */
    protected $appends = ['foto_url', 'tiene_descuento', 'precio_final', 'monto_descuento'];

    /**
     * Accessor para URL de la foto.
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto && file_exists(storage_path('app/public/'.$this->foto))) {
            return asset('storage/'.$this->foto);
        }
        return asset('img/product/ProductDefault.png');
    }

    /**
     * Relación con proveedor.
     */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function priceHistory()
    {
        return $this->hasMany(\App\Models\ProductPriceHistory::class)->orderBy('fecha_cambio', 'desc');
    }

    /**
     * Scope: productos con stock en o por debajo del mínimo.
     */
    public function scopeStockCritico($query)
    {
        return $query->whereColumn('existencias', '<=', 'stock_minimo');
    }

    /**
     * Scope: por proveedor.
     */
    public function scopeDeProveedor($query, $proveedorId)
    {
        return $query->where('proveedor_id', $proveedorId);
    }
    
    /**
     * Accessor: Devuelve especies aplicables como array
     */
    public function getEspeciesAplicablesArrayAttribute()
    {
        if (!$this->especies_aplicables) {
            return [];
        }
        
        $decoded = json_decode($this->especies_aplicables, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Verifica si el producto tiene un descuento activo.
     */
    public function getTieneDescuentoAttribute(): bool
    {
        if (!$this->descuento_porcentaje || $this->descuento_porcentaje <= 0) {
            return false;
        }

        // fecha_fin_descuento ya es un Carbon (cast)
        if ($this->fecha_fin_descuento && $this->fecha_fin_descuento->endOfDay()->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Calcula el precio final aplicando el descuento si existe.
     */
    public function getPrecioFinalAttribute(): float
    {
        if (!$this->tiene_descuento) {
            return (float) $this->precio_venta;
        }

        $descuento = ($this->precio_venta * $this->descuento_porcentaje) / 100;
        return round($this->precio_venta - $descuento, 2);
    }

    /**
     * Devuelve el monto descontado.
     */
    public function getMontoDescuentoAttribute(): float
    {
        if (!$this->tiene_descuento) {
            return 0.00;
        }

        return round(($this->precio_venta * $this->descuento_porcentaje) / 100, 2);
    }
}
