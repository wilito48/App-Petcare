<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerInteraction extends Model
{
    use HasFactory;

    protected $table = 'customer_interactions';

    protected $fillable = [
        'owner_id',
        'tipo',
        'direccion',
        'motivo',
        'notas',
        'duracion_segundos',
        'user_id',
    ];

    protected $casts = [
        'duracion_segundos' => 'integer',
    ];

    // Constantes
    public const TIPOS = ['email', 'llamada', 'sms', 'whatsapp', 'presencial', 'web'];
    public const DIRECCIONES = ['entrante', 'saliente'];

    // Relaciones
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeForOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId)->orderBy('created_at', 'desc');
    }

    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeDireccion($query, $direccion)
    {
        return $query->where('direccion', $direccion);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Helpers
    public function getDuracionFormateadaAttribute()
    {
        if (!$this->duracion_segundos) return null;
        
        $minutos = floor($this->duracion_segundos / 60);
        $segundos = $this->duracion_segundos % 60;
        
        return sprintf('%d:%02d', $minutos, $segundos);
    }
}

