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
            <div class="mb-3">
                <label class="form-label fw-semibold">Type de produit *</label>
                @php $currentType = old('use_for_service', $product->use_for_service ? '1' : '0'); @endphp
                <div class="d-flex gap-3">
                    <div class="card flex-fill p-3 border-2 {{ $currentType == '0' ? 'border-dark' : 'border-light' }}" style="cursor:pointer;" onclick="setType('0')" id="cardVente">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="use_for_service" id="typeVente" value="0" {{ $currentType == '0' ? 'checked' : '' }} onchange="setType('0')">
                            <label class="form-check-label" for="typeVente" style="cursor:pointer;">
                                <i class="fa-solid fa-tag me-1 text-primary"></i><strong>Pour la vente</strong>
                                <div class="text-muted small">Visible dans le point de vente (POS)</div>
                            </label>
                        </div>
                    </div>
                    <div class="card flex-fill p-3 border-2 {{ $currentType == '1' ? 'border-warning' : 'border-light' }}" style="cursor:pointer;" onclick="setType('1')" id="cardService">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="use_for_service" id="typeService" value="1" {{ $currentType == '1' ? 'checked' : '' }} onchange="setType('1')">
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
                <button class="btn btn-accent">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
