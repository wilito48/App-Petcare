<?php

namespace App\Policies;

use App\Models\Adoption;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AdoptionPolicy
{
    use HandlesAuthorization;

    /**
     * Determina si el usuario puede ver el listado de adopciones.
     * - Admin y Vet ven todas.
     * - Client puede ver solo las suyas (filtrado en el controller).
     */
    public function viewAny(User $user)
    {
        return $user->hasAnyRole(['admin','vet','client']);
    }

    /**
     * Determina si el usuario puede ver una solicitud específica.
     */
    public function view(User $user, Adoption $adoption)
    {
        if ($user->hasAnyRole(['admin','vet'])) {
            return true;
        }

        // Cliente solo puede ver su propia solicitud
        return $user->hasRole('client') &&
               optional($adoption->owner?->user)->id === $user->id;
    }

    /**
     * Determina si el usuario puede crear una solicitud de adopción.
     * - Admin, Vet o Client (este último para hacer su solicitud desde el catálogo).
     */
    public function create(User $user)
    {
        return $user->hasAnyRole(['admin','vet','client']);
    }

    /**
     * Determina si el usuario puede actualizar una solicitud.
     * - Solo Admin o Vet.
     */
    public function update(User $user, Adoption $adoption)
    {
        return $user->hasAnyRole(['admin','vet']);
    }

    /**
     * Determina si el usuario puede eliminar una solicitud.
     * - Solo Admin.
     */
    public function delete(User $user, Adoption $adoption)
    {
        return $user->hasRole('admin');
    }
}
