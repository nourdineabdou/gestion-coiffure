@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Modifier service</h3>
    <div class="card p-3 shadow-sm">
        <form action="{{ route('services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input name="nom" class="form-control" value="{{ old('nom', $service->nom) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Prix</label>
                <input name="prix" type="number" step="0.01" class="form-control" value="{{ old('prix', $service->prix) }}">
            </div>
            <div>
                <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button class="btn btn-accent">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
