<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        $role = Role::create(['name' => $request->name]);
        // assign permissions if provided
        if ($request->has('permissions')) {
            $role->syncPermissions($request->input('permissions'));
        }

        return redirect()->route('comptes.index', ['tab' => 'roles'])->with('success', 'Rôle créé');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('name')->get();
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        return view('comptes.roles_edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array'
        ]);

        $role->name = $request->name;
        $role->save();

        $role->syncPermissions($request->input('permissions', []));

        return redirect()->route('comptes.index', ['tab' => 'roles'])->with('success', 'Rôle mis à jour');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return back()->with('success', 'Rôle supprimé');
    }
}
