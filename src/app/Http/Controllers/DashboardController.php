<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $uid = Auth::id();

        // Ringkasan keuangan
        $income = Transaction::where('user_id', $uid)
            ->where('type', 'income')
            ->sum('amount');

        $expense = Transaction::where('user_id', $uid)
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $income - $expense;

        // Lima transaksi terbaru
        $recent = Transaction::with('category')
            ->where('user_id', $uid)
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        // Mengambil transaksi tahun berjalan
        $startOfYear = now()->startOfYear();

        $yearTransactions = Transaction::with('category')
            ->where('user_id', $uid)
            ->whereYear('transaction_date', now()->year)
            ->get();

        // Saldo awal sebelum tahun berjalan
        $openingBalance = Transaction::where('user_id', $uid)
            ->where('transaction_date', '<', $startOfYear)
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN type = 'income' THEN amount
                        WHEN type = 'expense' THEN -amount
                        ELSE 0
                    END
                ), 0) as total
            ")
            ->value('total');

        // Menyiapkan data grafik bulanan
        $monthlyIncome = array_fill(0, 12, 0);
        $monthlyExpense = array_fill(0, 12, 0);

        foreach ($yearTransactions as $transaction) {
            $month = (int) $transaction->transaction_date->format('n') - 1;

            if ($transaction->type === 'income') {
                $monthlyIncome[$month] += (float) $transaction->amount;
            } elseif ($transaction->type === 'expense') {
                $monthlyExpense[$month] += (float) $transaction->amount;
            }
        }

        // Perkembangan saldo bulanan
        $monthlyBalance = [];
        $runningBalance = (float) $openingBalance;

        for ($i = 0; $i < 12; $i++) {
            $runningBalance += $monthlyIncome[$i] - $monthlyExpense[$i];
            $monthlyBalance[] = $runningBalance;
        }

        // Pengeluaran berdasarkan kategori
        $categoryExpenses = $yearTransactions
            ->where('type', 'expense')
            ->groupBy(function ($transaction) {
                return $transaction->category?->name ?? 'Tanpa Kategori';
            });

        $categoryLabels = $categoryExpenses->keys()->values()->all();

        $categoryTotals = $categoryExpenses
            ->map(function ($transactions) {
                return $transactions->sum('amount');
            })
            ->values()
            ->all();

        return view('dashboard', compact(
            'income',
            'expense',
            'balance',
            'recent',
            'monthlyIncome',
            'monthlyExpense',
            'monthlyBalance',
            'categoryLabels',
            'categoryTotals'
        ));
    }
}
