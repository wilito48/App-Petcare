<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    /**
     * Campos asignables masivamente.
     */
    protected $fillable = [
        'user_id','owner_id',
        'cliente_nombre','cliente_doc',
        'subtotal','impuestos','total',
        'metodo_pago','canal',
        'estado',
        // ML Fields
        'descuento_aplicado','codigo_promocion','satisfaccion',
    ];

    /**
     * Casts de atributos.
     */
    protected $casts = [
        'subtotal'    => 'float',
        'impuestos'   => 'float',
        'total'       => 'float',
        'metodo_pago' => 'string',
        'canal'       => 'string',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /**
     * Constantes de ayuda (para selects, validaciones, etc.).
     */
    public const MPAGO = ['efectivo','tarjeta','yape','plin','transferencia'];
    public const CANAL = ['mostrador','online','telefono'];

    // Relaciones
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Accessor para mostrar badge de estado con colores
     */
    public function getEstadoBadgeAttribute()
    {
        $badges = [
            'PENDIENTE_ENTREGA' => '<span class="badge badge-warning px-3 py-2">Pendiente Entrega</span>',
            'COMPLETADA' => '<span class="badge badge-success px-3 py-2">Completada</span>',
            'CANCELADA' => '<span class="badge badge-danger px-3 py-2">Cancelada</span>',
        ];

        return $badges[$this->estado] ?? '<span class="badge badge-secondary px-3 py-2">' . $this->estado . '</span>';
    }

    /**
     * Scopes útiles para reportes/analítica.
     */

    // Scope: Ventas pendientes de entrega
    public function scopePendientesEntrega($query)
    {
        return $query->where('estado', 'PENDIENTE_ENTREGA');
    }

    // Scope: Ventas completadas
    public function scopeCompletadas($query)
    {
        return $query->where('estado', 'COMPLETADA');
    }

    // Scope: Ventas online
    public function scopeOnline($query)
    {
        return $query->where('canal', 'online');
    }

    // Uso: Sale::metodo('yape')->get();
    public function scopeMetodo($query, string $metodo)
    {
        return $query->where('metodo_pago', $metodo);
    }

    // Uso: Sale::canal('online')->get();
    public function scopeCanal($query, string $canal)
    {
        return $query->where('canal', $canal);
    }

    // Uso: Sale::entre('2025-11-01','2025-11-30')->get();
    public function scopeEntre($query, string $desde, string $hasta)
    {
        return $query->whereBetween('created_at', [$desde, $hasta]);
    }
}
