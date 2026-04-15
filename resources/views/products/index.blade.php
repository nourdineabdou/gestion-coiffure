@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Produits</h3>
        <a href="{{ route('products.create') }}" class="btn btn-accent">Nouveau produit</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive p-3">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Mis à jour</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($products as $p)
                    <tr>
                        @php
                            $img = null;
                            if(!empty($p->image)) $img = asset('storage/'.$p->image);
                            else if(!empty($p->photo)) $img = asset('storage/'.$p->photo);
                            else $img = asset('images/default-product.svg');
                        @endphp
                        <td class="d-flex align-items-center">
                            <img src="{{ $img }}" alt="{{ $p->nom }}" style="width:48px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #eee;margin-right:8px">
                            <div>{{ $p->nom }}</div>
                        </td>
                        <td>{{ number_format($p->prix,2) }} MRU</td>
                        <td>{{ optional($p->updated_at)->format('Y-m-d H:i') ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-primary me-1">Éditer</a>
                            <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce produit ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Suppr</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="p-3">{{ $products->links() }}</div>
        </div>
    </div>
</div>
@endsection
