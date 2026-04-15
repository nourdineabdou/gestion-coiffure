@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Modifier produit</h3>
    <div class="card p-3 shadow-sm">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input name="nom" class="form-control" value="{{ old('nom', $product->nom) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Prix</label>
                <input name="prix" type="number" step="0.01" class="form-control" value="{{ old('prix', $product->prix) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Dernière mise à jour</label>
                <input class="form-control" value="{{ optional($product->updated_at)->format('Y-m-d H:i') ?? '-' }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Photo actuelle</label>
                <div>
                    @php
                        $img = null;
                        if(!empty($product->image)) $img = asset('storage/'.$product->image);
                        else if(!empty($product->photo)) $img = asset('storage/'.$product->photo);
                        else $img = asset('images/default-product.svg');
                    @endphp
                    <img src="{{ $img }}" alt="{{ $product->nom }}" style="width:120px;height:120px;object-fit:cover;border-radius:8px;border:1px solid #eee">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Remplacer la photo (optionnel)</label>
                <input name="photo" type="file" accept="image/*" class="form-control">
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button class="btn btn-accent">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
