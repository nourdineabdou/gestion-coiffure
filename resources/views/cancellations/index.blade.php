@extends('layouts.app')

@push('styles')
<style>
    .req-card { border-radius:14px; background:#fff; box-shadow:0 4px 18px rgba(2,6,23,.07); }
    .badge-pending  { background:#fff3cd; color:#856404; border-radius:20px; padding:3px 10px; font-size:.78rem; font-weight:600; }
    .badge-approved { background:#d1e7dd; color:#0a3622; border-radius:20px; padding:3px 10px; font-size:.78rem; font-weight:600; }
    .badge-rejected { background:#f8d7da; color:#58151c; border-radius:20px; padding:3px 10px; font-size:.78rem; font-weight:600; }
    .badge-sale     { background:#e7f1ff; color:#0a58ca; border-radius:20px; padding:3px 10px; font-size:.78rem; }
    .badge-sub      { background:#f3e8ff; color:#6f42c1; border-radius:20px; padding:3px 10px; font-size:.78rem; }
    .tab-btn        { border:none; background:none; padding:.5rem 1.2rem; border-radius:20px; font-weight:600; font-size:.9rem; cursor:pointer; color:#666; }
    .tab-btn.active { background:#111; color:#fff; }
    .table-cancel thead th { background:#111; color:#fff; font-size:.85rem; }
</style>
@endpush

@section('title','Annulations')

@section('content')
<div class="container-fluid py-4 px-3 px-md-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="fw-bold mb-0">
            <i class="fa-solid fa-ban me-2 text-danger"></i>Demandes d'annulation
            @if($pendingCount > 0)
                <span class="badge bg-danger ms-2">{{ $pendingCount }}</span>
            @endif
        </h4>
        @can('annulations.demander')
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#newRequestModal">
            <i class="fa-solid fa-plus me-1"></i> Nouvelle demande
        </button>
        @endcan
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TABS --}}
    <div class="mb-3">
        <a href="{{ route('cancellations.index', ['tab'=>'pending']) }}"
           class="tab-btn {{ $tab === 'pending' ? 'active' : '' }}">
            En attente
            @if($pendingCount > 0)<span class="badge bg-danger ms-1">{{ $pendingCount }}</span>@endif
        </a>
        <a href="{{ route('cancellations.index', ['tab'=>'history']) }}"
           class="tab-btn {{ $tab === 'history' ? 'active' : '' }}">
            Historique
        </a>
    </div>

    {{-- TABLE --}}
    <div class="req-card p-3">
        @if($requests->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-circle-check fa-2x mb-2 text-success"></i>
                <p class="mb-0">Aucune demande {{ $tab === 'pending' ? 'en attente' : 'dans l\'historique' }}.</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm table-cancel align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>ID</th>
                        <th>Détail</th>
                        <th>Note demande</th>
                        <th>Demandé par</th>
                        <th>Date</th>
                        <th>Statut</th>
                        @can('annulations.valider')<th>Actions</th>@endcan
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    <tr>
                        <td class="text-muted small">{{ $req->id }}</td>
                        <td>
                            @if($req->cancellable_type === 'sale')
                                <span class="badge-sale"><i class="fa-solid fa-receipt me-1"></i>Vente</span>
                            @else
                                <span class="badge-sub"><i class="fa-solid fa-gift me-1"></i>Souscription</span>
                            @endif
                        </td>
                        <td class="fw-semibold">#{{ $req->cancellable_id }}</td>
                        <td class="small">
                            @if($req->cancellable_type === 'sale')
                                @php $s = \App\Models\Sale::find($req->cancellable_id); @endphp
                                @if($s)
                                    {{ number_format($s->total,2) }} MRU —
                                    {{ \Carbon\Carbon::parse($s->created_at)->format('d/m/Y H:i') }}
                                    <span class="text-muted">({{ $s->mode_paiement }})</span>
                                @else <span class="text-danger">Vente supprimée</span>
                                @endif
                            @else
                                @php $sub = \App\Models\Subscription::with('pack')->find($req->cancellable_id); @endphp
                                @if($sub)
                                    {{ $sub->name }} — {{ $sub->phone }}
                                    <br><span class="text-muted small">{{ $sub->pack->name ?? '—' }}</span>
                                @else <span class="text-danger">Souscription supprimée</span>
                                @endif
                            @endif
                        </td>
                        <td class="small">{{ $req->note }}</td>
                        <td class="small">{{ $req->requester->name ?? '—' }}</td>
                        <td class="small text-nowrap">{{ $req->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($req->status === 'pending')
                                <span class="badge-pending">En attente</span>
                            @elseif($req->status === 'approved')
                                <span class="badge-approved">Approuvée</span>
                                @if($req->review_note)
                                    <div class="text-muted small mt-1">{{ $req->review_note }}</div>
                                @endif
                            @else
                                <span class="badge-rejected">Rejetée</span>
                                @if($req->review_note)
                                    <div class="text-muted small mt-1">{{ $req->review_note }}</div>
                                @endif
                            @endif
                        </td>
                        @can('annulations.valider')
                        <td>
                            @if($req->isPending())
                            <div class="d-flex gap-1">
                                {{-- Approve --}}
                                <button class="btn btn-sm btn-success"
                                    data-bs-toggle="modal"
                                    data-bs-target="#approveModal{{ $req->id }}">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                                {{-- Reject --}}
                                <button class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rejectModal{{ $req->id }}">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>

                            {{-- Approve Modal --}}
                            <div class="modal fade" id="approveModal{{ $req->id }}" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <form method="POST" action="{{ route('cancellations.approve', $req) }}">
                                        @csrf @method('PATCH')
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h6 class="modal-title">Confirmer l'approbation</h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="small mb-2">
                                                    Approuver l'annulation de
                                                    <strong>{{ $req->cancellable_type === 'sale' ? 'la vente' : 'la souscription' }} #{{ $req->cancellable_id }}</strong> ?
                                                    @if($req->cancellable_type === 'sale')
                                                        <br><span class="text-muted">Le stock des produits sera restauré.</span>
                                                    @endif
                                                </p>
                                                <textarea name="review_note" class="form-control form-control-sm" rows="2" placeholder="Note (optionnel)"></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-sm btn-success">Approuver</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- Reject Modal --}}
                            <div class="modal fade" id="rejectModal{{ $req->id }}" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <form method="POST" action="{{ route('cancellations.reject', $req) }}">
                                        @csrf @method('PATCH')
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h6 class="modal-title">Rejeter la demande</h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="small mb-2">Rejeter la demande d'annulation #{{ $req->id }} ?</p>
                                                <textarea name="review_note" class="form-control form-control-sm" rows="2" placeholder="Motif du rejet (optionnel)"></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-sm btn-danger">Rejeter</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @endif
                        </td>
                        @endcan
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $requests->links() }}
        @endif
    </div>
</div>

{{-- ============ MODAL NOUVELLE DEMANDE ============ --}}
@can('annulations.demander')
<div class="modal fade" id="newRequestModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('cancellations.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header" style="background:#111;color:#fff;">
                    <h5 class="modal-title"><i class="fa-solid fa-ban me-2"></i>Demande d'annulation</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    {{-- Type --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Type *</label>
                        <select name="cancellable_type" id="cancellableType" class="form-select" required>
                            <option value="">— Choisir —</option>
                            <option value="sale">Vente</option>
                            <option value="subscription">Souscription</option>
                        </select>
                    </div>

                    {{-- Sale selector --}}
                    <div id="saleSection" class="mb-3 d-none">
                        <label class="form-label fw-semibold">Vente (7 derniers jours) *</label>
                        <select name="cancellable_id" id="saleSelect" class="form-select">
                            <option value="">— Sélectionner —</option>
                            @foreach($recentSales as $sale)
                            <option value="{{ $sale->id }}">
                                #{{ $sale->id }} — {{ number_format($sale->total,2) }} MRU
                                — {{ \Carbon\Carbon::parse($sale->created_at)->format('d/m/Y H:i') }}
                                ({{ $sale->mode_paiement }})
                            </option>
                            @endforeach
                        </select>
                        <div class="form-text">Seules les ventes actives des 7 derniers jours sont listées.</div>
                    </div>

                    {{-- Subscription selector --}}
                    <div id="subSection" class="mb-3 d-none">
                        <label class="form-label fw-semibold">Souscription *</label>
                        <select name="cancellable_id" id="subSelect" class="form-select">
                            <option value="">— Sélectionner —</option>
                            @foreach($recentSubscriptions as $sub)
                            <option value="{{ $sub->id }}">
                                #{{ $sub->id }} — {{ $sub->name }} ({{ $sub->phone }})
                                — {{ $sub->pack->name ?? '—' }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Note --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Motif d'annulation *</label>
                        <textarea name="note" class="form-control" rows="3"
                            placeholder="Expliquez la raison de cette annulation..." required maxlength="500"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-paper-plane me-1"></i> Soumettre
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('cancellableType').addEventListener('change', function(){
    const saleSection = document.getElementById('saleSection');
    const subSection  = document.getElementById('subSection');
    const saleSelect  = document.getElementById('saleSelect');
    const subSelect   = document.getElementById('subSelect');

    saleSection.classList.add('d-none');
    subSection.classList.add('d-none');
    saleSelect.removeAttribute('required');
    subSelect.removeAttribute('required');
    saleSelect.name = '';
    subSelect.name  = '';

    if (this.value === 'sale') {
        saleSection.classList.remove('d-none');
        saleSelect.setAttribute('required', '');
        saleSelect.name = 'cancellable_id';
    } else if (this.value === 'subscription') {
        subSection.classList.remove('d-none');
        subSelect.setAttribute('required', '');
        subSelect.name = 'cancellable_id';
    }
});
</script>
@endcan

@endsection
