@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Aperçu du tableau de bord</h3>
    <div class="row mt-3">
        <div class="col-md-3">
            <div class="card p-3">
                <div class="small-muted">Montant caisse aujourd'hui</div>
                <div class="fs-4 fw-bold">{{ number_format($todayTotal ?? 12450,2) }} MRU</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <div class="small-muted">Montant caisse hier</div>
                <div class="fs-4 fw-bold">{{ number_format($yesterdayTotal ?? 8230.5,2) }} MRU</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <div class="small-muted">Services aujourd'hui</div>
                <div class="fs-4 fw-bold">{{ $servicesCount ?? 24 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <div class="small-muted">Produits vendus aujourd'hui</div>
                <div class="fs-4 fw-bold">{{ $productsCount ?? 36 }}</div>
            </div>
        </div>
    </div>

    <div class="card mt-4 p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Ventes aujourd'hui (Aperçu)</h5>
            <form method="GET" class="d-flex gap-2">
                <select name="payment_method" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <option value="cash">Cash</option>
                    <option value="bankili">Bankili</option>
                    <option value="masrivi">Masrivi</option>
                </select>
                <input type="number" step="0.01" name="min" class="form-control form-control-sm" placeholder="Min">
                <input type="number" step="0.01" name="max" class="form-control form-control-sm" placeholder="Max">
                <select name="sort" class="form-select form-select-sm">
                    <option value="created_at_desc">Date (desc)</option>
                    <option value="amount_asc">Montant ↑</option>
                    <option value="amount_desc">Montant ↓</option>
                </select>
                <button class="btn btn-primary btn-sm">Filtrer</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Heure</th>
                        <th>Montant</th>
                        <th>Mode</th>
                    </tr>
                </thead>
                <tbody>
                @php
                    $sample = $sales ?? collect([
                        (object)['id'=>101,'created_at'=>'2026-01-12 09:12:34','total'=>850,'mode_paiement'=>'cash'],
                        (object)['id'=>102,'created_at'=>'2026-01-12 10:05:12','total'=>450,'mode_paiement'=>'bankili'],
                        (object)['id'=>103,'created_at'=>'2026-01-12 11:20:01','total'=>1200,'mode_paiement'=>'masrivi'],
                        (object)['id'=>104,'created_at'=>'2026-01-12 13:45:20','total'=>2000,'mode_paiement'=>'cash'],
                    ]);
                @endphp
                @forelse($sample as $s)
                    <tr>
                        <td>{{ $s->id }}</td>
                        <td>{{ \Carbon\Carbon::parse($s->created_at)->format('H:i:s') }}</td>
                        <td>{{ number_format($s->total,2) }} MRU</td>
                        <td>{{ $s->mode_paiement ?? ($s->payment_method ?? '-') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Aucune vente aujourd'hui.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
