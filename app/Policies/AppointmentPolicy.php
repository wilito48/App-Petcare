<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $a): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet') && $a->vet_id == $user->id) return true;
        if ($user->hasRole('client') && ($user->owner && $a->owner_id == $user->owner->id)) return true;
        return false;
    }

    public function viewAny(User $user)
    {
        return $user->hasAnyRole('admin', 'vet', 'client');
    }

    public function create(User $user, ?int $ownerId = null): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet')) return true; // Vets pueden crear citas
        if ($user->hasRole('client') && $user->owner && $ownerId == $user->owner->id) return true;
        return false;
    }

    public function update(User $user, Appointment $a): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('client')
            && $user->owner && $a->owner_id == $user->owner->id
            && now()->lt((clone $a->inicio)->subHours(12))
        ) return true;
        return false;
    }

    public function confirmar(User $user, Appointment $a): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet') && $a->vet_id == $user->id) return true;
        return false;
    }

    public function cancel(User $user, Appointment $a): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet') && $a->vet_id == $user->id) return true;
        if ($user->hasRole('client')
            && $user->owner && $a->owner_id == $user->owner->id
            && now()->lt((clone $a->inicio)->subHours(12))
        ) return true;
        return false;
    }

    public function checkin(User $user, Appointment $a): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet') && $a->vet_id == $user->id && $a->estado === 'CONFIRMADA') return true;
        return false;
    }

    public function finalizar(User $user, Appointment $a): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($user->hasRole('vet') && $a->vet_id == $user->id && $a->estado === 'EN_CONSULTA') return true;
        return false;
    }
}
