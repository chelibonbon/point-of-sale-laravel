<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Basic stats
        $productCount = Product::count();
        $userCount = User::count();
        
        // Additional stats for better dashboard
        $lowStockProducts = Product::where('stock', '<', 10)->count();
        $totalTransactions = Transaction::count();
        $todayTransactions = Transaction::whereDate('created_at', today())->count();
        
        // Get recent transactions
        $recentTransactions = Transaction::with('items')
            ->latest()
            ->take(5)
            ->get();
            
        // Get top selling products
        $topProducts = Product::withCount(['transactionItems as total_sold'])
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'productCount', 
            'userCount', 
            'lowStockProducts',
            'totalTransactions',
            'todayTransactions',
            'recentTransactions',
            'topProducts'
        ));
    }
}
