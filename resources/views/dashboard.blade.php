@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Tableau de bord</h3>

    <div class="row mt-3 g-3 mb-3">
        <div class="col-12 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 bg-primary text-white rounded-circle p-3">
                        <i class="fa fa-cash-register fa-lg"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Montant caisse aujourd'hui</div>
                        <div class="h5 mb-0 fw-bold">{{ number_format($todayTotal,2) }} MRU</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 bg-secondary text-white rounded-circle p-3">
                        <i class="fa fa-calendar-day fa-lg"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Montant caisse hier</div>
                        <div class="h5 mb-0 fw-bold">{{ number_format($yesterdayTotal,2) }} MRU</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 bg-success text-white rounded-circle p-3">
                        <i class="fa fa-hand-holding-medical fa-lg"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Services aujourd'hui</div>
                        <div class="h5 mb-0 fw-bold">{{ $servicesCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 bg-warning text-dark rounded-circle p-3">
                        <i class="fa fa-box-open fa-lg"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Produits vendus aujourd'hui</div>
                        <div class="h5 mb-0 fw-bold">{{ $productsCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if(isset($lowStock) && $lowStock->count())
        <div class="alert alert-warning mt-3">
            <strong>Alerte stock bas :</strong>
            <ul class="mb-0 mt-2">
                @foreach($lowStock as $p)
                    <li>{{ $p->nom }} — <span class="fw-bold">{{ $p->stock }}</span> en stock</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mt-4 p-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Ventes aujourd'hui</h5>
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
            <table class="table table-sm table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Mode</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($sales as $s)
                    <tr>
                        <td>{{ $s->id }}</td>
                        <td>{{ \Carbon\Carbon::parse($s->created_at)->format('d/m H:i') }}</td>
                        <td>{{ number_format($s->total,2) }} MRU</td>
                        @php
                            $method = $s->mode_paiement ?? ($s->payment_method ?? '-');
                            switch(strtolower($method)){
                                case 'cash': $badge = 'success'; break;
                                case 'bankili': $badge = 'primary'; break;
                                case 'masrivi': $badge = 'warning'; break;
                                default: $badge = 'secondary'; break;
                            }
                        @endphp
                        <td><span class="badge bg-{{ $badge }}">{{ ucfirst($method) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">Aucune vente aujourd'hui.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sales chart (under the table) -->
    <div class="card mt-3 p-3 mb-4">
        <div style="height:260px;">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    (function(){
        const labels = {!! json_encode($chartLabels ?? []) !!};
        const data = {!! json_encode($chartData ?? []) !!};
        const canvas = document.getElementById('salesChart');
        if(!canvas) return;
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 220);
        // golden gradient for better contrast with sidebar
        gradient.addColorStop(0, 'rgba(212,175,55,0.24)');
        gradient.addColorStop(1, 'rgba(212,175,55,0.02)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Ventes (MRU)',
                    data: data,
                    fill: true,
                    backgroundColor: gradient,
                    borderColor: '#D4AF37',
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#D4AF37',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { color: '#333' } },
                    x: { ticks: { color: '#333' } }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                const v = ctx.parsed.y || 0;
                                return 'Montant: ' + new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2 }).format(v) + ' MRU';
                            }
                        }
                    }
                }
            }
        });
    })();
</script>
@endpush
