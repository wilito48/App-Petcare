<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        // admin y vet pueden listar/ver
        return $user->hasAnyRole(['admin','vet']);
    }

    public function view(User $user, Product $product)
    {
        return $user->hasAnyRole(['admin','vet']);
    }

    public function create(User $user)
    {
        // Solo admin crea
        return $user->hasRole('admin');
    }

    public function update(User $user, Product $product)
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Product $product)
    {
        return $user->hasRole('admin');
    }
}
