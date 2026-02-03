<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;

class FinancialReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Get filter type and dates
        $filterType = $request->input('filter_type', 'custom');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Set default date range based on filter type
        if ($filterType === 'all') {
            // Get all data from first transaction to today
            $firstTransaction = Transaction::orderBy('created_at', 'asc')->first();
            $startDate = $firstTransaction ? $firstTransaction->created_at->format('Y-m-d') : Carbon::now()->format('Y-m-d');
            $endDate = Carbon::now()->format('Y-m-d');
        } elseif ($filterType === 'today') {
            $startDate = Carbon::now()->format('Y-m-d');
            $endDate = Carbon::now()->format('Y-m-d');
        } elseif ($filterType === 'week') {
            $startDate = Carbon::now()->startOfWeek()->format('Y-m-d');
            $endDate = Carbon::now()->endOfWeek()->format('Y-m-d');
        } elseif ($filterType === 'month') {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        } elseif ($filterType === 'year') {
            $startDate = Carbon::now()->startOfYear()->format('Y-m-d');
            $endDate = Carbon::now()->endOfYear()->format('Y-m-d');
        } else {
            // Custom date range - use provided dates or default to current month
            $startDate = $startDate ?: Carbon::now()->startOfMonth()->toDateString();
            $endDate = $endDate ?: Carbon::now()->endOfMonth()->toDateString();
        }

        // Base query for transactions in range
        $transactionsQuery = Transaction::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        $transactions = $transactionsQuery->orderBy('created_at', 'asc')->get();

        // Aggregate financial metrics
        $totalRevenue = $transactions->sum('total_amount');

        $transactionIds = $transactions->pluck('id');

        $itemsQuery = TransactionItem::whereIn('transaction_id', $transactionIds);

        $totalCost = $itemsQuery->sum(\DB::raw('buy_price * quantity'));
        $totalProfit = $totalRevenue - $totalCost;

        // Build chart data based on filter type
        $chartLabels = [];
        $chartRevenue = [];
        $chartCost = [];
        $chartProfit = [];

        if ($filterType === 'all') {
            // Group by month for all data
            $period = new \DatePeriod(
                Carbon::parse($startDate)->startOfMonth(),
                new \DateInterval('P1M'),
                Carbon::parse($endDate)->endOfMonth()->addMonth()
            );

            foreach ($period as $date) {
                $monthStart = $date->format('Y-m-01');
                $monthEnd = $date->format('Y-m-t');
                $chartLabels[] = $date->format('M Y');

                $monthTransactions = $transactions->filter(function ($t) use ($monthStart, $monthEnd) {
                    return $t->created_at->format('Y-m-d') >= $monthStart && $t->created_at->format('Y-m-d') <= $monthEnd;
                });

                $monthRevenue = $monthTransactions->sum('total_amount');
                $monthIds = $monthTransactions->pluck('id');

                $monthCost = $monthIds->isEmpty()
                    ? 0
                    : TransactionItem::whereIn('transaction_id', $monthIds)->sum(\DB::raw('buy_price * quantity'));

                $monthProfit = $monthRevenue - $monthCost;

                $chartRevenue[] = $monthRevenue;
                $chartCost[] = $monthCost;
                $chartProfit[] = $monthProfit;
            }
        } elseif ($filterType === 'year') {
            // Group by month for year view
            $period = new \DatePeriod(
                Carbon::parse($startDate)->startOfMonth(),
                new \DateInterval('P1M'),
                Carbon::parse($endDate)->endOfMonth()->addMonth()
            );

            foreach ($period as $date) {
                $monthStart = $date->format('Y-m-01');
                $monthEnd = $date->format('Y-m-t');
                $chartLabels[] = $date->format('M Y');

                $monthTransactions = $transactions->filter(function ($t) use ($monthStart, $monthEnd) {
                    return $t->created_at->format('Y-m-d') >= $monthStart && $t->created_at->format('Y-m-d') <= $monthEnd;
                });

                $monthRevenue = $monthTransactions->sum('total_amount');
                $monthIds = $monthTransactions->pluck('id');

                $monthCost = $monthIds->isEmpty()
                    ? 0
                    : TransactionItem::whereIn('transaction_id', $monthIds)->sum(\DB::raw('buy_price * quantity'));

                $monthProfit = $monthRevenue - $monthCost;

                $chartRevenue[] = $monthRevenue;
                $chartCost[] = $monthCost;
                $chartProfit[] = $monthProfit;
            }
        } elseif ($filterType === 'week') {
            // Group by day for week view
            $period = new \DatePeriod(
                Carbon::parse($startDate),
                new \DateInterval('P1D'),
                Carbon::parse($endDate)->addDay()
            );

            foreach ($period as $date) {
                $day = $date->format('Y-m-d');
                $chartLabels[] = $date->format('D, d M');

                $dayTransactions = $transactions->filter(function ($t) use ($day) {
                    return $t->created_at->format('Y-m-d') === $day;
                });

                $dayRevenue = $dayTransactions->sum('total_amount');
                $dayIds = $dayTransactions->pluck('id');

                $dayCost = $dayIds->isEmpty()
                    ? 0
                    : TransactionItem::whereIn('transaction_id', $dayIds)->sum(\DB::raw('buy_price * quantity'));

                $dayProfit = $dayRevenue - $dayCost;

                $chartRevenue[] = $dayRevenue;
                $chartCost[] = $dayCost;
                $chartProfit[] = $dayProfit;
            }
        } else {
            // Group by day for month view and custom range
            $period = new \DatePeriod(
                Carbon::parse($startDate),
                new \DateInterval('P1D'),
                Carbon::parse($endDate)->addDay()
            );

            foreach ($period as $date) {
                $day = $date->format('Y-m-d');
                $chartLabels[] = $date->format('d M');

                $dayTransactions = $transactions->filter(function ($t) use ($day) {
                    return $t->created_at->format('Y-m-d') === $day;
                });

                $dayRevenue = $dayTransactions->sum('total_amount');
                $dayIds = $dayTransactions->pluck('id');

                $dayCost = $dayIds->isEmpty()
                    ? 0
                    : TransactionItem::whereIn('transaction_id', $dayIds)->sum(\DB::raw('buy_price * quantity'));

                $dayProfit = $dayRevenue - $dayCost;

                $chartRevenue[] = $dayRevenue;
                $chartCost[] = $dayCost;
                $chartProfit[] = $dayProfit;
            }
        }

        // Table data (summary row)
        $summary = [
            'total_revenue' => $totalRevenue,
            'total_cost'    => $totalCost,
            'total_profit'  => $totalProfit,
        ];

        return view('financial-report.index', [
            'startDate'     => $startDate,
            'endDate'       => $endDate,
            'filterType'    => $filterType,
            'transactions'  => $transactions,
            'summary'       => $summary,
            'chartLabels'   => $chartLabels,
            'chartRevenue'  => $chartRevenue,
            'chartCost'     => $chartCost,
            'chartProfit'   => $chartProfit,
        ]);
    }

    public function print(Request $request)
    {
        $filterType = $request->input('filter_type', 'custom');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Set default date range based on filter type
        if ($filterType === 'all') {
            $firstTransaction = Transaction::orderBy('created_at', 'asc')->first();
            $startDate = $firstTransaction ? $firstTransaction->created_at->format('Y-m-d') : Carbon::now()->format('Y-m-d');
            $endDate = Carbon::now()->format('Y-m-d');
        } elseif ($filterType === 'today') {
            $startDate = Carbon::now()->format('Y-m-d');
            $endDate = Carbon::now()->format('Y-m-d');
        } elseif ($filterType === 'week') {
            $startDate = Carbon::now()->startOfWeek()->format('Y-m-d');
            $endDate = Carbon::now()->endOfWeek()->format('Y-m-d');
        } elseif ($filterType === 'month') {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        } elseif ($filterType === 'year') {
            $startDate = Carbon::now()->startOfYear()->format('Y-m-d');
            $endDate = Carbon::now()->endOfYear()->format('Y-m-d');
        } else {
            if (!$startDate || !$endDate) {
                $startDate = Carbon::now()->startOfMonth()->toDateString();
                $endDate = Carbon::now()->endOfMonth()->toDateString();
            }
        }

        $transactions = Transaction::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at', 'asc')
            ->get();

        $totalRevenue = $transactions->sum('total_amount');

        $transactionIds = $transactions->pluck('id');

        $itemsQuery = TransactionItem::whereIn('transaction_id', $transactionIds);

        $totalCost = $itemsQuery->sum(\DB::raw('buy_price * quantity'));
        $totalProfit = $totalRevenue - $totalCost;

        // Build chart data for print view
        $chartLabels = [];
        $chartRevenue = [];
        $chartCost = [];
        $chartProfit = [];

        if ($filterType === 'all' || $filterType === 'year') {
            // Group by month
            $period = new \DatePeriod(
                Carbon::parse($startDate)->startOfMonth(),
                new \DateInterval('P1M'),
                Carbon::parse($endDate)->endOfMonth()->addMonth()
            );

            foreach ($period as $date) {
                $monthStart = $date->format('Y-m-01');
                $monthEnd = $date->format('Y-m-t');
                $chartLabels[] = $date->format('M Y');

                $monthTransactions = $transactions->filter(function ($t) use ($monthStart, $monthEnd) {
                    return $t->created_at->format('Y-m-d') >= $monthStart && $t->created_at->format('Y-m-d') <= $monthEnd;
                });

                $monthRevenue = $monthTransactions->sum('total_amount');
                $monthIds = $monthTransactions->pluck('id');

                $monthCost = $monthIds->isEmpty()
                    ? 0
                    : TransactionItem::whereIn('transaction_id', $monthIds)->sum(\DB::raw('buy_price * quantity'));

                $monthProfit = $monthRevenue - $monthCost;

                $chartRevenue[] = $monthRevenue;
                $chartCost[] = $monthCost;
                $chartProfit[] = $monthProfit;
            }
        } else {
            // Group by day
            $period = new \DatePeriod(
                Carbon::parse($startDate),
                new \DateInterval('P1D'),
                Carbon::parse($endDate)->addDay()
            );

            foreach ($period as $date) {
                $day = $date->format('Y-m-d');
                $chartLabels[] = $date->format('d M');

                $dayTransactions = $transactions->filter(function ($t) use ($day) {
                    return $t->created_at->format('Y-m-d') === $day;
                });

                $dayRevenue = $dayTransactions->sum('total_amount');
                $dayIds = $dayTransactions->pluck('id');

                $dayCost = $dayIds->isEmpty()
                    ? 0
                    : TransactionItem::whereIn('transaction_id', $dayIds)->sum(\DB::raw('buy_price * quantity'));

                $dayProfit = $dayRevenue - $dayCost;

                $chartRevenue[] = $dayRevenue;
                $chartCost[] = $dayCost;
                $chartProfit[] = $dayProfit;
            }
        }

        $summary = [
            'total_revenue' => $totalRevenue,
            'total_cost'    => $totalCost,
            'total_profit'  => $totalProfit,
            'start_date'    => $startDate,
            'end_date'      => $endDate,
            'filter_type'   => $filterType,
            'chart_labels'  => $chartLabels,
            'chart_revenue' => $chartRevenue,
            'chart_cost'    => $chartCost,
            'chart_profit'  => $chartProfit,
        ];

        return view('financial-report.print', [
            'transactions' => $transactions,
            'summary'      => $summary,
        ]);
    }
}

