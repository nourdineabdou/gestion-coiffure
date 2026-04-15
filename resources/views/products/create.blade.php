@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Nouveau produit</h3>
    <div class="card p-3 shadow-sm">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input name="nom" class="form-control" value="{{ old('nom') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Prix</label>
                <input name="prix" type="number" step="0.01" class="form-control" value="{{ old('prix') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input name="stock" type="number" class="form-control" value="{{ old('stock') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Photo (optionnel)</label>
                <input name="photo" type="file" accept="image/*" class="form-control">
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button class="btn btn-accent">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
