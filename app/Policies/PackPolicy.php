<?php

namespace App\Policies;

use App\Models\Pack;
use App\Models\User;

class PackPolicy
{
    /**
     * Determine whether the user can view the pack management page
     */
    public function index(User $user): bool
    {
        return $user->hasPermissionTo('packs.manage');
    }

    /**
     * Determine whether the user can create packs
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('packs.create');
    }

    /**
     * Determine whether the user can update packs
     */
    public function update(User $user, Pack $pack): bool
    {
        return $user->hasPermissionTo('packs.edit');
    }

    /**
     * Determine whether the user can toggle pack status
     */
    public function toggle(User $user, Pack $pack): bool
    {
        return $user->hasPermissionTo('packs.toggle');
    }

    /**
     * Determine whether the user can delete packs
     */
    public function delete(User $user, Pack $pack): bool
    {
        return $user->hasPermissionTo('packs.delete');
    }
}
