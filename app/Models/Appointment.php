<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Appointment extends Model
{
    use HasFactory;

    // Estados
    public const EST_PENDIENTE   = 'PENDIENTE';
    public const EST_CONFIRMADA  = 'CONFIRMADA';
    public const EST_EN_CONSULTA = 'EN_CONSULTA';
    public const EST_COMPLETADA  = 'COMPLETADA';
    public const EST_NO_SHOW     = 'NO_SHOW';
    public const EST_CANC_ADMIN  = 'CANCELADA_ADMIN';
    public const EST_CANC_VET    = 'CANCELADA_VET';
    public const EST_CANC_CLIENTE = 'CANCELADA_CLIENTE';


    public const ESTADOS = [
        self::EST_PENDIENTE, self::EST_CONFIRMADA, self::EST_EN_CONSULTA,
        self::EST_COMPLETADA, self::EST_CANC_ADMIN, self::EST_CANC_VET,
        self::EST_CANC_CLIENTE, self::EST_NO_SHOW,
    ];

    public const TIPOS = ['consulta','vacuna','baño','cirugia','emergencia'];
    public const CANALES = ['web','recep','tel'];

    protected $fillable = [
        'owner_id','pet_id','vet_id',
        'inicio','fin','tipo','estado','motivo','notas','precio','canal',
        'confirmado_at','cancelado_at','cancelado_motivo','recordatorio_enviado_at',
        // ML Fields
        'confirmacion_metodo','satisfaccion','duracion_real','diagnostico_principal','peso_registrado',
    ];

    protected $casts = [
        'inicio'                  => 'datetime',
        'fin'                     => 'datetime',
        'precio'                  => 'float',
        'confirmado_at'           => 'datetime',
        'cancelado_at'            => 'datetime',
        'recordatorio_enviado_at' => 'datetime',
    ];

    // Relaciones
    public function owner(){ return $this->belongsTo(Owner::class); }
    public function pet(){ return $this->belongsTo(Pet::class); }
    public function vet(){ return $this->belongsTo(User::class, 'vet_id'); }
    public function auditLogs(){ return $this->hasMany(\App\Models\AuditLog::class, 'appointment_id'); }

    // Helpers de autorización (opcional)
    public function puedeEditar(User $user){ return app(\App\Policies\AppointmentPolicy::class)->update($user, $this); }
    public function puedeCancelar(User $user){ return app(\App\Policies\AppointmentPolicy::class)->cancel($user, $this); }
    public function puedeModificarPrecio(User $user)
    {
        return ($user->hasRole('admin'))
            || ($user->hasRole('vet') && $this->vet_id == $user->id && in_array($this->estado, [self::EST_EN_CONSULTA, self::EST_COMPLETADA]));
    }

    // Scopes
    public function scopePendientes($q){ return $q->whereIn('estado', [self::EST_CONFIRMADA, self::EST_PENDIENTE]); }
    public function scopeNoShow($q){ return $q->where('estado', self::EST_NO_SHOW); }
    public function scopeEntre($q, $desde, $hasta){ return $q->whereBetween('inicio', [$desde, $hasta]); }
    public function scopeDelVet($q, $vetId){ return $q->where('vet_id', $vetId); }
    
    // Nuevos scopes para queries comunes
    public function scopePending($q){ return $q->where('estado', self::EST_PENDIENTE); }
    public function scopeConfirmed($q){ return $q->where('estado', self::EST_CONFIRMADA); }
    public function scopeInConsultation($q){ return $q->where('estado', self::EST_EN_CONSULTA); }
    public function scopeCompleted($q){ return $q->where('estado', self::EST_COMPLETADA); }
    public function scopeCancelled($q){ return $q->whereIn('estado', [self::EST_CANC_ADMIN, self::EST_CANC_VET, self::EST_CANC_CLIENTE]); }
    public function scopeToday($q){ return $q->whereDate('inicio', today()); }
    public function scopeUpcoming($q){ return $q->where('inicio', '>=', now()); }
}
