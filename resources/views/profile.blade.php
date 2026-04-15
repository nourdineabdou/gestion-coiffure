@extends('layouts.app')

@section('title','Profil')

@section('content')
<div class="container-fluid px-3">
    <div class="card p-4" style="max-width:760px;margin:2rem auto;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Profil utilisateur</h4>
            <small class="text-muted">Membre depuis {{ $user->created_at->format('d/m/Y') }}</small>
        </div>

        <div class="row">
            <div class="col-md-4 text-center">
                <div style="width:120px;height:120px;border-radius:12px;background:#D4AF37;color:#080808;display:flex;align-items:center;justify-content:center;font-size:40px;margin:0 auto;">
                    {{ strtoupper(substr($user->name,0,1)) }}
                </div>
                <h5 class="mt-3">{{ $user->name }}</h5>
                <div class="small text-muted">{{ $roles->join(', ') ?: '—' }}</div>
            </div>
            <div class="col-md-8">
                <table class="table">
                    <tr><th>Nom</th><td>{{ $user->name }}</td></tr>
                    <tr><th>Nom d'utilisateur</th><td>{{ $user->username ?: '—' }}</td></tr>
                    <tr><th>Email</th><td>{{ $user->email }}</td></tr>
                    <tr><th>Statut</th><td>{{ $user->suspended ? 'Suspendu' : 'Actif' }}</td></tr>
                    <tr><th>Dernière modification</th><td>{{ $user->updated_at->diffForHumans() }}</td></tr>
                </table>
                <div class="mt-3">
                    <a href="{{ route('comptes.index', ['tab' => 'utilisateurs']) }}" class="btn btn-outline-secondary">Retour aux utilisateurs</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
