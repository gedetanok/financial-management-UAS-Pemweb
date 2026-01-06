<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Calculate totals
        $totalIncome = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->income()
            ->sum('amount');

        $totalExpense = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->expense()
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        // Get monthly transaction data for chart (last 12 months)
        $monthlyData = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->select(
                DB::raw("strftime('%Y-%m', transaction_date) as month"),
                DB::raw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income"),
                DB::raw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense")
            )
            ->where('transaction_date', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Prepare chart labels and data
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        // Create array for all 12 months
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $monthName = now()->subMonths($i)->translatedFormat('M Y');
            $chartLabels[] = $monthName;

            $monthData = $monthlyData->firstWhere('month', $month);
            $chartIncome[] = $monthData ? (float) $monthData->income : 0;
            $chartExpense[] = $monthData ? (float) $monthData->expense : 0;
        }

        // Get category distribution for pie chart (expense only)
        $categoryData = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->expense()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(transactions.amount) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $categoryLabels = $categoryData->pluck('name')->toArray();
        $categoryValues = $categoryData->pluck('total')->map(fn($v) => (float) $v)->toArray();

        // Recent transactions
        $recentTransactions = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->with(['category', 'user'])
            ->orderByDesc('transaction_date')
            ->limit(5)
            ->get();

        // Stats
        $transactionCount = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))->count();
        $categoryCount = Category::count();

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'chartLabels',
            'chartIncome',
            'chartExpense',
            'categoryLabels',
            'categoryValues',
            'recentTransactions',
            'transactionCount',
            'categoryCount'
        ));
    }
}
