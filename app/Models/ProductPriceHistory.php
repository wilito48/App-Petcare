<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPriceHistory extends Model
{
    use HasFactory;

    protected $table = 'product_price_history';
    
    public $timestamps = false; // Solo tiene created_at

    protected $fillable = [
        'product_id',
        'precio_venta_anterior',
        'precio_venta_nuevo',
        'fecha_cambio',
        'motivo',
    ];

    protected $casts = [
        'precio_venta_anterior' => 'float',
        'precio_venta_nuevo' => 'float',
        'fecha_cambio' => 'date',
        'created_at' => 'datetime',
    ];

    // Relaciones
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scopes
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId)->orderBy('fecha_cambio', 'desc');
    }

    public function scopeRecent($query, $months = 6)
    {
        return $query->where('fecha_cambio', '>=', now()->subMonths($months));
    }

    // Helpers
    public function getCambioPorcentajeAttribute()
    {
        if ($this->precio_venta_anterior == 0) return null;
        
        return round((($this->precio_venta_nuevo - $this->precio_venta_anterior) / $this->precio_venta_anterior) * 100, 2);
    }

    public function getCambioAbsolutoAttribute()
    {
        return round($this->precio_venta_nuevo - $this->precio_venta_anterior, 2);
    }

    public function getEsAumentoAttribute()
    {
        return $this->precio_venta_nuevo > $this->precio_venta_anterior;
    }
}

