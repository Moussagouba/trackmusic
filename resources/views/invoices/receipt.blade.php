<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu {{ $receipt_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #10b981;
            padding-bottom: 20px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #10b981;
            margin-bottom: 5px;
        }
        .subtitle {
            color: #6b7280;
            font-size: 14px;
        }
        .receipt-title {
            font-size: 20px;
            font-weight: bold;
            color: #10b981;
            margin: 15px 0;
        }
        .receipt-number {
            background: #f0fdf4;
            color: #166534;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
        }
        .info-section {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-grid {
            display: table;
            width: 100%;
        }
        .info-row {
            display: table-row;
        }
        .info-cell {
            display: table-cell;
            padding: 4px 8px;
            vertical-align: top;
        }
        .info-label {
            font-weight: bold;
            width: 100px;
            color: #374151;
        }
        .transaction-section {
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .items-section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }
        .items-list {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            overflow: hidden;
        }
        .item-row {
            display: table;
            width: 100%;
            border-bottom: 1px solid #f3f4f6;
        }
        .item-row:last-child {
            border-bottom: none;
        }
        .item-cell {
            display: table-cell;
            padding: 12px;
            vertical-align: top;
        }
        .item-title {
            font-weight: bold;
            margin-bottom: 4px;
        }
        .item-meta {
            font-size: 11px;
            color: #6b7280;
        }
        .item-price {
            text-align: right;
            font-weight: bold;
            color: #059669;
        }
        .total-section {
            background: #10b981;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
        }
        .total-amount {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .total-label {
            font-size: 14px;
            opacity: 0.9;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 11px;
            color: #6b7280;
        }
        .message {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            color: #92400e;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo">TrackMusic</div>
        <div class="subtitle">Plateforme de vente de contenu numérique</div>
        <div class="receipt-title">REÇU DE PAIEMENT</div>
        <div class="receipt-number">{{ $receipt_number }}</div>
    </div>

    <!-- Customer Info -->
    <div class="info-section">
        <div class="section-title">Informations client</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-cell info-label">Nom:</div>
                <div class="info-cell">{{ $customer['name'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-cell info-label">Email:</div>
                <div class="info-cell">{{ $customer['email'] }}</div>
            </div>
            @if($customer['phone'])
            <div class="info-row">
                <div class="info-cell info-label">Téléphone:</div>
                <div class="info-cell">{{ $customer['phone'] }}</div>
            </div>
            @endif
        </div>
    </div>

    <!-- Transaction Info -->
    <div class="transaction-section">
        <div class="section-title">Détails de la transaction</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-cell info-label">Référence:</div>
                <div class="info-cell">{{ $transaction['reference'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-cell info-label">Paiement:</div>
                <div class="info-cell">{{ $transaction['payment_method'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-cell info-label">Date:</div>
                <div class="info-cell">{{ $receipt_date }}</div>
            </div>
        </div>
    </div>

    <!-- Items -->
    <div class="items-section">
        <div class="section-title">Articles achetés</div>
        <div class="items-list">
            @foreach($items as $item)
            <div class="item-row">
                <div class="item-cell" style="width: 70%;">
                    <div class="item-title">{{ $item['title'] }}</div>
                    <div class="item-meta">
                        Artiste: {{ $item['artist'] }} • Type: {{ $item['type'] }}
                    </div>
                </div>
                <div class="item-cell item-price" style="width: 30%;">
                    {{ number_format($item['price'], 0, ',', ' ') }} FCFA
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Total -->
    <div class="total-section">
        <div class="total-amount">{{ number_format($transaction['total_amount'], 0, ',', ' ') }} {{ $transaction['currency'] }}</div>
        <div class="total-label">Montant total payé</div>
    </div>

    <!-- Message -->
    <div class="message">
        <strong>{{ $legal['message'] }}</strong>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div style="margin-bottom: 10px;">
            <strong>{{ $legal['company_name'] }}</strong>
        </div>
        <div>Ce reçu confirme que votre paiement a été traité avec succès.</div>
        <div style="margin-top: 10px; color: #9ca3af;">
            Généré automatiquement le {{ date('d/m/Y à H:i') }}
        </div>
    </div>
</body>
</html>