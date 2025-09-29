<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $invoice_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
        }
        .logo-section {
            flex: 1;
        }
        .company-info {
            flex: 1;
            text-align: right;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .invoice-details {
            background: #f8fafc;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .details-grid {
            display: table;
            width: 100%;
        }
        .details-row {
            display: table-row;
        }
        .details-cell {
            display: table-cell;
            padding: 5px 10px;
            vertical-align: top;
        }
        .details-label {
            font-weight: bold;
            width: 120px;
        }
        .billing-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .billing-left, .billing-right {
            display: table-cell;
            width: 48%;
            vertical-align: top;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .items-table th, .items-table td {
            border: 1px solid #e5e7eb;
            padding: 8px 12px;
            text-align: left;
        }
        .items-table th {
            background: #f9fafb;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .totals-section {
            width: 250px;
            margin-left: auto;
            margin-top: 20px;
        }
        .total-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        .total-label, .total-value {
            display: table-cell;
            padding: 5px 10px;
        }
        .total-label {
            text-align: left;
            font-weight: bold;
        }
        .total-value {
            text-align: right;
        }
        .grand-total {
            background: #2563eb;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 10px;
            color: #6b7280;
        }
        .legal-info {
            margin-top: 20px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 5px;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-section">
            <div style="font-size: 28px; font-weight: bold; color: #2563eb;">TrackMusic</div>
            <div style="color: #6b7280; margin-top: 5px;">Plateforme de vente de contenu numérique</div>
        </div>
        <div class="company-info">
            <div class="invoice-title">FACTURE</div>
            <div><strong>N° {{ $invoice_number }}</strong></div>
            <div>Date: {{ $invoice_date }}</div>
            <div>Échéance: {{ $due_date }}</div>
        </div>
    </div>

    <!-- Invoice Details -->
    <div class="invoice-details">
        <div class="details-grid">
            <div class="details-row">
                <div class="details-cell details-label">Référence transaction:</div>
                <div class="details-cell">{{ $transaction['reference'] }}</div>
            </div>
            <div class="details-row">
                <div class="details-cell details-label">Méthode de paiement:</div>
                <div class="details-cell">{{ $transaction['payment_method'] }}</div>
            </div>
            <div class="details-row">
                <div class="details-cell details-label">Date de paiement:</div>
                <div class="details-cell">{{ $transaction['payment_date'] ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <!-- Billing Information -->
    <div class="billing-section">
        <div class="billing-left">
            <div class="section-title">De (Vendeur)</div>
            <div><strong>{{ $seller['name'] }}</strong></div>
            <div>{{ $seller['address'] }}</div>
            <div>Email: {{ $seller['email'] }}</div>
            <div>Tél: {{ $seller['phone'] }}</div>
        </div>
        <div class="billing-right">
            <div class="section-title">À (Acheteur)</div>
            <div><strong>{{ $customer['name'] }}</strong></div>
            <div>Email: {{ $customer['email'] }}</div>
            @if($customer['phone'])
                <div>Tél: {{ $customer['phone'] }}</div>
            @endif
        </div>
    </div>

    <!-- Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 50%;">Description</th>
                <th class="text-center" style="width: 15%;">Quantité</th>
                <th class="text-right" style="width: 20%;">Prix unitaire</th>
                <th class="text-right" style="width: 15%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>
                    <div><strong>{{ $item['description'] }}</strong></div>
                    <div style="color: #6b7280; font-size: 11px;">
                        Artiste: {{ $item['artist'] }} • Type: {{ $item['type'] }}
                    </div>
                </td>
                <td class="text-center">{{ $item['quantity'] }}</td>
                <td class="text-right">{{ number_format($item['unit_price'], 0, ',', ' ') }} FCFA</td>
                <td class="text-right">{{ number_format($item['total'], 0, ',', ' ') }} FCFA</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    <div class="totals-section">
        <div class="total-row">
            <div class="total-label">Sous-total:</div>
            <div class="total-value">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</div>
        </div>
        <div class="total-row">
            <div class="total-label">Commission plateforme ({{ number_format($platform_fee / $subtotal * 100, 1) }}%):</div>
            <div class="total-value">{{ number_format($platform_fee, 0, ',', ' ') }} FCFA</div>
        </div>
        <div class="total-row">
            <div class="total-label">Montant artiste:</div>
            <div class="total-value">{{ number_format($artist_amount, 0, ',', ' ') }} FCFA</div>
        </div>
        <div class="total-row grand-total">
            <div class="total-label">TOTAL À PAYER:</div>
            <div class="total-value">{{ number_format($total, 0, ',', ' ') }} FCFA</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="legal-info">
            <div><strong>Informations légales:</strong></div>
            <div style="margin-top: 5px;">
                <div>{{ $legal['company_name'] }}</div>
                <div>N° contribuable: {{ $legal['tax_id'] }}</div>
                <div>RCCM: {{ $legal['registration'] }}</div>
            </div>
            <div style="margin-top: 10px;">
                Cette facture est établie pour l'achat de contenu numérique. Le contenu est accessible immédiatement après paiement.
                Les œuvres numériques sont protégées par le droit d'auteur. Toute reproduction ou distribution non autorisée est interdite.
            </div>
        </div>

        <div style="text-align: center; margin-top: 20px; color: #9ca3af;">
            Merci pour votre confiance ! Généré automatiquement le {{ date('d/m/Y à H:i') }}
        </div>
    </div>
</body>
</html>