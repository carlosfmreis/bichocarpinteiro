<?php

namespace App\Policies;

use App\Models\CoatType;
use App\Models\User;

class CoatTypePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('definir.tipos.pelo');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CoatType $coatType): bool
    {
        return $user->can('definir.tipos.pelo');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('definir.tipos.pelo');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CoatType $coatType): bool
    {
        return $user->can('definir.tipos.pelo');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CoatType $coatType): bool
    {
        return $user->can('definir.tipos.pelo');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CoatType $coatType): bool
    {
        return $user->can('definir.tipos.pelo');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CoatType $coatType): bool
    {
        return $user->can('definir.tipos.pelo');
    }
}
