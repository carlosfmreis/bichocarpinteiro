<?php

namespace App\Policies;

use App\Models\EyeColor;
use App\Models\User;

class EyeColorPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('definir.cores.olhos');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, EyeColor $coatType): bool
    {
        return $user->can('definir.cores.olhos');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('definir.cores.olhos');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, EyeColor $coatType): bool
    {
        return $user->can('definir.cores.olhos');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, EyeColor $coatType): bool
    {
        return $user->can('definir.cores.olhos');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, EyeColor $coatType): bool
    {
        return $user->can('definir.cores.olhos');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, EyeColor $coatType): bool
    {
        return $user->can('definir.cores.olhos');
    }
}
