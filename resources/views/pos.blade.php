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
                                        <th class="text-end">Prix (éditable)</th>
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
                                            <th class="text-end">Prix (éditable)</th>
                                            <th class="text-end">Qté</th>
                                            <th class="text-end">Sous-total</th>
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
            @php
                $r = session('receipt');
                $companyName = config('app.name') ?: 'Maison kalia';
                $companyPhone = config('app.phone') ?: '31131211';
                $companyAddress = config('app.address') ?: 'TVZ RUE GDRON CHARA';
                $companyLogo = asset('logo-ticket.png');
                $companyData = [
                    'name' => $companyName,
                    'phone' => $companyPhone,
                    'address' => $companyAddress,
                    'logo' => $companyLogo,
                ];
            @endphp
            <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="receiptModalLabel">Reçu de vente</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                          <div class="modal-body" id="receiptContent" data-receipt='@json($r)' data-company='@json($companyData)'>
                                <div class="text-center mb-2">
                              <img src="{{ $companyLogo }}" alt="Logo" style="max-height:60px;" />
                              <div class="small-muted fw-semibold">{{ $companyName }}</div>
                              <div class="small-muted">Tel: {{ $companyPhone }}</div>
                              <div class="small-muted">Adresse: {{ $companyAddress }}</div>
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
                                <hr>
                                <div class="small-muted text-center">Merci de votre visite</div>
                                <div class="small-muted text-center">{{ $companyName }} | {{ $companyPhone }}</div>
                        </div>
                        <div class="modal-footer d-flex flex-wrap gap-2 align-items-center">
                            <span id="btPrinterStatus" class="badge text-bg-secondary me-auto">Imprimante: non connectee</span>
                            <button type="button" id="connectBtPrinterBtn" class="btn btn-outline-dark btn-sm">Scanner imprimante</button>
                            <button type="button" id="printReceiptBtn" class="btn btn-success btn-sm">Imprimer ticket</button>
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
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
        var receiptContent = document.getElementById('receiptContent');
        var printerStatus  = document.getElementById('btPrinterStatus');
        var connectBtn     = document.getElementById('connectBtPrinterBtn');
        var printBtn       = document.getElementById('printReceiptBtn');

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

        // Charge le logo et le convertit en commande ESC/POS raster (GS v 0)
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
                    canvas.width = printW;
                    canvas.height = h;
                    var ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, printW, h);
                    ctx.drawImage(img, 0, 0, w, h);
                    var px = ctx.getImageData(0, 0, printW, h).data;
                    var imgBytes = [];
                    for(var y = 0; y < h; y++){
                        for(var bx = 0; bx < bytesPerRow; bx++){
                            var b = 0;
                            for(var bit = 0; bit < 8; bit++){
                                var x = bx * 8 + bit;
                                var i4 = (y * printW + x) * 4;
                                var lum = 0.299 * px[i4] + 0.587 * px[i4+1] + 0.114 * px[i4+2];
                                if(lum < 128) b |= (0x80 >> bit);
                            }
                            imgBytes.push(b);
                        }
                    }
                    // GS v 0: centre + commande raster + saut de ligne apres image
                    var cmd = [0x1B,0x61,0x01, // centre
                               0x1D,0x76,0x30,0x00, // GS v 0 normal
                               bytesPerRow & 0xFF, (bytesPerRow >> 8) & 0xFF,
                               h & 0xFF, (h >> 8) & 0xFF];
                    var allBytes = cmd.concat(imgBytes).concat([0x0A, 0x0A]); // 2 LF apres logo
                    resolve(new Uint8Array(allBytes));
                };
                img.onerror = function(){ resolve(null); };
                img.src = logoUrl;
            });
        }

        function buildTicketText(r){
            var c = getCompanyData();
            var name    = toAscii(String(c.name||'Maison kalia').toUpperCase()).substring(0,32);
            var phone   = String(c.phone||'31131211');
            var address = toAscii(String(c.address||'TVZ RUE GDRON CHARA')).substring(0,32);
            var sep = '--------------------------------\r\n';
            // Centre le texte sur 32 caracteres
            function center32(s){ var pad=Math.max(0,Math.floor((32-s.length)/2)); return ' '.repeat(pad)+s; }
            var t = '\x1B\x40';           // reset
            t += '\x1B\x61\x01';         // alignement centre
            t += name + '\r\n';
            t += 'Tel: ' + phone + '\r\n';
            t += address + '\r\n';
            t += '\x1B\x61\x00';         // retour alignement gauche
            t += sep;
            t += 'Vente : #' + (r.sale_id||'') + '\r\n';
            t += 'Date  : ' + (r.date||'') + '\r\n';
            t += sep;
            if((r.products||[]).length){
                t += 'PRODUITS\r\n';
                (r.products||[]).forEach(function(it){
                    var qty=Number(it.qty||0), unit=Number(it.prix||it.price||0), sub=Number(it.subtotal||(qty*unit));
                    t += toAscii(String(it.name||'')).substring(0,30)+'\r\n';
                    t += '  '+qty+' x '+formatMoney(unit)+' = '+formatMoney(sub)+'\r\n';
                });
                t += sep;
            }
            if((r.services||[]).length){
                t += 'SERVICES\r\n';
                (r.services||[]).forEach(function(it){
                    var prix=Number(it.prix||it.price||0);
                    t += toAscii(String(it.name||'')).substring(0,30)+'\r\n';
                    t += '  1 x '+formatMoney(prix)+' = '+formatMoney(prix)+'\r\n';
                });
                t += sep;
            }
            t += 'TOTAL : '+formatMoney(r.total)+' MRU\r\n';
            t += sep;
            t += '\x1B\x61\x01';
            t += 'Merci de votre visite\r\n';
            t += toAscii(String(c.name||'Maison kalia').toUpperCase())+'\r\n';
            t += '\x1B\x61\x00';
            t += 'Tel: '+phone+'\r\n';
            t += '\r\n\r\n\r\n\r\n';
            return t;
        }

        // UUIDs communs pour imprimantes thermiques BLE
        var BLE_SERVICES = [
            '000018f0-0000-1000-8000-00805f9b34fb',
            'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
            '49535343-fe7d-4ae5-8fa9-9fafd205e455',
            '6e400001-b5a3-f393-e0a9-e50e24dcca9e',
        ];

        async function bleConnect(){
            if(!navigator.bluetooth){
                setStatus('Bluetooth non supporte (utiliser Chrome)', 'error');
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

                // Essayer les services connus
                for(var si=0; si<BLE_SERVICES.length; si++){
                    try{
                        var svc = await server.getPrimaryService(BLE_SERVICES[si]);
                        var chars = await svc.getCharacteristics();
                        for(var ci=0; ci<chars.length; ci++){
                            var ch = chars[ci];
                            if(ch.properties.write || ch.properties.writeWithoutResponse){
                                found = ch; break;
                            }
                        }
                        if(found) break;
                    }catch(e){}
                }

                // Fallback: scanner tous les services
                if(!found){
                    try{
                        var allSvcs = await server.getPrimaryServices();
                        for(var i=0; i<allSvcs.length; i++){
                            var chs = await allSvcs[i].getCharacteristics();
                            for(var j=0; j<chs.length; j++){
                                if(chs[j].properties.write || chs[j].properties.writeWithoutResponse){
                                    found = chs[j]; break;
                                }
                            }
                            if(found) break;
                        }
                    }catch(e){}
                }

                if(!found){
                    setStatus('Caracteristique BLE introuvable', 'error');
                    return false;
                }

                btChar = found;
                device.addEventListener('gattserverdisconnected', function(){
                    btChar = null;
                    setStatus('Deconnecte — reconnectez', 'warn');
                    if(connectBtn) connectBtn.textContent = 'Scanner imprimante';
                });
                var dname = (device.name||'Imprimante').substring(0,18);
                setStatus('Connecte: ' + dname, 'success');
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
                // Logo en premier si disponible
                if(c.logo){
                    try{
                        var logoBytes = await buildLogoBytes(c.logo);
                        if(logoBytes) await bleSend(logoBytes);
                    }catch(e){}
                }
                var text = buildTicketText(r);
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

        var receiptModalEl = document.getElementById('receiptModal');
        if(receiptModalEl){
            try{ var bsModal = new bootstrap.Modal(receiptModalEl,{}); bsModal.show(); }catch(e){}
        }
        setStatus('Cliquez Scanner imprimante', 'warn');
    });
    </script>
@endif

@endpush

@endsection
