@extends('layouts.app')

@section('content')
<div class="container">
    @push('styles')
    <style>
        .subscription-table {
            font-size: 0.95rem;
        }
        .subscription-table thead {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, transparent 100%);
            border-bottom: 2px solid #D4AF37;
        }
        .subscription-table th {
            color: #D4AF37;
            font-weight: 700;
            padding: 1rem;
        }
        .subscription-table td {
            padding: 0.875rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }
        .subscription-table tbody tr:hover {
            background-color: rgba(212, 175, 55, 0.05);
        }
        .status-active {
            background: #d4edda;
            color: #155724;
            padding: 0.35rem 0.75rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-expired {
            background: #f8d7da;
            color: #721c24;
            padding: 0.35rem 0.75rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .date-badge {
            background: rgba(212, 175, 55, 0.1);
            color: #D4AF37;
            padding: 0.35rem 0.6rem;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .pack-name-badge {
            background: #D4AF37;
            color: #081018;
            padding: 0.35rem 0.75rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
        }
    </style>
    @endpush

    <div class="card card-pos p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Gestion des Souscriptions</h4>
                <div class="small-muted">Filtrez et consulez les souscriptions actives et expirées</div>
            </div>
            <a href="{{ route('packs.index') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus-circle"></i> Nouvelle Souscription
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filters -->
        <div style="background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, transparent 100%); border: 1px solid rgba(212, 175, 55, 0.2); border-radius: 8px;" class="p-3 mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Numéro de Téléphone</label>
                    <input type="text" id="filterPhone" class="form-control" placeholder="Ex: +222 XX XX XX XX">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Date Début</label>
                    <input type="date" id="filterStartDate" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Date Fin</label>
                    <input type="date" id="filterEndDate" class="form-control">
                </div>
                <div class="col-md-2">
                    <button id="filterBtn" class="btn btn-accent w-100">
                        <i class="fa-solid fa-search"></i> Filtrer
                    </button>
                </div>
                <div class="col-md-3">
                    <button id="resetBtn" class="btn btn-outline-secondary w-100">
                        <i class="fa-solid fa-redo"></i> Réinitialiser
                    </button>
                </div>
            </div>
        </div>

        <!-- Results count -->
        <div class="mb-3">
            <small class="text-muted">
                <strong id="resultCount">{{ $subscriptions->count() }}</strong> souscription(s) trouvée(s)
            </small>
        </div>

        <!-- Subscriptions Table -->
        @if($subscriptions->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover subscription-table mb-0" id="subscriptionsTable">
                <thead>
                    <tr>
                        <th><i class="fa-solid fa-user-tie"></i> Nom Client</th>
                        <th><i class="fa-solid fa-phone"></i> Téléphone</th>
                        <th><i class="fa-solid fa-box"></i> Pack</th>
                        <th><i class="fa-solid fa-calendar-check"></i> Début</th>
                        <th><i class="fa-solid fa-calendar-xmark"></i> Fin</th>
                        <th><i class="fa-solid fa-money-bill-wave"></i> Montant</th>
                        <th><i class="fa-solid fa-circle-info"></i> Statut</th>
                    </tr>
                </thead>
                <tbody id="subscriptionsBody">
                    @foreach($subscriptions as $subscription)
                    @php
                        $isActive = now()->between($subscription->start_date, $subscription->end_date);
                        $daysLeft = now()->diffInDays($subscription->end_date, false);
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $subscription->name }}</strong>
                        </td>
                        <td>
                            {{ $subscription->phone }}
                        </td>
                        <td>
                            <span class="pack-name-badge">{{ $subscription->pack->name }}</span>
                        </td>
                        <td>
                            <div class="date-badge">
                                {{ \Carbon\Carbon::parse($subscription->start_date)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="date-badge">
                                {{ \Carbon\Carbon::parse($subscription->end_date)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td>
                            <strong class="currency">{{ number_format($subscription->pack->amount, 2) }} MRU</strong>
                        </td>
                        <td>
                            @if($isActive)
                                <span class="status-active">
                                    <i class="fa-solid fa-check-circle"></i> Active
                                    @if($daysLeft <= 7 && $daysLeft > 0)
                                        <br><small>(Expire dans {{ $daysLeft }} j.)</small>
                                    @endif
                                </span>
                            @else
                                <span class="status-expired">
                                    <i class="fa-solid fa-times-circle"></i> Expirée
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info text-center p-4">
            <i class="fa-solid fa-inbox" style="font-size: 2rem; color: #D4AF37; margin-bottom: 1rem;"></i>
            <h5>Aucune souscription trouvée</h5>
            <p class="mb-0">Créez une première souscription en cliquant sur le bouton "Nouvelle Souscription"</p>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtn = document.getElementById('filterBtn');
    const resetBtn = document.getElementById('resetBtn');
    const filterPhone = document.getElementById('filterPhone');
    const filterStartDate = document.getElementById('filterStartDate');
    const filterEndDate = document.getElementById('filterEndDate');
    const subscriptionsTable = document.getElementById('subscriptionsTable');
    const resultCount = document.getElementById('resultCount');

    // Format currencies
    document.querySelectorAll('.currency').forEach(el => {
        const value = parseFloat(el.textContent);
        if (!isNaN(value)) {
            el.textContent = value.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' MRU';
        }
    });

    // Filter functionality
    filterBtn.addEventListener('click', async function() {
        const phone = filterPhone.value;
        const startDate = filterStartDate.value;
        const endDate = filterEndDate.value;

        try {
            const response = await fetch(`/api/subscriptions/search?phone=${encodeURIComponent(phone)}&start_date=${startDate}&end_date=${endDate}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            const data = await response.json();

            if (data.success) {
                updateTable(data.data);
            }
        } catch (error) {
            alert('Erreur réseau: ' + error.message);
        }
    });

    // Reset filters
    resetBtn.addEventListener('click', function() {
        filterPhone.value = '';
        filterStartDate.value = '';
        filterEndDate.value = '';
        location.reload();
    });

    function updateTable(subscriptions) {
        const tbody = document.getElementById('subscriptionsBody');

        if (subscriptions.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fa-solid fa-search" style="font-size: 2rem; color: #6c757d;"></i>
                        <p class="mt-2 text-muted">Aucune souscription ne correspond à votre recherche</p>
                    </td>
                </tr>
            `;
            resultCount.textContent = '0';
            return;
        }

        tbody.innerHTML = subscriptions.map(subscription => {
            const startDate = new Date(subscription.start_date);
            const endDate = new Date(subscription.end_date);
            const today = new Date();
            const isActive = today >= startDate && today <= endDate;
            const daysLeft = Math.ceil((endDate - today) / (1000 * 60 * 60 * 24));

            return `
                <tr class="subscription-row">
                    <td><strong>${subscription.name}</strong></td>
                    <td>${subscription.phone}</td>
                    <td><span class="pack-name-badge">${subscription.pack.name}</span></td>
                    <td><div class="date-badge">${startDate.toLocaleDateString('fr-FR')}</div></td>
                    <td><div class="date-badge">${endDate.toLocaleDateString('fr-FR')}</div></td>
                    <td><strong class="currency">${Number(subscription.pack.amount).toLocaleString('fr-FR', {minimumFractionDigits: 2})} MRU</strong></td>
                    <td>
                        ${isActive
                            ? `<span class="status-active"><i class="fa-solid fa-check-circle"></i> Active ${daysLeft <= 7 && daysLeft > 0 ? '<br><small>(' + daysLeft + 'j)</small>' : ''}</span>`
                            : `<span class="status-expired"><i class="fa-solid fa-times-circle"></i> Expirée</span>`
                        }
                    </td>
                </tr>
            `;
        }).join('');

        resultCount.textContent = subscriptions.length;
    }
});
</script>
@endpush

@endsection
