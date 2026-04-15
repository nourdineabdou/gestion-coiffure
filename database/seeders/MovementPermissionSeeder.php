<?php
// database/seeders/MovementPermissionSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class MovementPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Permissions en anglais pour la policy
        Permission::firstOrCreate(['name' => 'movements.create']);
        Permission::firstOrCreate(['name' => 'movements.delete']);
    }
}
