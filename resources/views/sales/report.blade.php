@extends('layouts.app')

@push('styles')
<style>
    .filter-card { border-radius: 14px; background: #fff; box-shadow: 0 4px 18px rgba(2,6,23,.07); }
    .table-report thead th { background: #111; color: #fff; font-weight: 600; font-size: .88rem; }
    .badge-produit  { background: #0d6efd22; color: #0d6efd; border-radius: 20px; padding: 2px 10px; font-size: .78rem; }
    .badge-service  { background: #19875422; color: #198754; border-radius: 20px; padding: 2px 10px; font-size: .78rem; }
    .total-row td   { font-weight: 700; background: #f9f9f9; }
    .grand-total    { background: #D4AF37 !important; color: #111 !important; font-weight: 700; }

    /* ---- PRINT STYLES ---- */
    @media print {
        body * { visibility: hidden; }
        #printZone, #printZone * { visibility: visible; }
        #printZone { position: absolute; inset: 0; padding: 20px; }
        .no-print { display: none !important; }
        .table-report thead th { background: #111 !important; color: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .grand-total { background: #D4AF37 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
@endpush

@section('title', 'Rapport des ventes')

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">

    {{-- ======= TITRE ======= --}}
    <div class="d-flex align-items-center justify-content-between mb-4 no-print">
        <h4 class="fw-bold mb-0"><i class="fa-solid fa-chart-bar me-2 text-warning"></i>Rapport des ventes journalières</h4>
        <button onclick="window.print()" class="btn btn-dark">
            <i class="fa-solid fa-print me-1"></i> Imprimer / PDF
        </button>
    </div>

    {{-- ======= FILTRES ======= --}}
    <div class="filter-card p-3 mb-4 no-print">
        <form method="GET" action="{{ route('sales.report') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold small mb-1">Date</label>
                <input type="date" name="date" class="form-control"
                       value="{{ $date }}" max="{{ now()->toDateString() }}">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold small mb-1">Type</label>
                <select name="filter" class="form-select">
                    <option value="all"      {{ $filter === 'all'      ? 'selected' : '' }}>Tous (Produits + Services)</option>
                    <option value="products" {{ $filter === 'products' ? 'selected' : '' }}>Produits uniquement</option>
                    <option value="services" {{ $filter === 'services' ? 'selected' : '' }}>Services uniquement</option>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <button type="submit" class="btn btn-dark w-100">
                    <i class="fa-solid fa-filter me-1"></i> Filtrer
                </button>
            </div>
        </form>
    </div>

    {{-- ======= ZONE IMPRIMABLE ======= --}}
    <div id="printZone">

        {{-- En-tête imprimé --}}
        <div class="d-none d-print-block mb-3">
            <div class="d-flex align-items-center gap-3">
                <img src="/maison-kalia.jpeg" alt="Maison Kalia" style="width:54px;height:54px;object-fit:cover;border-radius:8px;">
                <div>
                    <div style="font-size:1.2rem;font-weight:700;">Maison Kalia — Salon & Boutique</div>
                    <div style="font-size:.85rem;color:#555;">
                        Rapport des ventes —
                        @if($filter === 'products') Produits
                        @elseif($filter === 'services') Services
                        @else Produits & Services
                        @endif
                        — {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                    </div>
                </div>
            </div>
            <hr>
        </div>

        {{-- Résumé date + filtre (visible à l'écran aussi) --}}
        <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
            <span class="badge bg-dark fs-6 px-3 py-2">
                <i class="fa-regular fa-calendar me-1"></i>
                {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
            </span>
            @if($filter === 'products')
                <span class="badge-produit px-3 py-2 fw-semibold">Produits uniquement</span>
            @elseif($filter === 'services')
                <span class="badge-service px-3 py-2 fw-semibold">Services uniquement</span>
            @else
                <span class="badge bg-secondary px-3 py-2">Produits + Services</span>
            @endif
        </div>

        {{-- ======= TABLE PRODUITS ======= --}}
        @if(($filter === 'all' || $filter === 'products') && $products->isNotEmpty())
        <div class="mb-4">
            <h6 class="fw-bold mb-2"><i class="fa-solid fa-box-open me-1 text-primary"></i> Produits vendus</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm table-report align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produit</th>
                            <th class="text-center">Qté vendue</th>
                            <th class="text-end">Prix unitaire</th>
                            <th class="text-end">Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $i => $p)
                        <tr>
                            <td class="text-muted small">{{ $i + 1 }}</td>
                            <td><span class="badge-produit">{{ $p->nom }}</span></td>
                            <td class="text-center fw-semibold">{{ $p->total_qty }}</td>
                            <td class="text-end">{{ number_format($p->prix_unitaire, 2) }} MRU</td>
                            <td class="text-end fw-semibold">{{ number_format($p->sous_total, 2) }} MRU</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="4" class="text-end">Total Produits</td>
                            <td class="text-end">{{ number_format($totalProduits, 2) }} MRU</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @elseif($filter === 'products' && $products->isEmpty())
            <div class="alert alert-info">Aucun produit vendu ce jour.</div>
        @endif

        {{-- ======= TABLE SERVICES ======= --}}
        @if(($filter === 'all' || $filter === 'services') && $services->isNotEmpty())
        <div class="mb-4">
            <h6 class="fw-bold mb-2"><i class="fa-solid fa-scissors me-1 text-success"></i> Services réalisés</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm table-report align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service</th>
                            <th class="text-center">Fois réalisé</th>
                            <th class="text-end">Prix unitaire</th>
                            <th class="text-end">Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $i => $s)
                        <tr>
                            <td class="text-muted small">{{ $i + 1 }}</td>
                            <td><span class="badge-service">{{ $s->nom }}</span></td>
                            <td class="text-center fw-semibold">{{ $s->total_qty }}</td>
                            <td class="text-end">{{ number_format($s->prix_unitaire, 2) }} MRU</td>
                            <td class="text-end fw-semibold">{{ number_format($s->sous_total, 2) }} MRU</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="4" class="text-end">Total Services</td>
                            <td class="text-end">{{ number_format($totalServices, 2) }} MRU</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @elseif($filter === 'services' && $services->isEmpty())
            <div class="alert alert-info">Aucun service réalisé ce jour.</div>
        @endif

        {{-- Aucune vente du tout --}}
        @if($products->isEmpty() && $services->isEmpty())
            <div class="alert alert-warning">
                <i class="fa-solid fa-triangle-exclamation me-1"></i>
                Aucune vente enregistrée pour ce filtre à la date du {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}.
            </div>
        @endif

        {{-- ======= CUMUL GÉNÉRAL ======= --}}
        @if($products->isNotEmpty() || $services->isNotEmpty())
        <div class="table-responsive mt-2">
            <table class="table table-bordered table-sm table-report" style="max-width:400px;margin-left:auto;">
                <tbody>
                    @if($filter === 'all' && $products->isNotEmpty())
                    <tr class="total-row">
                        <td><i class="fa-solid fa-box-open me-1 text-primary"></i>Cumul Produits</td>
                        <td class="text-end fw-bold">{{ number_format($totalProduits, 2) }} MRU</td>
                    </tr>
                    @endif
                    @if($filter === 'all' && $services->isNotEmpty())
                    <tr class="total-row">
                        <td><i class="fa-solid fa-scissors me-1 text-success"></i>Cumul Services</td>
                        <td class="text-end fw-bold">{{ number_format($totalServices, 2) }} MRU</td>
                    </tr>
                    @endif
                    <tr class="grand-total">
                        <td><i class="fa-solid fa-coins me-1"></i>TOTAL GÉNÉRAL</td>
                        <td class="text-end" style="font-size:1.05rem;">{{ number_format($totalGeneral, 2) }} MRU</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        {{-- Pied de page imprimé --}}
        <div class="d-none d-print-block mt-4 text-center text-muted" style="font-size:.78rem;border-top:1px solid #ddd;padding-top:8px;">
            Imprimé le {{ now()->translatedFormat('d F Y à H:i') }} — Maison Kalia
        </div>

    </div>{{-- /printZone --}}

</div>
@endsection
