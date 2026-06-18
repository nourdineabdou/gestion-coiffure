<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ReportPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Créer la permission si elle n'existe pas encore
        $permission = Permission::firstOrCreate(['name' => 'rapport_ventes.voir']);

        // Assigner aux rôles admin et caisse
        foreach (['admin', 'caisse'] as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            if (!$role->hasPermissionTo($permission)) {
                $role->givePermissionTo($permission);
            }
        }
    }
}
