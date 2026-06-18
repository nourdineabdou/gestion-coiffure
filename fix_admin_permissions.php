<?php
/**
 * Script pour corriger les permissions manquantes de l'admin
 * À exécuter une seule fois : http://yourdomain.com/fix_admin_permissions.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

try {
    // Créer les permissions manquantes
    $permissions = [
        'rapport_ventes.voir',
        'annulations.voir',
        'annulations.demander',
        'annulations.valider',
        'consommation.saisir',
    ];

    foreach ($permissions as $perm) {
        Permission::firstOrCreate(['name' => $perm]);
        echo "✓ Permission '{$perm}' créée/vérifiée\n";
    }

    // Obtenir le rôle admin et lui donner toutes les permissions
    $admin = Role::where('name', 'admin')->first();
    if ($admin) {
        $allPerms = Permission::all();
        $admin->syncPermissions($allPerms);
        echo "\n✓ Toutes les permissions assignées au rôle admin\n";
    }

    // Assigner les permissions au rôle caisse aussi
    $caisse = Role::where('name', 'caisse')->first();
    if ($caisse) {
        $caissePerms = [
            'ventes.voir', 'ventes.creer', 'ventes.modifier',
            'rapport_ventes.voir',
            'annulations.voir', 'annulations.demander',
            'mouvements.voir', 'mouvements.creer',
            'tableau_de_bord.voir',
            'utilisateurs.voir.soi', 'utilisateurs.editer.soi', 'utilisateurs.reinitialiser.soi',
            'consommation.saisir',
        ];
        $permsToAssign = Permission::whereIn('name', $caissePerms)->get();
        $caisse->syncPermissions($permsToAssign);
        echo "✓ Permissions assignées au rôle caisse\n";
    }

    echo "\n✅ Permissions corrigées avec succès!\n";
    echo "Vous pouvez maintenant supprimer ce fichier: fix_admin_permissions.php\n";

} catch (\Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
