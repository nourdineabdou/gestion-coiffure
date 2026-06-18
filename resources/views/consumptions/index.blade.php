@extends('layouts.app')

@push('styles')
<style>
    .cons-card   { border-radius:14px; background:#fff; box-shadow:0 4px 18px rgba(2,6,23,.07); }
    .prod-row    { border-bottom:1px solid #f0f0f0; padding:.6rem 0; }
    .prod-row:last-child { border-bottom:none; }
    .stock-ok    { color:#198754; font-weight:700; }
    .stock-low   { color:#dc3545; font-weight:700; }
    .table-cons thead th { background:#111; color:#fff; font-size:.85rem; }
    .badge-cons  { background:#fff3cd; color:#856404; border-radius:20px; padding:3px 10px; font-size:.78rem; font-weight:600; }
</style>
@endpush

@section('title','Consommation service')

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">

    <div class="d-flex align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="fa-solid fa-scissors me-2 text-warning"></i>Consommation journalière (usage service)
        </h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show">
            {{ session('warning') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- ========== FORMULAIRE SAISIE ========== --}}
        <div class="col-12 col-lg-5">
            <div class="cons-card p-4">
                <h5 class="fw-bold mb-1"><i class="fa-solid fa-pen-to-square me-1"></i> Saisie de fin de journée</h5>
                <p class="text-muted small mb-3">Entrez les quantités de produits consommés lors des services.</p>

                @if($products->isEmpty())
                    <div class="alert alert-info">
                        Aucun produit marqué "usage service".<br>
                        <a href="{{ route('products.index') }}" class="alert-link">Allez dans Produits → Éditer</a> et cochez la case correspondante.
                    </div>
                @else
                <form method="POST" action="{{ route('consumptions.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date *</label>
                        <input type="date" name="date" class="form-control"
                               value="{{ old('date', now()->toDateString()) }}"
                               max="{{ now()->toDateString() }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Produits consommés</label>
                        @foreach($products as $p)
                        <div class="prod-row">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <div class="d-flex align-items-center gap-2">
                                    @php
                                        $img = !empty($p->photo) ? asset('storage/'.$p->photo) : asset('images/default-product.svg');
                                    @endphp
                                    <img src="{{ $img }}" style="width:36px;height:36px;object-fit:cover;border-radius:6px;border:1px solid #eee;">
                                    <div>
                                        <div class="fw-semibold small">{{ $p->nom }}</div>
                                        <div class="small">
                                            Stock :
                                            <span class="{{ ($p->stock ?? 0) <= 2 ? 'stock-low' : 'stock-ok' }}">
                                                {{ $p->stock ?? 0 }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <input type="number"
                                       name="quantities[{{ $p->id }}]"
                                       value="{{ old('quantities.'.$p->id, 0) }}"
                                       min="0"
                                       max="{{ $p->stock ?? 9999 }}"
                                       class="form-control form-control-sm text-center"
                                       style="width:80px;">
                            </div>
                            <input type="text"
                                   name="notes[{{ $p->id }}]"
                                   class="form-control form-control-sm"
                                   placeholder="Note (optionnel)"
                                   value="{{ old('notes.'.$p->id) }}">
                        </div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        <i class="fa-solid fa-check me-1"></i> Enregistrer la consommation
                    </button>
                </form>
                @endif
            </div>
        </div>

        {{-- ========== HISTORIQUE ========== --}}
        <div class="col-12 col-lg-7">
            <div class="cons-card p-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-clock-rotate-left me-1"></i> Historique des consommations</h5>

                {{-- Filtre date --}}
                <form method="GET" action="{{ route('consumptions.index') }}" class="row g-2 mb-3">
                    <div class="col-5">
                        <input type="date" name="from" class="form-control form-control-sm"
                               value="{{ request('from') }}" placeholder="Du">
                    </div>
                    <div class="col-5">
                        <input type="date" name="to" class="form-control form-control-sm"
                               value="{{ request('to') }}" placeholder="Au">
                    </div>
                    <div class="col-2">
                        <button class="btn btn-sm btn-dark w-100">OK</button>
                    </div>
                </form>

                @if($history->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-inbox fa-2x mb-2"></i>
                        <p>Aucune consommation enregistrée.</p>
                    </div>
                @else
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-cons align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Produit</th>
                                <th class="text-center">Qté</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($history as $m)
                            <tr>
                                <td class="text-nowrap small">
                                    {{ \Carbon\Carbon::parse($m->movement_date)->format('d/m/Y') }}
                                </td>
                                <td>
                                    <span class="badge-cons">{{ $m->product->nom ?? '—' }}</span>
                                </td>
                                <td class="text-center fw-bold text-danger">-{{ $m->quantity }}</td>
                                <td class="small text-muted">{{ $m->note }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $history->links() }}
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
