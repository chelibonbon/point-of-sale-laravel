<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2, h4 {
            margin: 0;
            padding: 0;
        }
        .text-center {
            text-align: center;
        }
        .mt-2 { margin-top: 8px; }
        .mt-3 { margin-top: 12px; }
        .mt-4 { margin-top: 16px; }
        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px 6px;
        }
        th {
            background-color: #f0f0f0;
        }
        .text-right {
            text-align: right;
        }
        .summary-table {
            margin-top: 16px;
            width: 50%;
        }
    </style>
</head>
<body>
    <div class="text-center">
        @if($setting = \App\Models\Setting::first())
            <h2>{{ $setting->app_name ?? 'POS System' }}</h2>
        @else
            <h2>POS System</h2>
        @endif
        <h4 class="mt-2">Laporan Keuangan</h4>
        <div class="mt-2">
            Periode:
            {{ \Carbon\Carbon::parse($summary['start_date'])->format('d M Y') }}
            -
            {{ \Carbon\Carbon::parse($summary['end_date'])->format('d M Y') }}
        </div>
    </div>

    <table class="mt-4">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Tanggal</th>
                <th style="width: 25%;">Kode Transaksi</th>
                <th style="width: 20%;">Metode Pembayaran</th>
                <th style="width: 15%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $transaction)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $transaction->created_at ? $transaction->created_at->format('d-m-Y H:i') : '' }}</td>
                <td class="text-center">{{ $transaction->transaction_code }}</td>
                <td class="text-center">{{ $transaction->payment_method }}</td>
                <td class="text-right">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada transaksi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary-table">
        <tr>
            <th>Total Modal (HPP)</th>
            <td class="text-right">Rp {{ number_format($summary['total_cost'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Total Pendapatan</th>
            <td class="text-right">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Total Laba / Keuntungan</th>
            <td class="text-right">Rp {{ number_format($summary['total_profit'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <script>
        window.onload = function () {
            setTimeout(function () {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>

