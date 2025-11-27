<?php

namespace App\Repositories;

use App\Models\{Appointment, Owner, Pet, User};
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * Repository para gestionar queries de Appointments
 */
class AppointmentRepository
{
    /**
     * Obtiene citas paginadas según el usuario y filtros aplicados
     */
    public function getForUser($user, array $filters = []): LengthAwarePaginator
    {
        $query = $this->baseQuery();
        
        // Aplicar scoping por rol
        $this->applyScopeByRole($query, $user);
        
        // Aplicar filtros
        $this->applyFilters($query, $filters);
        
        return $query->paginate(20)->withQueryString();
    }

    /**
     * Obtiene todas las citas para calendario según usuario
     */
    public function getForCalendar($user): Collection
    {
        $query = $this->baseQuery();
        $this->applyScopeByRole($query, $user);
        
        return $query->get();
    }

    /**
     * Obtiene citas por rango de fechas (para FullCalendar AJAX)
     */
    public function getByDateRange($user, $start, $end): Collection
    {
        $query = Appointment::query()->with(['pet:id,nombre', 'vet:id,name']);
        
        $this->applyScopeByRole($query, $user);
        
        if ($start) {
            $query->where('inicio', '>=', $start);
        }
        if ($end) {
            $query->where('inicio', '<', $end);
        }
        
        return $query->get();
    }

    /**
     * Obtiene datos necesarios para el formulario de citas
     */
    public function getFormData(bool $isAdmin, $user): array
    {
        $isVet = $user->hasRole('vet');
        
        return [
            'owners' => $this->getOwners($isAdmin || $isVet),
            'pets' => $this->getPets($isAdmin, $user),
            'vets' => $this->getVets(),
            'tipos' => $this->getTipos(),
        ];
    }

    /**
     * Query base con eager loading
     */
    private function baseQuery(): Builder
    {
        return Appointment::query()
            ->with([
                'owner:id,nombre,apellido_paterno,apellido_materno',
                'pet:id,nombre,owner_id',
                'vet:id,name',
            ])
            ->orderBy('inicio', 'desc');
    }

    /**
     * Aplica scoping según el rol del usuario
     */
    private function applyScopeByRole(Builder $query, $user): void
    {
        if ($user->hasRole('admin')) {
            // Admin ve todo
            return;
        }
        
        if ($user->hasRole('vet')) {
            $query->where('vet_id', $user->id);
            return;
        }
        
        // Cliente
        $ownerId = optional($user->owner)->id ?? null;
        $query->where('owner_id', $ownerId);
    }

    /**
     * Aplica filtros a la query
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        if ($estado = $filters['estado'] ?? null) {
            $query->where('estado', $estado);
        }
        
        if ($vetId = $filters['vet_id'] ?? null) {
            $query->where('vet_id', $vetId);
        }
        
        if ($desde = $filters['desde'] ?? null) {
            $query->where('inicio', '>=', $desde);
        }
        
        if ($hasta = $filters['hasta'] ?? null) {
            $hastaFin = \Carbon\Carbon::parse($hasta)->endOfDay();
            $query->where('inicio', '<=', $hastaFin);
        }
    }

    /**
     * Obtiene lista de owners para el formulario
     */
    private function getOwners(bool $isAdmin): Collection
    {
        if (!$isAdmin) {
            return collect([]);
        }
        
        return Owner::selectNameConcatenated()->get();
    }

    /**
     * Obtiene lista de mascotas según el rol
     */
    private function getPets(bool $isAdmin, $user): Collection
    {
        if ($isAdmin || $user->hasRole('vet')) {
            return Pet::select('id', 'nombre', 'owner_id')->get();
        }
        
        if ($user->hasRole('client') && $user->owner) {
            return $user->owner->pets()->select('id', 'nombre')->get();
        }
        
        return collect([]);
    }

    /**
     * Obtiene lista de veterinarios
     */
    private function getVets(): Collection
    {
        return User::whereHas('roles', fn($q) => $q->where('name', 'vet'))
            ->select('id', 'name')
            ->get();
    }

    /**
     * Crear una nueva cita
     */
    public function create(array $data): Appointment
    {
        return Appointment::create($data);
    }

    /**
     * Actualizar una cita existente
     */
    public function update(Appointment $appointment, array $data): Appointment
    {
        $appointment->update($data);
        return $appointment;
    }

    /**
     * Obtiene tipos de citas disponibles
     */
    private function getTipos(): array
    {
        return ['consulta', 'vacuna', 'baño', 'cirugia', 'emergencia'];
    }
}
