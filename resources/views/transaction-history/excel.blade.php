<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Transaction Report - Excel</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #000000;
            padding: 4px 6px;
            font-size: 11px;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .summary-row {
            font-weight: bold;
            background-color: #e8f4ff;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Transaction ID</th>
                <th style="width: 20%;">Date</th>
                <th style="width: 25%;">Transaction Code</th>
                <th style="width: 20%;">Payment Method</th>
                <th style="width: 20%;">Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
            <tr>
                <td class="text-center">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</td>
                <td class="text-center">{{ $transaction->created_at ? $transaction->created_at->format('d-m-Y H:i') : '' }}</td>
                <td class="text-center">{{ $transaction->transaction_code }}</td>
                <td class="text-center">{{ $transaction->paymentMethod ? $transaction->paymentMethod->name : 'Unknown' }}</td>
                <td class="text-right">{{ $transaction->total_amount }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No data available</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

