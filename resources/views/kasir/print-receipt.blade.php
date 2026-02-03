<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt - {{ $transaction->transaction_code }}</title>
    <style>
        @media print {
            @page {
                size: 80mm 200mm;
                margin: 5mm;
            }
            
            body {
                font-family: 'Courier New', monospace;
                font-size: 12px;
                margin: 0;
                padding: 0;
                width: 80mm;
            }
            
            .no-print {
                display: none !important;
            }
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            margin: 0;
            padding: 10px;
            width: 80mm;
            background: white;
        }
        
        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 10px;
            display: block;
        }
        
        .shop-name {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
        }
        
        .shop-address {
            font-size: 10px;
            margin: 5px 0;
        }
        
        .transaction-info {
            margin: 15px 0;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        
        .transaction-info div {
            margin: 3px 0;
            display: flex;
            justify-content: space-between;
        }
        
        .items-table {
            width: 100%;
            margin: 15px 0;
            border-collapse: collapse;
        }
        
        .items-table th {
            text-align: left;
            border-bottom: 1px dashed #000;
            padding: 5px 0;
            font-size: 11px;
        }
        
        .items-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        
        .item-name {
            font-weight: bold;
        }
        
        .item-details {
            font-size: 10px;
            color: #666;
        }
        
        .summary {
            margin: 15px 0;
            border-top: 1px dashed #000;
            border-bottom: 2px dashed #000;
            padding: 10px 0;
        }
        
        .summary div {
            margin: 5px 0;
            display: flex;
            justify-content: space-between;
            font-weight: bold;
        }
        
        .summary .total {
            font-size: 14px;
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 10px;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 10px;
        }
        
        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .print-btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">
        <i class="ri-printer-line"></i> Print Receipt
    </button>
    
    <div class="receipt-header">
        <div class="logo">
            @if(config('app_settings.app_logo') && file_exists(public_path(config('app_settings.app_logo'))))
                <img src="{{ asset(config('app_settings.app_logo')) }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
            @else
                <div style="width: 100%; height: 100%; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                    <i class="ri-store-2-line" style="font-size: 30px; color: #666;"></i>
                </div>
            @endif
        </div>
        <div class="shop-name">{{ config('app_settings.app_name', 'POS SYSTEM') }}</div>
        <div class="shop-address">
            @if(config('app_settings.company_address'))
                {{ config('app_settings.company_address') }}<br>
            @endif
            @if(config('app_settings.company_phone'))
                Tel: {{ config('app_settings.company_phone') }}<br>
            @endif
            @if(config('app_settings.company_email'))
                Email: {{ config('app_settings.company_email') }}
            @endif
        </div>
    </div>
    
    <div class="transaction-info">
        <div>
            <span>Transaction Code:</span>
            <span>{{ $transaction->transaction_code }}</span>
        </div>
        <div>
            <span>Date:</span>
            <span>{{ $transaction->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}</span>
        </div>
        <div>
            <span>Cashier:</span>
            <span>{{ auth()->user()->name }}</span>
        </div>
        <div>
            <span>Payment:</span>
            <span>{{ ucfirst($transaction->payment_method) }}</span>
        </div>
    </div>
    
    <table class="items-table">
        <thead>
            <tr>
                <th width="40%">Item</th>
                <th width="15%" style="text-align: right;">Qty</th>
                <th width="25%" style="text-align: right;">Price</th>
                <th width="20%" style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $item)
            <tr>
                <td>
                    <div class="item-name">{{ $item->product->name }}</div>
                    <div class="item-details">{{ $item->product->barcode }}</div>
                </td>
                <td style="text-align: right;">{{ $item->quantity }}</td>
                <td style="text-align: right;">{{ number_format($item->price, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="summary">
        <div>
            <span>Subtotal:</span>
            <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        <div>
            <span>Cash:</span>
            <span>Rp {{ number_format($transaction->pay_amount, 0, ',', '.') }}</span>
        </div>
        <div>
            <span>Change:</span>
            <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
        <div class="total">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
    </div>
    
    <div class="footer">
        <div>Terima kasih atas kunjungan Anda!</div>
        <div>Silakan datang kembali</div>
        @if(config('app_settings.company_name'))
        <div style="margin-top: 5px; font-weight: bold;">{{ config('app_settings.company_name') }}</div>
        @endif
        <div style="margin-top: 10px; font-size: 9px; color: #999;">
            *** Ini adalah nota yang dihasilkan komputer ***
        </div>
    </div>
    
    <script>
        // Auto print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // };
        
        // Close window after printing
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>
