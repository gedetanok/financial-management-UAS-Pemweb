<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportApiController extends Controller
{
    /**
     * Get financial report summary.
     * 
     * GET /api/reports
     * Query params: start_date, end_date
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Default date range: current month
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Validate dates
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Base query with date filter
        $baseQuery = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->dateBetween($startDate, $endDate);

        // Calculate totals
        $totalIncome = (clone $baseQuery)->income()->sum('amount');
        $totalExpense = (clone $baseQuery)->expense()->sum('amount');
        $netProfit = $totalIncome - $totalExpense;

        // Income by category
        $incomeByCategory = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->dateBetween($startDate, $endDate)
            ->income()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('SUM(transactions.amount) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Expense by category  
        $expenseByCategory = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->dateBetween($startDate, $endDate)
            ->expense()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('SUM(transactions.amount) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Monthly summary
        $monthlySummary = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->dateBetween($startDate, $endDate)
            ->select(
                DB::raw("strftime('%Y-%m', transaction_date) as month"),
                DB::raw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income"),
                DB::raw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense")
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $item->profit = $item->income - $item->expense;
                return $item;
            });

        return response()->json([
            'success' => true,
            'data' => [
                'period' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
                'summary' => [
                    'total_income' => (float) $totalIncome,
                    'total_expense' => (float) $totalExpense,
                    'net_profit' => (float) $netProfit,
                ],
                'income_by_category' => $incomeByCategory,
                'expense_by_category' => $expenseByCategory,
                'monthly_summary' => $monthlySummary,
            ]
        ]);
    }
}
