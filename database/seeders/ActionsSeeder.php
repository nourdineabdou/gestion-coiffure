<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ActionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Définir les permissions CRUD pour les ressources principales (noms en français)
        $core = ['produits', 'services', 'ventes', 'mouvements'];
        $actions = ['voir', 'creer', 'modifier', 'supprimer'];

        $allPermissions = [];
        foreach ($core as $res) {
            foreach ($actions as $act) {
                $name = "{$res}.{$act}";
                Permission::firstOrCreate(['name' => $name]);
                $allPermissions[] = $name;
            }
            Permission::firstOrCreate(['name' => "{$res}.manage"]);
            $allPermissions[] = "{$res}.manage";
        }

        // Permission pour le tableau de bord
        Permission::firstOrCreate(['name' => 'tableau_de_bord.voir']);
        $allPermissions[] = 'tableau_de_bord.voir';

        // Permission rapport des ventes
        Permission::firstOrCreate(['name' => 'rapport_ventes.voir']);
        $allPermissions[] = 'rapport_ventes.voir';

        // Utilisateurs : admin gère tous les utilisateurs ; le rôle 'caisse' a des permissions limitées sur son propre compte
        Permission::firstOrCreate(['name' => 'utilisateurs.gerer']);
        Permission::firstOrCreate(['name' => 'utilisateurs.voir.tous']);
        Permission::firstOrCreate(['name' => 'utilisateurs.voir.soi']);
        Permission::firstOrCreate(['name' => 'utilisateurs.editer.soi']);
        Permission::firstOrCreate(['name' => 'utilisateurs.reinitialiser.soi']);
        $allPermissions = array_merge($allPermissions, [
            'utilisateurs.gerer','utilisateurs.voir.tous','utilisateurs.voir.soi','utilisateurs.editer.soi','utilisateurs.reinitialiser.soi'
        ]);

        // Gestion des rôles et permissions (admin seulement)
        Permission::firstOrCreate(['name' => 'roles.gerer']);
        Permission::firstOrCreate(['name' => 'permissions.gerer']);
        $allPermissions[] = 'roles.gerer';
        $allPermissions[] = 'permissions.gerer';

        // Create roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $caisse = Role::firstOrCreate(['name' => 'caisse']);

        // Admin: everything
        $admin->givePermissionTo($allPermissions);

        // Caisse : permissions limitées - ventes, mouvements (créer uniquement), tableau et actions sur son propre compte
        $caissePerms = [
            'ventes.voir','ventes.creer','ventes.modifier', 'tableau_de_bord.voir',
            'rapport_ventes.voir',
            'mouvements.voir','mouvements.creer',
            'utilisateurs.voir.soi','utilisateurs.editer.soi','utilisateurs.reinitialiser.soi'
        ];
        $caisse->givePermissionTo($caissePerms);
    }
}
