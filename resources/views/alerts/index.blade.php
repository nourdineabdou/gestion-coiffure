@extends('layouts.app')

@section('title','Alertes stock')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Alertes stock</h3>
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('alerts.scan') }}">
                @csrf
                <button class="btn btn-outline-primary">Lancer le scan</button>
            </form>
        </div>
    </div>

    <div class="card p-3 mb-3">
        <h5>Seuil d'alerte</h5>
        <form method="POST" action="{{ route('alerts.threshold') }}" class="d-flex gap-2 align-items-center">
            @csrf
            <input name="threshold" type="number" class="form-control" value="{{ $threshold ?? 5 }}" style="width:120px">
            <button class="btn btn-primary">Enregistrer</button>
            <div class="small-muted ms-3">Les produits avec stock inférieur au seuil seront listés.</div>
        </form>
    </div>

    <div class="card p-3">
        <h5>Historique des alertes</h5>
        <table class="table table-sm">
            <thead>
                <tr><th>Produit</th><th>Stock</th><th>Message</th><th>Créée</th><th>Traité par</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($alerts as $a)
                    <tr>
                        <td>{{ $a->product->nom ?? '—' }}</td>
                        <td>{{ $a->stock_at }}</td>
                        <td>{{ $a->message }}</td>
                        <td>{{ $a->created_at->diffForHumans() }}</td>
                        <td>{{ $a->user ? $a->user->name : '-' }}</td>
                        <td>
                            @if(!$a->acknowledged_at)
                                <form method="POST" action="{{ route('alerts.ack', $a) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success">Marquer traité</button>
                                </form>
                            @else
                                <span class="small-muted">{{ $a->acknowledged_at->diffForHumans() }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-3">{{ $alerts->links() }}</div>
    </div>
</div>
@endsection
