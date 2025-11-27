<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'estado',
        'metodo_pago',
        'comprobante_pago',
        'subtotal',
        'impuestos',
        'total',
        'notas',
        'motivo_rechazo',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'impuestos' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Relación con Owner
     */
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Relación con OrderItems
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Accessor para obtener el badge de estado
     */
    public function getEstadoBadgeAttribute()
    {
        $badges = [
            'pendiente' => '<span class="badge badge-warning">Pendiente</span>',
            'pago_enviado' => '<span class="badge badge-info">Pago Enviado</span>',
            'aprobado' => '<span class="badge badge-success">Aprobado</span>',
            'rechazado' => '<span class="badge badge-danger">Rechazado</span>',
            'completado' => '<span class="badge badge-primary">Completado</span>',
        ];

        return $badges[$this->estado] ?? '<span class="badge badge-secondary">Desconocido</span>';
    }

    /**
     * Accessor para método de pago formateado
     */
    public function getMetodoPagoFormattedAttribute()
    {
        $metodos = [
            'tienda' => 'Pago en Tienda',
            'yape' => 'Yape',
            'plin' => 'Plin',
        ];

        return $metodos[$this->metodo_pago] ?? 'Desconocido';
    }

    /**
     * Scope para pedidos pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    /**
     * Scope para pedidos con pago enviado
     */
    public function scopePagoEnviado($query)
    {
        return $query->where('estado', 'pago_enviado');
    }

    /**
     * Scope para pedidos aprobados
     */
    public function scopeAprobados($query)
    {
        return $query->where('estado', 'aprobado');
    }
}
