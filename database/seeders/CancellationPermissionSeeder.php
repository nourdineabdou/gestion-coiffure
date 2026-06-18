<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CancellationPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $demander = Permission::firstOrCreate(['name' => 'annulations.demander']);
        $valider  = Permission::firstOrCreate(['name' => 'annulations.valider']);
        $voir     = Permission::firstOrCreate(['name' => 'annulations.voir']);

        $admin  = Role::firstOrCreate(['name' => 'admin']);
        $caisse = Role::firstOrCreate(['name' => 'caisse']);

        // Admin : tout
        foreach ([$demander, $valider, $voir] as $perm) {
            if (!$admin->hasPermissionTo($perm)) {
                $admin->givePermissionTo($perm);
            }
        }

        // Caisse : peut demander et voir (pas valider)
        foreach ([$demander, $voir] as $perm) {
            if (!$caisse->hasPermissionTo($perm)) {
                $caisse->givePermissionTo($perm);
            }
        }
    }
}
