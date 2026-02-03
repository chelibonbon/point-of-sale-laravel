<!DOCTYPE html>
<html>
<head>
    <title>Receipt - Transaction #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 20px;
            background: white;
        }
        .receipt {
            max-width: 300px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 10px;
            display: block;
        }
        .store-name {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
        }
        .store-address {
            font-size: 11px;
            margin: 5px 0;
        }
        .transaction-info {
            margin: 15px 0;
            padding: 10px 0;
            border-top: 1px dashed #ccc;
            border-bottom: 1px dashed #ccc;
        }
        .transaction-info div {
            margin: 5px 0;
            font-size: 12px;
        }
        .items-table {
            width: 100%;
            margin: 15px 0;
            font-size: 11px;
        }
        .items-table th {
            text-align: left;
            padding: 5px 0;
            border-bottom: 1px solid #ccc;
        }
        .items-table td {
            padding: 3px 0;
        }
        .item-name {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .summary {
            margin: 15px 0;
            padding: 10px 0;
            border-top: 1px dashed #ccc;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 12px;
        }
        .total-row {
            font-weight: bold;
            font-size: 14px;
            border-top: 1px solid #ccc;
            padding-top: 5px;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px dashed #ccc;
            font-size: 11px;
        }
        .thank-you {
            font-weight: bold;
            margin: 10px 0;
        }
        @media print {
            body {
                padding: 0;
            }
            .receipt {
                border: none;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            @if(config('app_settings.app_logo') && file_exists(public_path(config('app_settings.app_logo'))))
                <img src="{{ asset(config('app_settings.app_logo')) }}" alt="Logo" class="logo">
            @endif
            <div class="store-name">{{ config('app_settings.app_name', 'POS System') }}</div>
            @if(config('app_settings.company_address'))
                <div class="store-address">{{ config('app_settings.company_address') }}</div>
            @endif
            @if(config('app_settings.company_phone'))
                <div class="store-address">Telp: {{ config('app_settings.company_phone') }}</div>
            @endif
            @if(config('app_settings.company_email'))
                <div class="store-address">Email: {{ config('app_settings.company_email') }}</div>
            @endif
        </div>

        <!-- Transaction Info -->
        <div class="transaction-info">
            <div><strong>Transaction #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</strong></div>
            <div>Date: {{ $transaction->created_at->format('d M Y H:i') }}</div>
            <div>Code: {{ $transaction->transaction_code }}</div>
            <div>Payment: {{ $transaction->paymentMethod ? $transaction->paymentMethod->name : 'Unknown' }}</div>
        </div>

        <!-- Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align: right;">Qty</th>
                    <th style="text-align: right;">Price</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->items as $item)
                <tr>
                    <td class="item-name">{{ $item->product->name }}</td>
                    <td style="text-align: right;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Summary -->
        <div class="summary">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($transaction->total_amount / 1.1, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Tax (10%):</span>
                <span>Rp {{ number_format($transaction->total_amount / 11, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row total-row">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Amount Paid:</span>
                <span>Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Change:</span>
                <span>Rp {{ number_format($transaction->change, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">TERIMA KASIH ATAS KUNJUNGAN ANDA!</div>
            <div>Silakan datang kembali</div>
            @if(config('app_settings.company_name'))
                <div style="margin-top: 5px; font-weight: bold;">{{ config('app_settings.company_name') }}</div>
            @endif
        </div>
        <div style="margin-top: 10px; font-size: 10px;">
            *** This is not a tax invoice ***
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
                // Don't close window automatically - let user decide
            }, 500);
        };
        
        // Handle print dialog events
        window.onafterprint = function() {
            // Optional: show message after printing
            console.log('Print dialog closed');
        };
    </script>
</body>
</html>
