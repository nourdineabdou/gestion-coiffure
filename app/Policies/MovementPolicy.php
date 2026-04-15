<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Movement;

class MovementPolicy
{
    /**
     * Determine whether the user can create a movement.
     */
    public function create(User $user)
    {
        // Permission française : mouvements.creer
        return $user->can('mouvements.creer') || $user->can('mouvements.manage');
    }

    /**
     * Determine whether the user can delete a movement.
     */
    public function delete(User $user, Movement $movement)
    {
        // Permission française : mouvements.supprimer
        return $user->can('mouvements.supprimer') || $user->can('mouvements.manage');
    }
}
