@extends('layouts.app')

@section('content')
<div class="container">
    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    <style>
        .product-card { cursor: pointer; border: 1px solid rgba(0,0,0,0.06); transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease; border-radius:8px; overflow:hidden }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(2,6,23,0.06); }
        .product-card.selected { border-color: #D4AF37 !important; box-shadow: 0 12px 30px rgba(212,175,55,0.18); transform: translateY(-6px) scale(1.02); }
        .product-card .selected-badge { position:absolute; right:8px; top:8px; background:#D4AF37; color:#081018; border-radius:8px; padding:4px 6px; font-weight:700; display:none }
        .product-card.selected .selected-badge { display:block }
        .product-card .card-body { position:relative; padding:0.5rem 0.6rem }
        .product-card img { width:100%; height:100%; display:block }
    </style>
    <div class="card card-pos p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0">Point de Vente</h4>
                <div class="small-muted">Créez une vente, décrémentez le stock et marquez les rendez-vous payés</div>
            </div>
            <div class="d-flex align-items-center">
                <div class="me-3 text-end">
                    <div class="small-muted">Panier</div>
                    <div class="fs-5 fw-bold"><span id="cartCount">0</span> article(s)</div>
                </div>
                <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartCanvas" aria-controls="cartCanvas">
                    <i class="fa-solid fa-cart-shopping"></i>
                </button>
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
        <form id="posForm" method="POST" action="{{ route('sales.store') }}">
            @csrf
            <div class="row mb-3">
                <div class="col-lg-6">
                    <div class="card p-3 mb-3">
                        <h6 class="mb-3">Récapitulatif</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="small-muted">Total Produits</div>
                            <div class="currency" id="totalProducts">0.00 MRU</div>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <div class="small-muted">Total Services</div>
                            <div class="currency" id="totalServices">0.00 MRU</div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small-muted">Total Général</div>
                                <div class="small-muted">(Produits + Services)</div>
                            </div>
                            <div class="fs-4 fw-bold currency" id="grandTotal">0.00 MRU</div>
                        </div>

                        <div class="mt-3 mb-3">
                            <label class="form-label fw-bold">Mode de Paiement</label>
                            <div class="d-grid gap-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="mode_paiement" id="posCash" value="cash" checked required>
                                    <label class="form-check-label" for="posCash">
                                        <i class="fa-solid fa-money-bill-wave"></i> Cash
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="mode_paiement" id="posBankili" value="bankili" required>
                                    <label class="form-check-label" for="posBankili">
                                        <i class="fa-solid fa-bank"></i> Bankili
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="mode_paiement" id="posMasrivi" value="masrivi" required>
                                    <label class="form-check-label" for="posMasrivi">
                                        <i class="fa-solid fa-building"></i> Masrivi
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-grid">
                            <button type="submit" id="saveSaleBtn" class="btn btn-accent btn-lg">Enregistrer la vente</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold">Services </h6>
                            <div class="small-muted">Marquez les rendez-vous comme payés</div>
                        </div>

                        <div class="row g-2 align-items-end mb-2">
                            <div class="col-12">
                                <label class="form-label">Service</label>
                                <select id="serviceSelect" class="form-select select2">
                                    <option value="">-- Choisir un service --</option>
                                    @foreach($services ?? [] as $service)
                                        <option value="{{ $service->id }}" data-name="{{ $service->nom }}" data-prix="{{ $service->prix }}">{{ $service->nom }} — {{ number_format($service->prix,2) }} MRU</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 mt-2">
                                <div class="d-flex gap-2">
                                    <input id="serviceQty" type="number" class="form-control" min="1" value="1" style="width:100px">
                                    <button id="addServiceBtn" class="btn btn-primary">Ajouter</button>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="small-muted mt-2">Aperçu (service): <strong id="servicePreview">0.00 MRU</strong></div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm" id="servicesTable">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Prix</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card p-4 mb-3" style="min-height:600px;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold">Produits</h6>
                            <div class="small-muted">Le stock sera décrémenté côté serveur</div>
                        </div>

                        <div class="row g-2 align-items-end mb-2">
                            <div class="col-12">
                                <label class="form-label">Produits (cliquez pour ajouter)</label>
                                <div class="mb-2">
                                    <input id="productSearch" class="form-control" placeholder="Rechercher un produit (nom, référence)..." />
                                </div>
                                <div class="mb-2">
                                    <div class="d-flex flex-row flex-wrap gap-2" id="quickProducts">
                                        @foreach($products->take(8) ?? [] as $p)
                                            @php
                                                $img = !empty($p->image) ? asset('storage/'.$p->image) : ( !empty($p->photo) ? asset('storage/'.$p->photo) : asset('images/default-product.svg') );
                                            @endphp
                                            <div class="quick-p" data-id="{{ $p->id }}" data-name="{{ $p->nom }}" data-prix="{{ $p->prix }}" data-stock="{{ $p->stock }}">
                                                <img src="{{ $img }}" alt="{{ $p->nom }}" style="width:72px;height:72px;object-fit:cover;border-radius:8px;border:1px solid #eee">
                                                <div style="font-size:12px;max-width:72px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $p->nom }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div id="productGrid" class="row g-3">
                                    @foreach($products ?? [] as $product)
                                        @php
                                            $img = null;
                                            if(!empty($product->image)) $img = asset('storage/'.$product->image);
                                            else if(!empty($product->photo)) $img = asset('storage/'.$product->photo);
                                            else $img = asset('images/default-product.svg');
                                        @endphp
                                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                            <div class="card product-card" role="button" tabindex="0"
                                                 data-id="{{ $product->id }}"
                                                 data-name="{{ $product->nom }}"
                                                 data-prix="{{ $product->prix }}"
                                                 data-stock="{{ $product->stock }}"
                                                 data-image="{{ $img }}">
                                                <div style="height:110px; display:flex; align-items:center; justify-content:center; overflow:hidden; background:linear-gradient(180deg,#fff,#f8fafc);">
                                                    <img src="{{ $img }}" alt="{{ $product->nom }}" style="max-width:100%; max-height:100%; object-fit:cover;">
                                                </div>
                                                <div class="card-body p-3 small">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="fw-bold text-truncate" style="max-width:180px">{{ $product->nom }}</div>
                                                        <div class="text-end text-muted">{{ number_format($product->prix,2) }} MRU</div>
                                                    </div>
                                                    <div class="small-muted mt-1">Stock: {{ $product->stock }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div id="productPager" class="d-flex justify-content-center align-items-center gap-2 mt-2"></div>
                            </div>

                            <div class="row g-2 align-items-end mb-2">
                                <div class="col-3">
                                    <label class="form-label">Quantité</label>
                                    <input id="productQty" type="number" class="form-control" min="1" value="1">
                                </div>
                                <div class="col-3 d-grid">
                                    <button id="addProductBtn" class="btn btn-accent">Ajouter (depuis sélection)</button>
                                </div>
                                <div class="col-12">
                                  <div class="small-muted mt-2">Aperçu (produit): <strong id="productPreview">0.00 MRU</strong></div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm" id="productsTable">
                                    <thead>
                                        <tr>
                                            <th>Nom</th>
                                            <th>Prix</th>
                                            <th>Qté</th>
                                            <th>Sous-total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </form>
                </div>

<!-- Toast container -->
<div aria-live="polite" aria-atomic="true" class="position-relative">
    <div id="posToasts" class="position-fixed top-0 end-0 p-3" style="z-index: 1080;"></div>
</div>

<!-- Offcanvas quick cart (optional) -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="cartCanvas" aria-labelledby="cartCanvasLabel">
    <div class="offcanvas-header">
        <h5 id="cartCanvasLabel">Panier</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
                <div id="cartSummary">
            <p class="small-muted">Articles ajoutés (temporaires)</p>
            <div id="cartItems"></div>
            <div class="mt-3">
                <div class="d-flex justify-content-between"><strong>Total</strong><strong id="cartTotal">0.00 MRU</strong></div>
            </div>
        </div>
    </div>
</div>

    @if(session('receipt'))
            @php $r = session('receipt'); @endphp
            <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="receiptModalLabel">Reçu de vente</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                          <div class="modal-body" id="receiptContent" data-receipt='@json($r)'>
                                <div class="text-center mb-2">
                                <img src="/images/maiosonklalia.png" alt="Logo" style="max-height:60px;" />
                                <div class="small-muted">Maison Klalia 2</div>
                            </div>
                            <div class="small-muted">N° Vente: <strong>{{ $r['sale_id'] }}</strong></div>
                            <div class="small-muted">Date: <strong>{{ $r['date'] }}</strong></div>
                            <hr>
                            @if(!empty($r['products']))
                                    <div class="mb-2"><strong>Produits</strong></div>
                                    <table class="table table-sm">
                                        <tbody>
                                        @foreach($r['products'] as $it)
                                            <tr>
                                                <td>{{ $it['name'] }}</td>
                                                <td class="text-end">{{ $it['qty'] }} x {{ number_format($it['prix'] ?? ($it['price'] ?? 0),2) }}</td>
                                                <td class="text-end">{{ number_format($it['subtotal'],2) }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                            @endif

                            @if(!empty($r['services']))
                                    <div class="mb-2"><strong>Services</strong></div>
                                    <table class="table table-sm">
                                        <tbody>
                                        @foreach($r['services'] as $it)
                                            <tr>
                                                <td>{{ $it['name'] }}</td>
                                                <td class="text-end">{{ number_format($it['prix'] ?? ($it['price'] ?? 0),2) }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                            @endif

                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                    <div>Total</div>
                                    <div>{{ number_format($r['total'],2) }} MRU</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="printReceiptBtn" class="btn btn-outline-secondary">Imprimer</button>
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
    @endif

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="/js/pos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
@if(session('success'))
    <script>try{ localStorage.removeItem('pos_cart_v1'); }catch(e){};</script>
@endif
@if(session('error') || $errors->any())
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        const toasts = [];
        @if(session('error'))
            toasts.push({title: 'Erreur', body: {!! json_encode(session('error')) !!}});
        @endif
        @if($errors->any())
            @foreach($errors->all() as $err)
                toasts.push({title: 'Erreur', body: {!! json_encode($err) !!}});
            @endforeach
        @endif

        toasts.forEach(function(t){
            const toastEl = document.createElement('div');
            toastEl.className = 'toast align-items-center text-bg-danger border-0 mb-2';
            toastEl.setAttribute('role','alert');
            toastEl.setAttribute('aria-live','assertive');
            toastEl.setAttribute('aria-atomic','true');
            toastEl.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body"><strong>${t.title}:</strong> ${t.body}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;
            document.getElementById('posToasts').appendChild(toastEl);
            try{
                const bsToast = new bootstrap.Toast(toastEl, {delay: 8000});
                bsToast.show();
            }catch(e){
                // fallback: show simple alert if Bootstrap not available
                alert(t.title + ': ' + t.body);
            }
        });
    });
    </script>
@endif

@if(session('receipt'))
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        var receiptModalEl = document.getElementById('receiptModal');
        var receiptContent = document.getElementById('receiptContent');
        if(receiptModalEl){
            try{
                var bsModal = new bootstrap.Modal(receiptModalEl, {});
                bsModal.show();
            }catch(e){/* ignore if bootstrap not loaded */}

            // auto-print into a focused print window with only the receipt content
            setTimeout(function(){
                if(!receiptContent) return;
                try{
                    var printWindow = window.open('', '_blank', 'width=320,height=800');
                    var receiptData = {};
                    try{ receiptData = JSON.parse(receiptContent.dataset.receipt || '{}'); }catch(e){ receiptData = {}; }
                    var qrPayload = 'Vente:'+ (receiptData.sale_id||'') + ' Total:' + (receiptData.total||'');
                    // generate QR data URI client-side (prefer QRious if available, fallback to local QRCode)
                    var qrDataUrl = null;
                    try{
                        var tmpDiv = document.createElement('div'); tmpDiv.style.position='absolute'; tmpDiv.style.left='-9999px'; document.body.appendChild(tmpDiv);
                        if(window.QRious){
                            var q = new QRious({element: tmpDiv, value: qrPayload, size:150});
                            qrDataUrl = q.toDataURL();
                        } else if(window.QRCode){
                            var q2 = new QRCode(tmpDiv, { text: qrPayload, width:150, height:150 });
                            var img = tmpDiv.querySelector('img');
                            var canvas = tmpDiv.querySelector('canvas');
                            if(img && img.src) qrDataUrl = img.src;
                            else if(canvas) qrDataUrl = canvas.toDataURL();
                        }
                        document.body.removeChild(tmpDiv);
                    }catch(e){ qrDataUrl = null; }

                    var extra = '<div style="text-align:center;margin-top:6px">' +
                                '<div class="small-muted">Maison Klalia 2 — Téléphone: 31131211</div>' +
                                '<div style="margin-top:6px">' + (qrDataUrl?'<img src="'+qrDataUrl+'" style="width:120px;height:120px;border:0;"/>':'') + '</div>' +
                                '</div>';

                    var html = '<!doctype html><html><head><meta charset="utf-8"><title>Reçu</title>' +
                        '<meta name="viewport" content="width=device-width,initial-scale=1">' +
                        '<style>\n                            @media print { @page { margin: 6mm; } }\n                            body{font-family: Poppins, Arial, Helvetica, sans-serif; color:#111; margin:0; padding:8px;}\n                            .ticket{width:280px; max-width:280px; margin:0 auto;}\n                            .ticket .logo{ text-align:center; margin-bottom:6px }\n                            .ticket .company{ text-align:center; font-weight:700; color:#b8860b; margin-bottom:6px }\n                            .small-muted{color:#666;font-size:11px; text-align:center}\n                            table{width:100%; border-collapse:collapse; font-size:12px}\n                            td{padding:4px 0; vertical-align:top}\n                            .item-name{word-break:break-word}\n                            .qty{width:48px; text-align:right}\n                            .price{width:80px; text-align:right}\n                            .total-row{font-weight:700; font-size:14px; color:#111; border-top:1px dashed #ddd; padding-top:6px}\n                            .footer{ text-align:center; margin-top:10px; font-size:12px }\n                        </style>' +
                        '</head><body><div class="ticket">' + receiptContent.innerHTML + extra + '<div class="footer">Merci de votre visite<br>Maison Klalia 2</div></div></body></html>';
                    printWindow.document.open();
                    printWindow.document.write(html);
                    printWindow.document.close();
                    printWindow.focus();
                    setTimeout(function(){ try{ printWindow.print(); printWindow.close(); }catch(e){} }, 600);
                }catch(e){
                    // fallback: call window.print()
                    try{ window.print(); }catch(err){}
                }
            }, 600);
        }

        // handler for manual print button
        var btn = document.getElementById('printReceiptBtn');
        if(btn){
            btn.addEventListener('click', function(){
                if(!receiptContent) return;
                var printWindow = window.open('', '_blank', 'width=320,height=800');
                var receiptData = {};
                try{ receiptData = JSON.parse(receiptContent.dataset.receipt || '{}'); }catch(e){ receiptData = {}; }
                var qrPayload = 'Vente:'+ (receiptData.sale_id||'') + ' Total:' + (receiptData.total||'');
                var qrDataUrl = null;
                try{
                    var tmpDiv = document.createElement('div'); tmpDiv.style.position='absolute'; tmpDiv.style.left='-9999px'; document.body.appendChild(tmpDiv);
                    if(window.QRious){
                        var q = new QRious({element: tmpDiv, value: qrPayload, size:150});
                        qrDataUrl = q.toDataURL();
                    } else if(window.QRCode){
                        var q2 = new QRCode(tmpDiv, { text: qrPayload, width:150, height:150 });
                        var img = tmpDiv.querySelector('img');
                        var canvas = tmpDiv.querySelector('canvas');
                        if(img && img.src) qrDataUrl = img.src;
                        else if(canvas) qrDataUrl = canvas.toDataURL();
                    }
                    document.body.removeChild(tmpDiv);
                }catch(e){ qrDataUrl = null; }

                var extra = '<div style="text-align:center;margin-top:6px">' +
                            '<div class="small-muted">Maison Klalia 2 — Téléphone: 31131211</div>' +
                            '<div style="margin-top:6px">' + (qrDataUrl?'<img src="'+qrDataUrl+'" style="width:120px;height:120px;border:0;"/>':'') + '</div>' +
                            '</div>';

                var html = '<!doctype html><html><head><meta charset="utf-8"><title>Reçu</title>' +
                    '<meta name="viewport" content="width=device-width,initial-scale=1">' +
                    '<style>\n                        @media print { @page { margin: 6mm; } }\n                        body{font-family: Poppins, Arial, Helvetica, sans-serif; color:#111; margin:0; padding:8px;}\n                        .ticket{width:280px; max-width:280px; margin:0 auto;}\n                        .ticket .logo{ text-align:center; margin-bottom:6px }\n                        .ticket .company{ text-align:center; font-weight:700; color:#b8860b; margin-bottom:6px }\n                        .small-muted{color:#666;font-size:11px; text-align:center}\n                        table{width:100%; border-collapse:collapse; font-size:12px}\n                        td{padding:4px 0; vertical-align:top}\n                        .item-name{word-break:break-word}\n                        .qty{width:48px; text-align:right}\n                        .price{width:80px; text-align:right}\n                        .total-row{font-weight:700; font-size:14px; color:#111; border-top:1px dashed #ddd; padding-top:6px}\n                        .footer{ text-align:center; margin-top:10px; font-size:12px }\n                    </style>' +
                    '</head><body><div class="ticket">' + receiptContent.innerHTML + '<div class="footer">Merci de votre visite<br>Maison Klalia 2</div></div></body></html>';
                printWindow.document.open();
                printWindow.document.write(html);
                printWindow.document.close();
                printWindow.focus();
                setTimeout(function(){ try{ printWindow.print(); printWindow.close(); }catch(e){} }, 400);
            });
        }
    });
    </script>
@endif
@endpush

@endsection
