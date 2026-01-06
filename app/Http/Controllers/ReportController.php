<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display the financial report with date filtering.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Default date range: current month
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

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
            ->select('categories.name', DB::raw('SUM(transactions.amount) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Expense by category
        $expenseByCategory = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->dateBetween($startDate, $endDate)
            ->expense()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(transactions.amount) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Daily summary within date range
        $dailySummary = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->dateBetween($startDate, $endDate)
            ->select(
                'transaction_date',
                DB::raw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income"),
                DB::raw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense")
            )
            ->groupBy('transaction_date')
            ->orderBy('transaction_date')
            ->get()
            ->map(function ($item) {
                $item->profit = $item->income - $item->expense;
                return $item;
            });

        // Transactions in date range
        $transactions = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->dateBetween($startDate, $endDate)
            ->with(['category', 'user'])
            ->orderByDesc('transaction_date')
            ->get();

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'totalIncome',
            'totalExpense',
            'netProfit',
            'incomeByCategory',
            'expenseByCategory',
            'dailySummary',
            'transactions'
        ));
    }

    /**
     * Export report to CSV.
     */
    public function export(Request $request)
    {
        $user = auth()->user();
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        $transactions = Transaction::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->dateBetween($startDate, $endDate)
            ->with(['category'])
            ->orderByDesc('transaction_date')
            ->get();

        $filename = "laporan_keuangan_{$startDate}_to_{$endDate}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Tanggal', 'Tipe', 'Kategori', 'Deskripsi', 'Jumlah']);

            foreach ($transactions as $tx) {
                fputcsv($file, [
                    $tx->transaction_date->format('Y-m-d'),
                    $tx->type,
                    $tx->category->name,
                    $tx->description,
                    $tx->amount,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
