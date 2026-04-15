<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AccountUserController extends Controller
{
    public function store(Request $request)
    {
        // seuls les utilisateurs avec la permission de gestion peuvent créer d'autres utilisateurs
        if (! $request->user()->can('utilisateurs.gerer')) {
            abort(403, 'Unauthorized');
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:6',
            'role' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username ?: null,
            'email' => $request->email,
            'password' => $request->filled('password') ? Hash::make($request->password) : Hash::make('password'),
        ]);

        if ($request->filled('role')) {
            $user->assignRole($request->role);
        }

        return redirect()->route('comptes.index', ['tab' => 'utilisateurs'])->with('success', 'Utilisateur créé');
    }

    public function destroy(User $user)
    {
        // seuls les admins / managers avec la permission de gestion peuvent supprimer
        if (! auth()->user()->can('utilisateurs.gerer')) {
            abort(403, 'Unauthorized');
        }

        $user->delete();
        return back()->with('success', 'Utilisateur supprimé');
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed'
        ]);

        // autoriser si gestion des utilisateurs ou réinitialisation de son propre mot de passe
        $me = $request->user();
        if (! $me->can('utilisateurs.gerer')) {
            if ($me->id !== $user->id || ! $me->can('utilisateurs.reinitialiser.soi')) {
                abort(403, 'Unauthorized');
            }
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', "Mot de passe réinitialisé pour {$user->email}");
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => "nullable|string|unique:users,username,{$user->id}",
            'email' => "required|email|unique:users,email,{$user->id}",
            'role' => 'nullable|string',
        ]);

        // autoriser si gestion des utilisateurs ou modification de son propre profil
        $me = $request->user();
        if (! $me->can('utilisateurs.gerer')) {
            if ($me->id !== $user->id || ! $me->can('utilisateurs.editer.soi')) {
                abort(403, 'Unauthorized');
            }
        }

        $user->name = $request->name;
        $user->username = $request->username ?: null;
        $user->email = $request->email;
        $user->save();

        // ne permettre le changement de rôle que si gestion des utilisateurs
        if ($me->can('utilisateurs.gerer')) {
            if ($request->filled('role')) {
                $user->syncRoles([$request->role]);
            } else {
                $user->syncRoles([]);
            }
        }

        return back()->with('success', 'Utilisateur mis à jour');
    }

    public function suspend(Request $request, User $user)
    {
        if (! $request->user()->can('utilisateurs.gerer')) {
            abort(403, 'Unauthorized');
        }

        $user->suspended = true;
        $user->save();

        return back()->with('success', "Utilisateur {$user->email} suspendu");
    }

    public function restore(Request $request, User $user)
    {
        if (! $request->user()->can('utilisateurs.gerer')) {
            abort(403, 'Unauthorized');
        }

        $user->suspended = false;
        $user->save();

        return back()->with('success', "Utilisateur {$user->email} réactivé");
    }

    public function profile()
    {
        $user = auth()->user();
        $roles = $user->getRoleNames();
        return view('profile', compact('user', 'roles'));
    }

    public function activeSessions()
    {
        // sessions table has columns: id, user_id, ip_address, user_agent, payload, last_activity
        $me = auth()->user();

        $query = DB::table('sessions')
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->select('sessions.id as session_id', 'sessions.ip_address', 'sessions.user_agent', 'sessions.last_activity', 'users.id as user_id', 'users.name', 'users.email')
            ->orderBy('sessions.last_activity','desc');

        if (! $me->can('utilisateurs.voir.tous')) {
            // only show own session
            $query->where('sessions.user_id', $me->id);
        } else {
            $query->whereNotNull('sessions.user_id');
        }

        $rows = $query->get()->map(function($r){
            $r->last_seen = Carbon::createFromTimestamp($r->last_activity)->diffForHumans();
            return $r;
        });

        return view('comptes.actifs', ['sessions' => $rows]);
    }

    public function checkSession(Request $request)
    {
        $sessionId = session()->getId();
        $exists = DB::table('sessions')->where('id', $sessionId)->exists();
        if ($exists) {
            return response()->json(['ok' => true]);
        }
        return response()->json(['ok' => false], 401);
    }

    public function terminateSession(Request $request, $sessionId)
    {
        // prevent terminating current session from here (optional)
        $current = session()->getId();
        if ($sessionId === $current) {
            return back()->with('error', 'Impossible de terminer votre session active depuis ici.');
        }

        DB::table('sessions')->where('id', $sessionId)->delete();

        return back()->with('success', 'Session terminée');
    }
}
