<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'appointment_id',
        'action',
        'description',
    ];

    public function user()    { return $this->belongsTo(User::class); }
    public function cita()    { return $this->belongsTo(Appointment::class, 'appointment_id'); }

}
