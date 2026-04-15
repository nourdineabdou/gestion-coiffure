@extends('layouts.app')

@section('title', 'Mouvements')

@section('content')
    <div class="container-fluid px-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Mouvements de stock</h3>
        </div>

        <div class="row">
            <div class="col-md-5">
                @can('create', App\Models\Movement::class)
                <div class="card p-3 mb-3">
                    <h5>Ajouter un mouvement</h5>
                    <form action="{{ route('movements.store') }}" method="post">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Produit</label>
                            <select name="product_id" class="form-select" required>
                                <option value="">— Choisir —</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}">{{ $p->nom }} (stock: {{ $p->stock ?? 0 }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" required>
                                <option value="in">Entrée</option>
                                <option value="out">Sortie</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Quantité</label>
                            <input name="quantity" type="number" min="1" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Date</label>
                            <input name="movement_date" type="datetime-local" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Note</label>
                            <textarea name="note" class="form-control"></textarea>
                        </div>
                        @can('mouvements.creer', App\Models\Movement::class)
                            <button class="btn btn-primary">Enregistrer</button>
                        @endcan
                    </form>
                </div>
                @endcan
            </div>

            <div class="col-md-7">
                <div class="card p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Historique des mouvements</h5>
                        <form class="d-flex gap-2" method="GET" action="{{ route('movements.index') }}">
                            <div>
                                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control form-control-sm" placeholder="De">
                            </div>
                            <div>
                                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control form-control-sm" placeholder="À">
                            </div>
                            <div>
                                <select name="type" class="form-select form-select-sm">
                                    <option value="">Tous</option>
                                    <option value="in" {{ (isset($filters['type']) && $filters['type']==='in') ? 'selected' : '' }}>Entrée</option>
                                    <option value="out" {{ (isset($filters['type']) && $filters['type']==='out') ? 'selected' : '' }}>Sortie</option>
                                </select>
                            </div>
                            <div class="d-flex">
                                <button class="btn btn-sm btn-primary">Filtrer</button>
                                <a href="{{ route('movements.index') }}" class="btn btn-sm btn-outline-secondary ms-2">Réinitialiser</a>
                            </div>
                        </form>
                    </div>

                    <table class="table table-sm">
                        <thead>
                            <tr><th>Date</th><th>Produit</th><th>Type</th><th>Quantité</th><th></th></tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $m)
                                <tr>
                                    <td>{{ $m->movement_date->format('Y-m-d H:i') }}</td>
                                    <td>{{ $m->product->nom ?? '—' }}</td>
                                    <td>{{ $m->type === 'in' ? 'Entrée' : 'Sortie' }}</td>
                                    <td>{{ $m->quantity }}</td>
                                    <td>
                                        @can('mouvements.supprimer', $m)
                                        <form action="{{ route('movements.destroy', $m) }}" method="post" onsubmit="return confirm('Supprimer ce mouvement ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center small text-muted">Aucun mouvement trouvé pour ces filtres.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
