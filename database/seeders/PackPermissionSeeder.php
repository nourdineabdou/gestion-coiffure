<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Cache;

class PackPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear permission cache
        Cache::forget('spatie.permission.cache');

        // Pack Permissions
        $packPerms = [
            'packs.manage',
            'packs.view',
            'packs.create',
            'packs.edit',
            'packs.delete',
            'packs.toggle',
            'packs.view-subscriptions',
        ];

        // Create permissions
        $permissions = [];
        foreach ($packPerms as $perm) {
            $permissions[] = Permission::firstOrCreate(['name' => $perm]);
        }

        // Clear cache again after creating permissions
        Cache::forget('spatie.permission.cache');

        // Get roles
        $admin = Role::where('name', 'admin')->first();


        // Assign permissions to admin
        if ($admin) {
            // donner toutes les permissions liées aux packs à l'admin
            $allpermitions = Permission::all();
            $admin->givePermissionTo($allpermitions);
        }




    }
}

