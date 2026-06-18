<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket RDV — {{ $appointment->client_nom }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #f3f3f3;
            display: flex;
            justify-content: center;
            padding: 30px 10px;
        }
        .ticket {
            background: #fff;
            width: 320px;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
            padding: 0 0 20px 0;
            position: relative;
        }
        .ticket-header {
            background: #111;
            color: #D4AF37;
            text-align: center;
            padding: 20px 16px 14px;
            border-radius: 12px 12px 0 0;
        }
        .ticket-header .salon-name {
            font-size: 1.3rem;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .ticket-header .sub {
            font-size: 0.75rem;
            color: rgba(212,175,55,0.75);
            margin-top: 2px;
        }
        .ticket-divider {
            border: none;
            border-top: 2px dashed #e0e0e0;
            margin: 0 16px;
        }
        .ticket-body {
            padding: 16px 20px;
        }
        .ticket-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 4px 0;
            font-size: 0.82rem;
        }
        .ticket-row .label {
            color: #666;
            min-width: 100px;
        }
        .ticket-row .value {
            font-weight: bold;
            text-align: right;
            flex: 1;
        }
        .ticket-services {
            background: #fafafa;
            border-radius: 6px;
            padding: 8px 12px;
            margin: 10px 0;
        }
        .ticket-services .service-item {
            display: flex;
            justify-content: space-between;
            font-size: 0.82rem;
            padding: 3px 0;
            border-bottom: 1px dotted #e0e0e0;
        }
        .ticket-services .service-item:last-child {
            border-bottom: none;
        }
        .ticket-total {
            border-top: 2px solid #111;
            margin-top: 10px;
            padding-top: 10px;
        }
        .ticket-total .total-line {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            padding: 3px 0;
        }
        .ticket-total .total-line.main {
            font-size: 1.05rem;
            font-weight: bold;
            color: #111;
        }
        .ticket-total .remise-line {
            color: #2e7d32;
        }
        .ticket-badge {
            text-align: center;
            margin-top: 14px;
        }
        .ticket-badge .badge-paid {
            display: inline-block;
            background: #2e7d32;
            color: #fff;
            border-radius: 20px;
            padding: 5px 18px;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }
        .ticket-footer {
            text-align: center;
            font-size: 0.7rem;
            color: #aaa;
            margin-top: 14px;
            padding: 0 16px;
        }
        .ticket-id {
            text-align: center;
            font-size: 0.7rem;
            color: #bbb;
            margin-top: 6px;
        }
        .print-btn {
            display: block;
            text-align: center;
            margin: 24px auto 0;
            width: 320px;
        }
        .print-btn button {
            background: #111;
            color: #D4AF37;
            border: none;
            padding: 10px 32px;
            border-radius: 8px;
            font-size: 0.95rem;
            cursor: pointer;
            font-family: inherit;
        }
        .print-btn button:hover { background: #333; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #666;
            font-size: 0.8rem;
            text-decoration: none;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .ticket { box-shadow: none; border-radius: 0; width: 100%; max-width: 320px; margin: 0 auto; }
            .print-btn, .back-link { display: none !important; }
        }
    </style>
</head>
<body>

<div>
    <div class="ticket">
        <div class="ticket-header">
            <div class="salon-name">MAISON KALIA</div>
            <div class="sub">Salon &amp; Boutique</div>
        </div>

        <div class="ticket-body">
            <div class="ticket-row">
                <span class="label">N° RDV</span>
                <span class="value">#{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="ticket-row">
                <span class="label">Date RDV</span>
                <span class="value">{{ $appointment->date->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($appointment->heure)->format('H:i') }}</span>
            </div>
            <div class="ticket-row">
                <span class="label">Émis le</span>
                <span class="value">{{ now()->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        <hr class="ticket-divider">

        <div class="ticket-body">
            <div class="ticket-row">
                <span class="label">Client</span>
                <span class="value">{{ $appointment->client_nom }}</span>
            </div>
            @if($appointment->client_telephone)
            <div class="ticket-row">
                <span class="label">Téléphone</span>
                <span class="value">{{ $appointment->client_telephone }}</span>
            </div>
            @endif
        </div>

        <hr class="ticket-divider">

        <div class="ticket-body">
            <div style="font-size:0.78rem;color:#888;margin-bottom:6px;text-transform:uppercase;letter-spacing:1px;">Services</div>
            <div class="ticket-services">
                @foreach($appointment->services as $s)
                <div class="service-item">
                    <span>{{ $s->nom }}</span>
                    <span>{{ number_format($s->prix, 2) }} MRU</span>
                </div>
                @endforeach
            </div>

            <div class="ticket-total">
                <div class="total-line">
                    <span>Sous-total</span>
                    <span>{{ number_format($appointment->totalBrut(), 2) }} MRU</span>
                </div>
                @if($appointment->remise > 0)
                <div class="total-line remise-line">
                    <span>Remise</span>
                    <span>- {{ number_format($appointment->remise, 2) }} MRU</span>
                </div>
                @endif
                <div class="total-line main">
                    <span>TOTAL</span>
                    <span>{{ number_format($appointment->totalNet(), 2) }} MRU</span>
                </div>
            </div>
        </div>

        @if($appointment->note)
        <hr class="ticket-divider">
        <div class="ticket-body">
            <div style="font-size:0.78rem;color:#888;">Note :</div>
            <div style="font-size:0.82rem;margin-top:3px;">{{ $appointment->note }}</div>
        </div>
        @endif

        <div class="ticket-badge">
            <span class="badge-paid">✓ PAYÉ</span>
        </div>

        <div class="ticket-footer">
            Merci pour votre visite !<br>
            À bientôt chez Maison Kalia.
        </div>
        <div class="ticket-id">#{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}</div>
    </div>

    <div class="print-btn">
        <button onclick="window.print()">🖨 Imprimer le ticket</button>
    </div>
    <a class="back-link" href="{{ route('appointments.index') }}">← Retour aux rendez-vous</a>
</div>

</body>
</html>
