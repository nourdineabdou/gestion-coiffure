<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'utilisateurs');
        $me = $request->user();

        // si l'utilisateur courant peut voir tous les utilisateurs, afficher tous ; sinon seulement son propre compte
        if ($me && $me->can('utilisateurs.voir.tous')) {
            $users = User::with('roles','permissions')->orderBy('name')->get();
        } else if ($me) {
            $users = User::with('roles','permissions')->where('id', $me->id)->orderBy('name')->get();
        } else {
            $users = collect();
        }

        $roles = Role::orderBy('name')->get();
        $permissions = Permission::orderBy('name')->get();

        $canManageUsers = $me ? $me->can('utilisateurs.gerer') : false;
        $canViewAnyUsers = $me ? $me->can('utilisateurs.voir.tous') : false;

        return view('comptes.index', compact('users', 'roles', 'permissions', 'tab', 'canManageUsers', 'canViewAnyUsers'));
    }
}
