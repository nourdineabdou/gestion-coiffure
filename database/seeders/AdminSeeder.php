<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'admin']);
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'maison-kalia@salon.com',
            'password' => bcrypt('password'),
        ]);
        // crrer user caisse
        $cashierRole = Role::firstOrCreate(['name' => 'caisse']);
        $cashier = User::create([
            'name' => 'Caissier',
            'email' => 'caissier@salon.com',
            'password' => bcrypt('password'),
        ]);
        $cashier->assignRole($cashierRole);

        $admin->assignRole($role);
    }
}
