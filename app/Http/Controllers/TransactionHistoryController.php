<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\PaymentMethod;
use Carbon\Carbon;

class TransactionHistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Transaction::with(['paymentMethod', 'items.product'])
            ->orderBy('created_at', 'desc');

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by payment method
        if ($request->filled('payment_method_id')) {
            $paymentMethod = PaymentMethod::find($request->payment_method_id);
            if ($paymentMethod) {
                $query->where('payment_method', $paymentMethod->name);
            }
        }

        // Search by transaction ID or transaction code
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('transaction_code', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(20);
        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('transaction-history.index', compact('transactions', 'paymentMethods'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['paymentMethod', 'items.product'])
            ->findOrFail($id);

        return view('transaction-history.show', compact('transaction'));
    }

    public function printReceipt($id)
    {
        $transaction = Transaction::with(['paymentMethod', 'items.product'])
            ->findOrFail($id);

        return view('transaction-history.receipt', compact('transaction'));
    }

    public function printReport(Request $request)
    {
        $query = Transaction::with('paymentMethod')
            ->orderBy('created_at', 'desc');

        // Apply the same filters as index()
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('payment_method_id')) {
            $paymentMethod = PaymentMethod::find($request->payment_method_id);
            if ($paymentMethod) {
                $query->where('payment_method', $paymentMethod->name);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('transaction_code', 'like', "%{$search}%");
            });
        }

        $transactions = $query->get();

        // Build summary data
        $totalTransactions = $transactions->count();
        $totalRevenue = $transactions->sum('total_amount');

        $transactionIds = $transactions->pluck('id');
        $totalItemsSold = $transactionIds->isEmpty()
            ? 0
            : TransactionItem::whereIn('transaction_id', $transactionIds)->sum('quantity');

        // Date range info
        $start = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->format('d M Y')
            : ($transactions->min('created_at')
                ? Carbon::parse($transactions->min('created_at'))->format('d M Y')
                : '-');

        $end = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->format('d M Y')
            : ($transactions->max('created_at')
                ? Carbon::parse($transactions->max('created_at'))->format('d M Y')
                : '-');

        $summary = [
            'total_transactions' => $totalTransactions,
            'total_revenue'      => $totalRevenue,
            'total_items_sold'   => $totalItemsSold,
            'date_range'         => [
                'start' => $start,
                'end'   => $end,
            ],
        ];

        return view('transaction-history.report', [
            'transactions' => $transactions,
            'summary'      => $summary,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $query = Transaction::with('paymentMethod')
            ->orderBy('created_at', 'desc');

        // Apply the same filters as index()
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('payment_method_id')) {
            $paymentMethod = PaymentMethod::find($request->payment_method_id);
            if ($paymentMethod) {
                $query->where('payment_method', $paymentMethod->name);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('transaction_code', 'like', "%{$search}%");
            });
        }

        $transactions = $query->get();

        // Prepare summary for header/footer (optional but useful in Excel)
        $totalTransactions = $transactions->count();
        $totalRevenue = $transactions->sum('total_amount');

        $transactionIds = $transactions->pluck('id');
        $totalItemsSold = $transactionIds->isEmpty()
            ? 0
            : TransactionItem::whereIn('transaction_id', $transactionIds)->sum('quantity');

        $start = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->format('d M Y')
            : ($transactions->min('created_at')
                ? Carbon::parse($transactions->min('created_at'))->format('d M Y')
                : '-');

        $end = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->format('d M Y')
            : ($transactions->max('created_at')
                ? Carbon::parse($transactions->max('created_at'))->format('d M Y')
                : '-');

        $summary = [
            'total_transactions' => $totalTransactions,
            'total_revenue'      => $totalRevenue,
            'total_items_sold'   => $totalItemsSold,
            'date_range'         => [
                'start' => $start,
                'end'   => $end,
            ],
        ];

        $filename = 'transaction_report_' . now()->format('Ymd_His') . '.xls';

        // Return HTML table that Excel can open with proper borders & formatting
        return response()
            ->view('transaction-history.excel', [
                'transactions' => $transactions,
                'summary'      => $summary,
            ])
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}
