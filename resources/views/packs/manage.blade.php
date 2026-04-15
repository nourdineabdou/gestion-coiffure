@extends('layouts.app')

@section('content')
<div class="container">
    @if(!auth()->user()->hasPermissionTo('packs.manage'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-lock"></i> Vous n'avez pas l'autorisation d'accéder à cette page.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Retour</a>
    @else
    @push('styles')
    <style>
        .pack-row {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, transparent 100%);
            border-left: 4px solid #D4AF37;
            transition: all 0.3s ease;
        }
        .pack-row:hover {
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.1);
        }
        .pack-row.inactive {
            border-left-color: #dc3545;
            opacity: 0.7;
        }
        .badge-active {
            background: #28a745;
        }
        .badge-inactive {
            background: #dc3545;
        }
        .form-modal {
            max-width: 600px;
        }
        .modal-header {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, transparent 100%);
            border-bottom: 2px solid #D4AF37;
        }
    </style>
    @endpush

    <div class="card card-pos p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Gestion des Packs</h4>
                <div class="small-muted">Créez, modifiez ou désactivez les packs d'abonnement</div>
            </div>
            @if(auth()->user()->hasPermissionTo('packs.create'))
            <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#createPackModal">
                <i class="fa-solid fa-plus-circle"></i> Nouveau Pack
            </button>
            @endif
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Packs List -->
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th><i class="fa-solid fa-box"></i> Nom</th>
                        <th><i class="fa-solid fa-money-bill"></i> Montant</th>
                        <th><i class="fa-solid fa-users"></i> Souscriptions</th>
                        <th><i class="fa-solid fa-toggle-on"></i> Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="packsTableBody">
                    @forelse($packs as $pack)
                    <tr class="pack-row {{ !$pack->is_active ? 'inactive' : '' }}" data-pack-id="{{ $pack->id }}">
                        <td>
                            <strong>{{ $pack->name }}</strong>
                        </td>
                        <td>
                            <span class="currency">{{ number_format($pack->amount, 2) }} MRU</span>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $pack->subscriptions->count() }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $pack->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $pack->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                @if(auth()->user()->hasPermissionTo('packs.edit'))
                                <button type="button" class="btn btn-primary editPackBtn" data-pack-id="{{ $pack->id }}" data-name="{{ $pack->name }}" data-amount="{{ $pack->amount }}" data-duration="{{ $pack->duration_days }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Modifier
                                </button>
                                @endif
                                @if(auth()->user()->hasPermissionTo('packs.toggle'))
                                <button type="button" class="btn togglePackBtn {{ $pack->is_active ? 'btn-warning' : 'btn-success' }}" data-pack-id="{{ $pack->id }}">
                                    <i class="fa-solid fa-{{ $pack->is_active ? 'ban' : 'check' }}"></i> {{ $pack->is_active ? 'Désactiver' : 'Activer' }}
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fa-solid fa-inbox" style="font-size: 2rem; color: #D4AF37; margin-bottom: 1rem;"></i>
                            <p>Aucun pack créé. Cliquez sur "Nouveau Pack" pour commencer.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<!-- Create/Edit Pack Modal -->
<div class="modal fade" id="createPackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog form-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Créer un nouveau pack</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="packForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="packId" name="pack_id" value="">

                    <div class="mb-3">
                        <label class="form-label" for="packName">Nom du Pack</label>
                        <input type="text" class="form-control" id="packName" name="name" placeholder="Ex: Pack Premium" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="packAmount">Montant (MRU)</label>
                        <input type="number" class="form-control" id="packAmount" name="amount" placeholder="0.00" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-accent">
                        <i class="fa-solid fa-save"></i> <span id="submitBtnText">Créer</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const packForm = document.getElementById('packForm');
    const packIdInput = document.getElementById('packId');
    const modalTitle = document.getElementById('modalTitle');
    const submitBtnText = document.getElementById('submitBtnText');
    const createModal = new bootstrap.Modal(document.getElementById('createPackModal'));

    // Format currency
    formatCurrencies();

    // Edit pack button
    document.querySelectorAll('.editPackBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            const packId = this.dataset.packId;
            const name = this.dataset.name;
            const amount = this.dataset.amount;

            packIdInput.value = packId;
            document.getElementById('packName').value = name;
            document.getElementById('packAmount').value = amount;

            modalTitle.textContent = 'Modifier le pack';
            submitBtnText.textContent = 'Modifier';

            createModal.show();
        });
    });

    // Reset form on modal close
    document.getElementById('createPackModal').addEventListener('hidden.bs.modal', function() {
        packForm.reset();
        packIdInput.value = '';
        modalTitle.textContent = 'Créer un nouveau pack';
        submitBtnText.textContent = 'Créer';
    });

    // Form submission
    packForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const packId = packIdInput.value;
        const isEdit = !!packId;

        const formData = {
            name: document.getElementById('packName').value,
            amount: document.getElementById('packAmount').value,
        };

        // Add _method for PUT requests
        if (isEdit) {
            formData._method = 'PUT';
        }

        const url = isEdit
            ? `/packs/${packId}/update`
            : `/packs/store`;
        const method = 'POST'; // Always use POST, _method field handles the real method

        try {
            const response = await fetch(url, {
                method: method,
                body: JSON.stringify(formData),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-HTTP-Method-Override': isEdit ? 'PUT' : 'POST',
                    'Content-Type': 'application/json',
                }
            });

            const data = await response.json();

            if (data.success) {
                createModal.hide();
                location.reload();
            } else {
                alert('Erreur: ' + data.message);
            }
        } catch (error) {
            alert('Erreur réseau: ' + error.message);
        }
    });

    // Toggle pack status
    document.querySelectorAll('.togglePackBtn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const packId = this.dataset.packId;

            if (!confirm('Êtes-vous sûr?')) return;

            try {
                const response = await fetch(`/packs/${packId}/toggle`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });

                const data = await response.json();

                if (data.success) {
                    location.reload();
                } else {
                    alert('Erreur: ' + data.message);
                }
            } catch (error) {
                alert('Erreur réseau: ' + error.message);
            }
        });
    });

    function formatCurrencies() {
        document.querySelectorAll('.currency').forEach(el => {
            const value = parseFloat(el.textContent);
            if (!isNaN(value)) {
                el.textContent = value.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' MRU';
            }
        });
    }
});
</script>
@endpush

@endsection
