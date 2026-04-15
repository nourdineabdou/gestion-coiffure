@extends('layouts.app')

@section('content')
<div class="container">
    @push('styles')
    <style>
        .pack-card {
            border: 2px solid rgba(212, 175, 55, 0.2);
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, transparent 100%);
        }
        .pack-card:hover {
            border-color: #D4AF37;
            box-shadow: 0 8px 24px rgba(212, 175, 55, 0.15);
            transform: translateY(-4px);
        }
        .pack-card.selected {
            border-color: #D4AF37;
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.15) 0%, rgba(212, 175, 55, 0.05) 100%);
            box-shadow: 0 12px 30px rgba(212, 175, 55, 0.25);
        }
        .pack-badge {
            display: inline-block;
            background: #D4AF37;
            color: #081018;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.875rem;
        }
        .pack-amount {
            font-size: 2rem;
            font-weight: 700;
            color: #D4AF37;
            margin: 1rem 0;
        }
        .pack-duration {
            color: #6c757d;
            font-size: 0.95rem;
        }
    </style>
    @endpush

    <div class="card card-pos p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Packs d'Abonnement</h4>
                <div class="small-muted">Sélectionnez un pack et créez une souscription</div>
            </div>
            <div>
                <a href="{{ route('packs.subscriptions') }}" class="btn btn-outline-light">
                    <i class="fa-solid fa-list"></i> Voir les Souscriptions
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <!-- Packs Display -->
            <div class="col-lg-8">
                <div class="row g-3 mb-4">
                    @foreach($packs ?? [] as $pack)
                    <div class="col-md-6">
                        <div class="pack-card p-4" data-pack-id="{{ $pack->id }}" data-pack-name="{{ $pack->name }}" data-pack-amount="{{ $pack->amount }}">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="mb-1">{{ $pack->name }}</h5>
                                    <span class="pack-badge">Pack</span>
                                </div>
                                <i class="fa-solid fa-check-circle" style="color: #D4AF37; display: none; font-size: 1.5rem;"></i>
                            </div>

                            <div class="pack-amount">{{ number_format($pack->amount, 2) }} MRU</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if(empty($packs) || count($packs) === 0)
                <div class="alert alert-info">
                    <i class="fa-solid fa-info-circle"></i> Aucun pack disponible pour le moment.
                </div>
                @endif
            </div>

            <!-- Subscription Form -->
            <div class="col-lg-4">
                <div class="card p-4 sticky-top" style="top: 20px;">
                    <h6 class="mb-4 fw-bold">Créer une Souscription</h6>

                    <form id="subscriptionForm" method="POST" action="{{ route('packs.subscribe') }}">
                        @csrf

                        <!-- Hidden pack selection -->
                        <input type="hidden" id="selectedPackId" name="pack_id" value="">

                        <!-- Pack Summary -->
                        <div class="mb-4 p-3" style="background: rgba(212, 175, 55, 0.05); border-radius: 8px; display: none;" id="packSummary">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small-muted">Pack sélectionné:</span>
                                <span class="fw-bold" id="summaryPackName">-</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small-muted">Montant:</span>
                                <span class="fw-bold currency" id="summaryPackAmount">0.00 MRU</span>
                            </div>
                        </div>

                        <!-- Customer Info -->
                        <div class="mb-3">
                            <label class="form-label" for="name">Nom et Prénom</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Ex: Mohamed Ahmed" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="phone">Numéro de Téléphone</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="Ex: +222 XX XX XX XX" required>
                            @error('phone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Dates de souscription -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label" for="start_date">Date Début</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required>
                                @error('start_date')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="end_date">Date Fin</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" required>
                                @error('end_date')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <label class="form-label">Mode de Paiement</label>
                            <div class="d-grid gap-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="mode_paiement" id="cash" value="cash" checked>
                                    <label class="form-check-label" for="cash">
                                        <i class="fa-solid fa-money-bill-wave"></i> Cash
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="mode_paiement" id="bankili" value="bankili">
                                    <label class="form-check-label" for="bankili">
                                        <i class="fa-solid fa-bank"></i> Bankili
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="mode_paiement" id="masrivi" value="masrivi">
                                    <label class="form-check-label" for="masrivi">
                                        <i class="fa-solid fa-building"></i> Masrivi
                                    </label>
                                </div>
                            </div>
                            @error('mode_paiement')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submitBtn" class="btn btn-accent btn-lg w-100" disabled>
                            <i class="fa-solid fa-check-circle"></i> Créer la Souscription
                        </button>
                    </form>

                    <div id="successMessage" class="alert alert-success mt-3" style="display: none;">
                        <i class="fa-solid fa-check-circle"></i>
                        <strong>Souscription créée avec succès!</strong>
                        <br>
                        <small id="successDetails"></small>
                    </div>

                    <div id="errorMessage" class="alert alert-danger mt-3" style="display: none;">
                        <i class="fa-solid fa-exclamation-circle"></i>
                        <span id="errorText"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const packCards = document.querySelectorAll('.pack-card');
    const selectedPackInput = document.getElementById('selectedPackId');
    const packSummary = document.getElementById('packSummary');
    const submitBtn = document.getElementById('submitBtn');
    const subscriptionForm = document.getElementById('subscriptionForm');
    const successMessage = document.getElementById('successMessage');
    const errorMessage = document.getElementById('errorMessage');

    // Pack selection
    packCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remove previous selection
            packCards.forEach(c => {
                c.classList.remove('selected');
                c.querySelector('i.fa-check-circle').style.display = 'none';
            });

            // Add selection to clicked card
            this.classList.add('selected');
            this.querySelector('i.fa-check-circle').style.display = 'block';

            // Update form
            const packId = this.dataset.packId;
            const packName = this.dataset.packName;
            const packAmount = this.dataset.packAmount;

            selectedPackInput.value = packId;
            document.getElementById('summaryPackName').textContent = packName;
            document.getElementById('summaryPackAmount').textContent = Number(packAmount).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' MRU';

            packSummary.style.display = 'block';
            submitBtn.disabled = false;
        });
    });

    // Form submission
    subscriptionForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        if (!selectedPackInput.value) {
            showError('Veuillez sélectionner un pack');
            return;
        }

        const formData = new FormData(this);
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> En cours...';

        try {
            const response = await fetch('{{ route("packs.subscribe") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            const data = await response.json();

            if (data.success) {
                successMessage.style.display = 'block';
                errorMessage.style.display = 'none';
                successMessage.querySelector('#successDetails').innerHTML = `
                    <strong>${data.subscription.name}</strong><br>
                    Numéro: ${data.subscription.phone}<br>
                    Montant: ${Number(data.sale.total).toLocaleString('fr-FR', {minimumFractionDigits: 2})} MRU<br>
                    Dates: ${new Date(data.subscription.start_date).toLocaleDateString('fr-FR')} au ${new Date(data.subscription.end_date).toLocaleDateString('fr-FR')}
                `;

                // Reset form
                setTimeout(() => {
                    subscriptionForm.reset();
                    selectedPackInput.value = '';
                    packCards.forEach(c => {
                        c.classList.remove('selected');
                        c.querySelector('i.fa-check-circle').style.display = 'none';
                    });
                    packSummary.style.display = 'none';
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa-solid fa-check-circle"></i> Créer la Souscription';
                }, 2000);
            } else {
                showError(data.message || 'Une erreur est survenue');
            }
        } catch (error) {
            showError('Erreur réseau: ' + error.message);
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-check-circle"></i> Créer la Souscription';
        }
    });

    function showError(message) {
        errorMessage.style.display = 'block';
        successMessage.style.display = 'none';
        document.getElementById('errorText').textContent = message;
    }
});
</script>
@endpush

@endsection
