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
            <div class="mb-3">
                <label class="form-label fw-semibold">Type de produit *</label>
                <div class="d-flex gap-3">
                    <div class="card flex-fill p-3 border-2 {{ old('use_for_service', '0') == '0' ? 'border-dark' : 'border-light' }}" style="cursor:pointer;" onclick="setType('0')" id="cardVente">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="use_for_service" id="typeVente" value="0" {{ old('use_for_service', '0') == '0' ? 'checked' : '' }} onchange="setType('0')">
                            <label class="form-check-label" for="typeVente" style="cursor:pointer;">
                                <i class="fa-solid fa-tag me-1 text-primary"></i><strong>Pour la vente</strong>
                                <div class="text-muted small">Visible dans le point de vente (POS)</div>
                            </label>
                        </div>
                    </div>
                    <div class="card flex-fill p-3 border-2 {{ old('use_for_service', '0') == '1' ? 'border-warning' : 'border-light' }}" style="cursor:pointer;" onclick="setType('1')" id="cardService">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="use_for_service" id="typeService" value="1" {{ old('use_for_service', '0') == '1' ? 'checked' : '' }} onchange="setType('1')">
                            <label class="form-check-label" for="typeService" style="cursor:pointer;">
                                <i class="fa-solid fa-scissors me-1 text-warning"></i><strong>Usage service</strong>
                                <div class="text-muted small">Consommé en interne, saisi en fin de journée</div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <script>
            function setType(v){
                document.getElementById('typeVente').checked = (v==='0');
                document.getElementById('typeService').checked = (v==='1');
                document.getElementById('cardVente').className  = 'card flex-fill p-3 border-2 '+(v==='0'?'border-dark':'border-light');
                document.getElementById('cardService').className = 'card flex-fill p-3 border-2 '+(v==='1'?'border-warning':'border-light');
            }
            </script>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button class="btn btn-accent">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
