@extends('layouts.app')
@section('title', 'Rendez-vous')

@push('styles')
<style>
@media print {
    body * { visibility: hidden; }
    #rdvReceiptPrintZone, #rdvReceiptPrintZone * { visibility: visible; }
    #rdvReceiptPrintZone {
        position: absolute; inset: 0;
        display: flex; justify-content: center; padding: 20px;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid px-3">

    {{-- ALERTE : RDV EN RETARD --}}
    @if($overdueAppointments->count())
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
        <i class="fa-solid fa-triangle-exclamation fs-5 mt-1 flex-shrink-0"></i>
        <div class="w-100">
            <strong>{{ $overdueAppointments->count() }} rendez-vous dépassé(s) sans paiement !</strong>
            <ul class="mb-0 mt-1 small">
                @foreach($overdueAppointments as $a)
                <li>
                    <strong>{{ $a->client_nom }}</strong>
                    @if($a->client_telephone) — <a href="tel:{{ $a->client_telephone }}" class="alert-link">{{ $a->client_telephone }}</a>@endif
                    — {{ $a->date->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($a->heure)->format('H:i') }}
                    — {{ $a->services->pluck('nom')->join(', ') ?: '—' }}
                </li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- ALERTE : RDV DANS MOINS D'1 HEURE --}}
    @if($soonAppointments->count())
    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
        <i class="fa-solid fa-clock fs-5 mt-1 flex-shrink-0"></i>
        <div class="w-100">
            <strong>{{ $soonAppointments->count() }} rendez-vous dans moins d'une heure !</strong>
            <ul class="mb-0 mt-1 small">
                @foreach($soonAppointments as $a)
                <li>
                    <strong>{{ $a->client_nom }}</strong>
                    @if($a->client_telephone) — <a href="tel:{{ $a->client_telephone }}" class="alert-link">{{ $a->client_telephone }}</a>@endif
                    — {{ \Carbon\Carbon::parse($a->heure)->format('H:i') }}
                    — {{ $a->services->pluck('nom')->join(', ') ?: '—' }}
                </li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-3">
        {{-- FORMULAIRE NOUVEAU RDV --}}
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3"><i class="fa-solid fa-calendar-plus me-2"></i>Nouveau rendez-vous</h5>
                <form action="{{ route('appointments.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Nom du client <span class="text-danger">*</span></label>
                        <input type="text" name="client_nom" class="form-control @error('client_nom') is-invalid @enderror"
                               value="{{ old('client_nom') }}" placeholder="Prénom Nom" required>
                        @error('client_nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="tel" name="client_telephone" class="form-control"
                               value="{{ old('client_telephone') }}" placeholder="+222 XX XX XX XX">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                               value="{{ old('date', now()->toDateString()) }}" required>
                        @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Heure <span class="text-danger">*</span></label>
                        <input type="time" name="heure" class="form-control @error('heure') is-invalid @enderror"
                               value="{{ old('heure') }}" required>
                        @error('heure')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Services <span class="text-danger">*</span></label>
                        <div class="border rounded p-2" style="max-height:180px;overflow-y:auto">
                            @forelse($services as $s)
                            <div class="form-check">
                                <input class="form-check-input service-check" type="checkbox"
                                       name="services[]" value="{{ $s->id }}" id="srv{{ $s->id }}"
                                       data-price="{{ $s->prix }}"
                                       {{ in_array($s->id, old('services', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="srv{{ $s->id }}">
                                    {{ $s->nom }}
                                    <span class="text-muted small">— {{ number_format($s->prix,2) }} MRU</span>
                                </label>
                            </div>
                            @empty
                            <p class="text-muted small mb-0">Aucun service disponible.</p>
                            @endforelse
                        </div>
                        @error('services')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Remise (MRU)</label>
                        <input type="number" name="remise" id="remiseInput" class="form-control"
                               value="{{ old('remise', 0) }}" min="0" step="0.01">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Note</label>
                        <textarea name="note" class="form-control" rows="2" placeholder="Remarques...">{{ old('note') }}</textarea>
                    </div>
                    <div class="bg-light rounded p-2 mb-3 d-flex justify-content-between">
                        <span class="fw-semibold">Total estimé :</span>
                        <span class="fw-bold" id="totalEstimate">0.00 MRU</span>
                    </div>
                    <button type="submit" class="btn btn-accent w-100">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>

        {{-- LISTE DES RDV --}}
        <div class="col-md-8">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3"><i class="fa-solid fa-calendar-days me-2"></i>Liste des rendez-vous</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date / Heure</th>
                                <th>Client</th>
                                <th>Services</th>
                                <th>Total</th>
                                <th>Statut</th>
                                <th>Paiement</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($appointments as $a)
                            @php
                                $isOver = $a->isOverdue();
                                $isSoon = $a->isSoon();
                                $isCancelled = $a->statut === 'annulé';
                                $isPaid = $a->statut_paiement === 'paye';
                            @endphp
                            <tr class="{{ $isOver ? 'table-danger' : ($isSoon ? 'table-warning' : ($isCancelled ? 'table-secondary' : '')) }}">
                                <td>
                                    <div class="fw-semibold">{{ $a->date->format('d/m/Y') }}</div>
                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($a->heure)->format('H:i') }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $a->client_nom }}</div>
                                    @if($a->client_telephone)
                                    <div class="small"><a href="tel:{{ $a->client_telephone }}">{{ $a->client_telephone }}</a></div>
                                    @endif
                                </td>
                                <td>
                                    @foreach($a->services as $s)
                                        <span class="badge bg-secondary">{{ $s->nom }}</span>
                                    @endforeach
                                </td>
                                <td class="text-nowrap">
                                    @if($a->remise > 0)
                                        <span class="text-muted text-decoration-line-through small">{{ number_format($a->totalBrut(),2) }}</span><br>
                                    @endif
                                    <span class="fw-bold">{{ number_format($a->totalNet(),2) }} MRU</span>
                                    @if($a->remise > 0)
                                        <span class="badge bg-success small">-{{ number_format($a->remise,2) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @php $statutColors = ['en_attente'=>'warning','confirmé'=>'info','terminé'=>'success','annulé'=>'secondary']; @endphp
                                    <span class="badge bg-{{ $statutColors[$a->statut] ?? 'secondary' }}">
                                        {{ ucfirst(str_replace('_',' ',$a->statut)) }}
                                    </span>
                                </td>
                                <td>
                                    @if($isPaid)
                                        <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>Payé</span>
                                    @elseif($isCancelled)
                                        <span class="badge bg-secondary">—</span>
                                    @else
                                        <span class="badge bg-danger">En attente</span>
                                    @endif
                                </td>
                                <td class="text-end" style="min-width:140px">
                                    @if($isPaid)
                                        {{-- Ré-imprimer le ticket --}}
                                        <a href="{{ route('appointments.ticket', $a) }}"
                                           class="btn btn-sm btn-outline-primary mb-1">
                                            <i class="fa-solid fa-print"></i> Ticket
                                        </a>
                                    @elseif(!$isCancelled)
                                        {{-- Payer --}}
                                        <button type="button" class="btn btn-sm btn-success mb-1"
                                                data-bs-toggle="modal" data-bs-target="#payModal{{ $a->id }}">
                                            <i class="fa-solid fa-money-bill-wave"></i> Payer
                                        </button>
                                        {{-- Annuler --}}
                                        <form action="{{ route('appointments.cancel', $a) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Annuler ce rendez-vous ?')">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-warning mb-1">
                                                <i class="fa-solid fa-ban"></i> Annuler
                                            </button>
                                        </form>
                                    @endif

                                    @if($isCancelled || $isPaid)
                                        {{-- Supprimer uniquement si annulé ou payé --}}
                                        <form action="{{ route('appointments.destroy', $a) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Supprimer définitivement ce rendez-vous ?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger mb-1">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>

                            {{-- MODAL PAIEMENT --}}
                            @if(!$isPaid && !$isCancelled)
                            <div class="modal fade" id="payModal{{ $a->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('appointments.pay', $a) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="fa-solid fa-money-bill-wave me-2 text-success"></i>
                                                    Paiement — {{ $a->client_nom }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-1 small text-muted">
                                                    RDV : {{ $a->date->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($a->heure)->format('H:i') }}
                                                </p>
                                                <div class="bg-light rounded p-2 mb-3">
                                                    @foreach($a->services as $s)
                                                    <div class="d-flex justify-content-between small">
                                                        <span>{{ $s->nom }}</span>
                                                        <span>{{ number_format($s->prix,2) }} MRU</span>
                                                    </div>
                                                    @endforeach
                                                    <hr class="my-1">
                                                    <div class="d-flex justify-content-between fw-bold">
                                                        <span>Sous-total</span>
                                                        <span>{{ number_format($a->totalBrut(),2) }} MRU</span>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Remise (MRU)</label>
                                                    <input type="number" name="remise" class="form-control pay-remise"
                                                           value="{{ $a->remise }}" min="0" step="0.01"
                                                           data-brut="{{ $a->totalBrut() }}">
                                                    <div class="d-flex justify-content-between mt-1 small fw-bold text-success">
                                                        <span>Total à payer :</span>
                                                        <span class="pay-total">{{ number_format($a->totalNet(),2) }} MRU</span>
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-semibold">Mode de paiement <span class="text-danger">*</span></label>
                                                    <div class="d-flex gap-3">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="mode_paiement"
                                                                   id="mp_cash_{{ $a->id }}" value="cash" checked>
                                                            <label class="form-check-label" for="mp_cash_{{ $a->id }}">
                                                                <i class="fa-solid fa-money-bill-wave"></i> Cash
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="mode_paiement"
                                                                   id="mp_bankili_{{ $a->id }}" value="bankili">
                                                            <label class="form-check-label" for="mp_bankili_{{ $a->id }}">
                                                                <i class="fa-solid fa-bank"></i> Bankili
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="mode_paiement"
                                                                   id="mp_masrivi_{{ $a->id }}" value="masrivi">
                                                            <label class="form-check-label" for="mp_masrivi_{{ $a->id }}">
                                                                Masrivi
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fa-solid fa-check me-1"></i> Confirmer & imprimer ticket
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Aucun rendez-vous.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2 px-1">
                    <div class="text-muted small">
                        {{ $appointments->firstItem() ?? 0 }}–{{ $appointments->lastItem() ?? 0 }}
                        sur {{ $appointments->total() }} rendez-vous
                    </div>
                    {{ $appointments->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ==================== MODAL TICKET RDV (même principe ESC/POS que le POS) ==================== --}}
@if(session('rdv_receipt'))
@php
    $r = session('rdv_receipt');
    $companyName    = config('app.name', 'Maison Kalia');
    $companyPhone   = config('app.phone', '31131211');
    $companyAddress = config('app.address', 'TVZ RUE GDRON CHARA');
    $companyLogo    = asset('logo-ticket.png');
    $companyData    = ['name'=>$companyName,'phone'=>$companyPhone,'address'=>$companyAddress,'logo'=>$companyLogo];
@endphp
<div class="modal fade" id="rdvReceiptModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-receipt me-2"></i>Ticket Rendez-vous</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"
                 id="rdvReceiptContent"
                 data-receipt='@json($r)'
                 data-company='@json($companyData)'>
                <div class="text-center mb-2">
                    <img src="{{ $companyLogo }}" alt="Logo" style="max-height:60px;" onerror="this.style.display='none'">
                    <div class="fw-semibold">{{ $companyName }}</div>
                    <div class="small text-muted">Tél : {{ $companyPhone }}</div>
                    <div class="small text-muted">{{ $companyAddress }}</div>
                </div>
                <div class="small">N° RDV : <strong>#{{ str_pad($r['rdv_id'],6,'0',STR_PAD_LEFT) }}</strong></div>
                <div class="small">N° Vente : <strong>#{{ $r['sale_id'] ?? '—' }}</strong></div>
                <div class="small">Émis le : <strong>{{ $r['date'] }}</strong></div>
                <div class="small">Date RDV : <strong>{{ $r['rdv_date'] }}</strong></div>
                <hr class="my-2">
                <div class="small">Client : <strong>{{ $r['client_nom'] }}</strong></div>
                @if(!empty($r['client_telephone']))
                <div class="small">Tél : <strong>{{ $r['client_telephone'] }}</strong></div>
                @endif
                <div class="small">Paiement : <strong>{{ strtoupper($r['mode_paiement'] ?? 'cash') }}</strong></div>
                <hr class="my-2">
                <div class="small fw-semibold mb-1">Services :</div>
                @foreach($r['services'] as $s)
                <div class="d-flex justify-content-between small">
                    <span>{{ $s['name'] }}</span>
                    <span>{{ number_format($s['prix'],2) }} MRU</span>
                </div>
                @endforeach
                <hr class="my-2">
                <div class="d-flex justify-content-between small">
                    <span>Sous-total</span><span>{{ number_format($r['total_brut'],2) }} MRU</span>
                </div>
                @if($r['remise'] > 0)
                <div class="d-flex justify-content-between small text-success">
                    <span>Remise</span><span>- {{ number_format($r['remise'],2) }} MRU</span>
                </div>
                @endif
                <div class="d-flex justify-content-between fw-bold">
                    <span>TOTAL</span><span>{{ number_format($r['total'],2) }} MRU</span>
                </div>
                <hr class="my-2">
                <div class="text-center small text-muted">✓ PAYÉ — Merci pour votre visite !</div>
            </div>
            <div class="modal-footer d-flex flex-wrap gap-2 align-items-center">
                <span id="rdvBtPrinterStatus" class="badge text-bg-secondary me-auto">Imprimante: non connectee</span>
                <button type="button" id="rdvConnectBtPrinterBtn" class="btn btn-outline-dark btn-sm">Scanner imprimante</button>
                <button type="button" id="rdvPrintReceiptBtn" class="btn btn-success btn-sm">Imprimer ticket</button>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
(function(){
    // Calcul total estimé dans le formulaire de création
    function updateTotal(){
        let total = 0;
        document.querySelectorAll('.service-check:checked').forEach(function(el){
            total += parseFloat(el.dataset.price || 0);
        });
        const remise = parseFloat(document.getElementById('remiseInput').value || 0);
        document.getElementById('totalEstimate').textContent =
            Math.max(0, total - remise).toFixed(2) + ' MRU';
    }
    document.querySelectorAll('.service-check').forEach(el => el.addEventListener('change', updateTotal));
    const remiseInput = document.getElementById('remiseInput');
    if (remiseInput) remiseInput.addEventListener('input', updateTotal);
    updateTotal();

    // Calcul total dans les modaux de paiement
    document.querySelectorAll('.pay-remise').forEach(function(input){
        input.addEventListener('input', function(){
            const brut = parseFloat(this.dataset.brut || 0);
            const remise = parseFloat(this.value || 0);
            const net = Math.max(0, brut - remise);
            const totalEl = this.closest('.modal-body').querySelector('.pay-total');
            if (totalEl) totalEl.textContent = net.toFixed(2) + ' MRU';
        });
    });
})();
</script>

@if(session('rdv_receipt'))
<script>
document.addEventListener('DOMContentLoaded', function(){
    var receiptContent = document.getElementById('rdvReceiptContent');
    var printerStatus  = document.getElementById('rdvBtPrinterStatus');
    var connectBtn     = document.getElementById('rdvConnectBtPrinterBtn');
    var printBtn       = document.getElementById('rdvPrintReceiptBtn');

    var state = { printing: false };
    var btChar = null;

    function setStatus(msg, type){
        if(!printerStatus) return;
        var cls = 'text-bg-secondary';
        if(type==='success') cls='text-bg-success';
        else if(type==='error') cls='text-bg-danger';
        else if(type==='warn')  cls='text-bg-warning';
        printerStatus.className = 'badge me-auto ' + cls;
        printerStatus.textContent = msg;
    }

    function getReceiptData(){
        try{ return JSON.parse((receiptContent&&receiptContent.dataset.receipt)||'{}'); }catch(e){ return {}; }
    }
    function getCompanyData(){
        try{ return JSON.parse((receiptContent&&receiptContent.dataset.company)||'{}'); }catch(e){ return {}; }
    }
    function formatMoney(v){ var n=Number(v||0); return isNaN(n)?'0.00':n.toFixed(2); }
    function toAscii(s){
        return String(s||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^\x20-\x7E]/g,'?');
    }

    async function buildLogoBytes(logoUrl){
        return new Promise(function(resolve){
            var img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function(){
                var maxW = 200;
                var scale = Math.min(1, maxW / img.width);
                var w = Math.floor(img.width * scale);
                var h = Math.floor(img.height * scale);
                var bytesPerRow = Math.ceil(w / 8);
                var printW = bytesPerRow * 8;
                var canvas = document.createElement('canvas');
                canvas.width = printW; canvas.height = h;
                var ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, printW, h);
                ctx.drawImage(img, 0, 0, w, h);
                var px = ctx.getImageData(0, 0, printW, h).data;
                var imgBytes = [];
                for(var y=0; y<h; y++){
                    for(var bx=0; bx<bytesPerRow; bx++){
                        var b=0;
                        for(var bit=0; bit<8; bit++){
                            var x=bx*8+bit;
                            var i4=(y*printW+x)*4;
                            var lum=0.299*px[i4]+0.587*px[i4+1]+0.114*px[i4+2];
                            if(lum<128) b|=(0x80>>bit);
                        }
                        imgBytes.push(b);
                    }
                }
                var cmd=[0x1B,0x61,0x01,0x1D,0x76,0x30,0x00,
                         bytesPerRow&0xFF,(bytesPerRow>>8)&0xFF,
                         h&0xFF,(h>>8)&0xFF];
                resolve(new Uint8Array(cmd.concat(imgBytes).concat([0x0A,0x0A])));
            };
            img.onerror = function(){ resolve(null); };
            img.src = logoUrl;
        });
    }

    function buildTicketText(r){
        var c   = getCompanyData();
        var name    = toAscii(String(c.name||'Maison Kalia').toUpperCase()).substring(0,32);
        var phone   = String(c.phone||'31131211');
        var address = toAscii(String(c.address||'TVZ RUE GDRON CHARA')).substring(0,32);
        var sep = '--------------------------------\r\n';
        var t = '\x1B\x40';           // reset
        t += '\x1B\x61\x01';         // centre
        t += name + '\r\n';
        t += 'Tel: ' + phone + '\r\n';
        t += address + '\r\n';
        t += '\x1B\x61\x00';         // gauche
        t += sep;
        t += 'RDV    : #' + String(r.rdv_id||'').padStart(6,'0') + '\r\n';
        t += 'Vente  : #' + (r.sale_id||'') + '\r\n';
        t += 'Emis   : ' + (r.date||'') + '\r\n';
        t += 'RDV le : ' + (r.rdv_date||'') + '\r\n';
        t += sep;
        t += 'Client : ' + toAscii(String(r.client_nom||'')).substring(0,24) + '\r\n';
        if(r.client_telephone){
            t += 'Tel    : ' + String(r.client_telephone) + '\r\n';
        }
        t += 'Paiemt : ' + String(r.mode_paiement||'CASH').toUpperCase() + '\r\n';
        t += sep;
        t += 'SERVICES\r\n';
        (r.services||[]).forEach(function(it){
            var prix = Number(it.prix||it.price||0);
            t += toAscii(String(it.name||'')).substring(0,30)+'\r\n';
            t += '  1 x '+formatMoney(prix)+' = '+formatMoney(prix)+' MRU\r\n';
        });
        t += sep;
        if(Number(r.remise||0) > 0){
            t += 'Sous-total : '+formatMoney(r.total_brut)+' MRU\r\n';
            t += 'Remise     : -'+formatMoney(r.remise)+' MRU\r\n';
        }
        t += 'TOTAL : '+formatMoney(r.total)+' MRU\r\n';
        t += sep;
        t += '\x1B\x61\x01';
        t += 'PAYE\r\n';
        t += 'Merci de votre visite\r\n';
        t += name + '\r\n';
        t += '\x1B\x61\x00';
        t += 'Tel: '+phone+'\r\n';
        t += '\r\n\r\n\r\n\r\n';
        return t;
    }

    var BLE_SERVICES = [
        '000018f0-0000-1000-8000-00805f9b34fb',
        'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
        '49535343-fe7d-4ae5-8fa9-9fafd205e455',
        '6e400001-b5a3-f393-e0a9-e50e24dcca9e',
    ];

    async function bleConnect(){
        if(!navigator.bluetooth){
            setStatus('Bluetooth non supporte (Chrome)', 'error');
            return false;
        }
        try{
            setStatus('Scan Bluetooth...', 'warn');
            var device = await navigator.bluetooth.requestDevice({
                acceptAllDevices: true,
                optionalServices: BLE_SERVICES
            });
            setStatus('Connexion GATT...', 'warn');
            var server = await device.gatt.connect();
            var found = null;
            for(var si=0; si<BLE_SERVICES.length; si++){
                try{
                    var svc = await server.getPrimaryService(BLE_SERVICES[si]);
                    var chars = await svc.getCharacteristics();
                    for(var ci=0; ci<chars.length; ci++){
                        var ch = chars[ci];
                        if(ch.properties.write || ch.properties.writeWithoutResponse){ found=ch; break; }
                    }
                    if(found) break;
                }catch(e){}
            }
            if(!found){
                try{
                    var allSvcs = await server.getPrimaryServices();
                    for(var i=0; i<allSvcs.length; i++){
                        var chs = await allSvcs[i].getCharacteristics();
                        for(var j=0; j<chs.length; j++){
                            if(chs[j].properties.write || chs[j].properties.writeWithoutResponse){ found=chs[j]; break; }
                        }
                        if(found) break;
                    }
                }catch(e){}
            }
            if(!found){ setStatus('Caracteristique BLE introuvable', 'error'); return false; }
            btChar = found;
            device.addEventListener('gattserverdisconnected', function(){
                btChar = null;
                setStatus('Deconnecte — reconnectez', 'warn');
                if(connectBtn) connectBtn.textContent = 'Scanner imprimante';
            });
            setStatus('Connecte: '+(device.name||'Imprimante').substring(0,18), 'success');
            if(connectBtn) connectBtn.textContent = 'Changer imprimante';
            return true;
        }catch(e){
            if(e.name==='NotFoundError'){ setStatus('Selection annulee', 'warn'); }
            else { setStatus('BLE: '+(e.message||'erreur').substring(0,28), 'error'); }
            return false;
        }
    }

    async function bleSend(bytes){
        var CHUNK = 20;
        for(var i=0; i<bytes.length; i+=CHUNK){
            var chunk = bytes.slice(i, i+CHUNK);
            if(btChar.properties.writeWithoutResponse && btChar.writeValueWithoutResponse){
                await btChar.writeValueWithoutResponse(chunk);
            } else {
                await btChar.writeValue(chunk);
            }
            await new Promise(function(r){ setTimeout(r,30); });
        }
    }

    async function doPrint(){
        if(state.printing) return;
        state.printing = true;
        setStatus('Impression...', 'warn');
        try{
            if(!btChar){
                var ok = await bleConnect();
                if(!ok){ state.printing=false; return; }
            }
            var r = getReceiptData();
            var c = getCompanyData();
            if(c.logo){
                try{
                    var logoBytes = await buildLogoBytes(c.logo);
                    if(logoBytes) await bleSend(logoBytes);
                }catch(e){}
            }
            var text  = buildTicketText(r);
            var bytes = new TextEncoder().encode(text);
            await bleSend(bytes);
            setStatus('Ticket envoye !', 'success');
        }catch(e){
            btChar = null;
            setStatus('Echec: '+(e&&e.message?e.message.substring(0,28):String(e)), 'error');
        }finally{
            state.printing = false;
        }
    }

    if(connectBtn){ connectBtn.addEventListener('click', function(){ bleConnect(); }); }
    if(printBtn){ printBtn.addEventListener('click', function(){ doPrint(); }); }

    var modalEl = document.getElementById('rdvReceiptModal');
    if(modalEl){
        try{ new bootstrap.Modal(modalEl,{}).show(); }catch(e){}
    }
    setStatus('Cliquez Scanner imprimante', 'warn');
});
</script>
@endif
@endpush
@endsection


@section('content')
<div class="container-fluid px-3">

    {{-- ALERTE : RDV EN RETARD --}}
    @if($overdueAppointments->count())
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
        <i class="fa-solid fa-triangle-exclamation fs-5 mt-1 flex-shrink-0"></i>
        <div class="w-100">
            <strong>{{ $overdueAppointments->count() }} rendez-vous dépassé(s) sans paiement !</strong>
            <ul class="mb-0 mt-1 small">
                @foreach($overdueAppointments as $a)
                <li>
                    <strong>{{ $a->client_nom }}</strong>
                    @if($a->client_telephone) — <a href="tel:{{ $a->client_telephone }}" class="alert-link">{{ $a->client_telephone }}</a>@endif
                    — {{ $a->date->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($a->heure)->format('H:i') }}
                    — {{ $a->services->pluck('nom')->join(', ') ?: '—' }}
                </li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- ALERTE : RDV DANS MOINS D'1 HEURE --}}
    @if($soonAppointments->count())
    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
        <i class="fa-solid fa-clock fs-5 mt-1 flex-shrink-0"></i>
        <div class="w-100">
            <strong>{{ $soonAppointments->count() }} rendez-vous dans moins d'une heure !</strong>
            <ul class="mb-0 mt-1 small">
                @foreach($soonAppointments as $a)
                <li>
                    <strong>{{ $a->client_nom }}</strong>
                    @if($a->client_telephone) — <a href="tel:{{ $a->client_telephone }}" class="alert-link">{{ $a->client_telephone }}</a>@endif
                    — {{ \Carbon\Carbon::parse($a->heure)->format('H:i') }}
                    — {{ $a->services->pluck('nom')->join(', ') ?: '—' }}
                </li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-3">
        {{-- FORMULAIRE NOUVEAU RDV --}}
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3"><i class="fa-solid fa-calendar-plus me-2"></i>Nouveau rendez-vous</h5>
                <form action="{{ route('appointments.store') }}" method="POST" id="rdvForm">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Nom du client <span class="text-danger">*</span></label>
                        <input type="text" name="client_nom" class="form-control @error('client_nom') is-invalid @enderror"
                               value="{{ old('client_nom') }}" placeholder="Prénom Nom" required>
                        @error('client_nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="tel" name="client_telephone" class="form-control"
                               value="{{ old('client_telephone') }}" placeholder="+222 XX XX XX XX">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                               value="{{ old('date', now()->toDateString()) }}" required>
                        @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Heure <span class="text-danger">*</span></label>
                        <input type="time" name="heure" class="form-control @error('heure') is-invalid @enderror"
                               value="{{ old('heure') }}" required>
                        @error('heure')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Services <span class="text-danger">*</span></label>
                        <div class="border rounded p-2" style="max-height:180px;overflow-y:auto">
                            @forelse($services as $s)
                            <div class="form-check">
                                <input class="form-check-input service-check" type="checkbox"
                                       name="services[]" value="{{ $s->id }}" id="srv{{ $s->id }}"
                                       data-price="{{ $s->prix }}"
                                       {{ in_array($s->id, old('services', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="srv{{ $s->id }}">
                                    {{ $s->nom }}
                                    <span class="text-muted small">— {{ number_format($s->prix,2) }} MRU</span>
                                </label>
                            </div>
                            @empty
                            <p class="text-muted small mb-0">Aucun service disponible.</p>
                            @endforelse
                        </div>
                        @error('services')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Remise (MRU)</label>
                        <input type="number" name="remise" id="remiseInput" class="form-control"
                               value="{{ old('remise', 0) }}" min="0" step="0.01">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Note</label>
                        <textarea name="note" class="form-control" rows="2" placeholder="Remarques...">{{ old('note') }}</textarea>
                    </div>
                    <div class="bg-light rounded p-2 mb-3 d-flex justify-content-between">
                        <span class="fw-semibold">Total estimé :</span>
                        <span class="fw-bold" id="totalEstimate">0.00 MRU</span>
                    </div>
                    <button type="submit" class="btn btn-accent w-100">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>

        {{-- LISTE DES RDV --}}
        <div class="col-md-8">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3"><i class="fa-solid fa-calendar-days me-2"></i>Liste des rendez-vous</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date / Heure</th>
                                <th>Client</th>
                                <th>Services</th>
                                <th>Total</th>
                                <th>Statut</th>
                                <th>Paiement</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($appointments as $a)
                            @php
                                $isOver = $a->isOverdue();
                                $isSoon = $a->isSoon();
                            @endphp
                            <tr class="{{ $isOver ? 'table-danger' : ($isSoon ? 'table-warning' : '') }}">
                                <td>
                                    <div class="fw-semibold">{{ $a->date->format('d/m/Y') }}</div>
                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($a->heure)->format('H:i') }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $a->client_nom }}</div>
                                    @if($a->client_telephone)
                                    <div class="small"><a href="tel:{{ $a->client_telephone }}">{{ $a->client_telephone }}</a></div>
                                    @endif
                                </td>
                                <td>
                                    @foreach($a->services as $s)
                                        <span class="badge bg-secondary">{{ $s->nom }}</span>
                                    @endforeach
                                </td>
                                <td class="text-nowrap">
                                    @if($a->remise > 0)
                                        <span class="text-muted text-decoration-line-through small">{{ number_format($a->totalBrut(),2) }}</span><br>
                                    @endif
                                    <span class="fw-bold">{{ number_format($a->totalNet(),2) }} MRU</span>
                                    @if($a->remise > 0)
                                        <span class="badge bg-success small">-{{ number_format($a->remise,2) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @php $statutColors = ['en_attente'=>'warning','confirmé'=>'info','terminé'=>'success','annulé'=>'secondary']; @endphp
                                    <span class="badge bg-{{ $statutColors[$a->statut] ?? 'secondary' }}">
                                        {{ ucfirst(str_replace('_',' ',$a->statut)) }}
                                    </span>
                                </td>
                                <td>
                                    @if($a->statut_paiement === 'paye')
                                        <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>Payé</span>
                                    @else
                                        <span class="badge bg-danger">En attente</span>
                                    @endif
                                </td>
                                <td class="text-end" style="min-width:130px">
                                    @if($a->statut_paiement !== 'paye')
                                    {{-- Bouton Payer --}}
                                    <button type="button" class="btn btn-sm btn-success mb-1"
                                            data-bs-toggle="modal" data-bs-target="#payModal{{ $a->id }}">
                                        <i class="fa-solid fa-money-bill-wave"></i> Payer
                                    </button>
                                    @else
                                    <a href="{{ route('appointments.ticket', $a) }}" class="btn btn-sm btn-outline-primary mb-1" target="_blank">
                                        <i class="fa-solid fa-print"></i> Ticket
                                    </a>
                                    @endif
                                    <form action="{{ route('appointments.destroy', $a) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Supprimer ce rendez-vous ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger mb-1">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            {{-- MODAL PAIEMENT --}}
                            <div class="modal fade" id="payModal{{ $a->id }}" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <form action="{{ route('appointments.pay', $a) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Paiement — {{ $a->client_nom }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-1 small">Services : <strong>{{ $a->services->pluck('nom')->join(', ') }}</strong></p>
                                                <p class="mb-2 small">Total brut : <strong>{{ number_format($a->totalBrut(),2) }} MRU</strong></p>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Remise (MRU)</label>
                                                    <input type="number" name="remise" class="form-control"
                                                           value="{{ $a->remise }}" min="0" step="0.01">
                                                </div>
                                                <div class="alert alert-info py-2 small">
                                                    Un ticket sera généré après paiement.
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fa-solid fa-check"></i> Confirmer paiement
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Aucun rendez-vous.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2 px-1">
                    <div class="text-muted small">
                        {{ $appointments->firstItem() ?? 0 }}–{{ $appointments->lastItem() ?? 0 }}
                        sur {{ $appointments->total() }} rendez-vous
                    </div>
                    {{ $appointments->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function(){
    function updateTotal(){
        let total = 0;
        document.querySelectorAll('.service-check:checked').forEach(function(el){
            total += parseFloat(el.dataset.price || 0);
        });
        const remise = parseFloat(document.getElementById('remiseInput').value || 0);
        const net = Math.max(0, total - remise);
        document.getElementById('totalEstimate').textContent = net.toFixed(2) + ' MRU';
    }
    document.querySelectorAll('.service-check').forEach(el => el.addEventListener('change', updateTotal));
    document.getElementById('remiseInput').addEventListener('input', updateTotal);
    updateTotal();
})();
</script>
@endpush
@endsection
