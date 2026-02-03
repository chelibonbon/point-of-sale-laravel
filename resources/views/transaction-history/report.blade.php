<!DOCTYPE html>
<html>
<head>
    <title>Transaction Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: white;
        }
        .report-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .report-title {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
        }
        .report-period {
            font-size: 14px;
            color: #666;
        }
        .summary-cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            justify-content: space-between;
        }
        .summary-card {
            flex: 1;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }
        .summary-value {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
        .summary-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .transactions-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .transactions-table th,
        .transactions-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .transactions-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .transactions-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .report-footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        @media print {
            body {
                margin: 10px;
            }
            .summary-cards {
                flex-direction: column;
            }
            .summary-card {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Report Header -->
    <div class="report-header">
        @if($setting = \App\Models\Setting::first())
            <h1>{{ $setting->app_name ?? 'POS System' }}</h1>
        @else
            <h1>POS System</h1>
        @endif
        <div class="report-title">Transaction Report</div>
        <div class="report-period">
            Period: {{ $summary['date_range']['start'] }} - {{ $summary['date_range']['end'] }}
        </div>
        <div class="report-period">
            Generated on: {{ now()->format('d M Y H:i:s') }}
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-value">{{ $summary['total_transactions'] }}</div>
            <div class="summary-label">Total Transactions</div>
        </div>
        <div class="summary-card">
            <div class="summary-value">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
            <div class="summary-label">Total Revenue</div>
        </div>
        <div class="summary-card">
            <div class="summary-value">{{ $summary['total_items_sold'] }}</div>
            <div class="summary-label">Items Sold</div>
        </div>
    </div>

    <!-- Transactions Table -->
    <table class="transactions-table">
        <thead>
            <tr>
                <th>Transaction ID</th>
                <th>Date</th>
                <th>Transaction Code</th>
                <th>Payment Method</th>
                <th class="text-right">Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td>#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                <td>{{ $transaction->transaction_code }}</td>
                <td>{{ $transaction->paymentMethod ? $transaction->paymentMethod->name : 'Unknown' }}</td>
                <td class="text-right">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f8f9fa;">
                <td colspan="4">TOTAL</td>
                <td class="text-right">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</td>
            </tr>
            <tr style="font-weight: bold; background-color: #f8f9fa;">
                <td colspan="4">{{ $summary['total_transactions'] }} transactions</td>
                <td class="text-right">{{ $summary['total_items_sold'] }} items sold</td>
            </tr>
        </tfoot>
    </table>

    <!-- Report Footer -->
    <div class="report-footer">
        <p>This report was generated automatically by POS System</p>
        <p>For more information, please contact the system administrator</p>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        };
    </script>
</body>
</html>
