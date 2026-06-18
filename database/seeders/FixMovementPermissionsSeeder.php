<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class FixMovementPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // S'assurer que les permissions existent
        Permission::firstOrCreate(['name' => 'mouvements.voir']);
        Permission::firstOrCreate(['name' => 'mouvements.creer']);
        Permission::firstOrCreate(['name' => 'mouvements.supprimer']);
        Permission::firstOrCreate(['name' => 'mouvements.manage']);

        // Admin : toutes les permissions mouvements (déjà inclus via RolesPermissionsSeeder, on s'assure)
        $admin = Role::findByName('admin');
        $admin->givePermissionTo(['mouvements.voir', 'mouvements.creer', 'mouvements.supprimer', 'mouvements.manage']);

        // Caisse : peut voir et créer des mouvements, mais PAS supprimer
        $caisse = Role::findByName('caisse');
        $caisse->givePermissionTo(['mouvements.voir', 'mouvements.creer']);

        $this->command->info('Permissions mouvements mises à jour :');
        $this->command->info('  admin  → mouvements.voir, mouvements.creer, mouvements.supprimer, mouvements.manage');
        $this->command->info('  caisse → mouvements.voir, mouvements.creer (supprimer: admin seulement)');
    }
}
