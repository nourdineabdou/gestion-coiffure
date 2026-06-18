<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ConsumptionPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $perm = Permission::firstOrCreate(['name' => 'consommation.saisir']);

        foreach (['admin', 'caisse'] as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            if (!$role->hasPermissionTo($perm)) {
                $role->givePermissionTo($perm);
            }
        }
    }
}
