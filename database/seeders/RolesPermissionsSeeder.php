<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\Pack;

class RolesPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Permissions
        $perms = [
            'manage accounts',
            'manage products',
            'manage movements',
            'manage sales'
        ];

        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        // Roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $staff = Role::firstOrCreate(['name' => 'staff']);

        // Assign permissions
        $admin->givePermissionTo(Permission::all());
        $manager->givePermissionTo(['manage products', 'manage movements', 'manage sales']);
        $staff->givePermissionTo(['manage sales']);

        // Packs
        $packs = [
            [
                'name' => 'Pack Basique',
                'amount' => 5000,
                'duration_days' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Pack Premium',
                'amount' => 10000,
                'duration_days' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Pack VIP',
                'amount' => 20000,
                'duration_days' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Pack Annuel',
                'amount' => 100000,
                'duration_days' => 365,
                'is_active' => true,
            ]
        ];

        foreach ($packs as $pack) {
            Pack::firstOrCreate(
                ['name' => $pack['name']],
                $pack
            );
        }
    }
}
