<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $uid = Auth::id();

        $income  = Transaction::where('user_id', $uid)->where('type', 'income')->sum('amount');
        $expense = Transaction::where('user_id', $uid)->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        $recent = Transaction::with('category')->where('user_id', $uid)
            ->latest('transaction_date')->latest('id')->take(5)->get();

        // TODO (teman): hitung total pengeluaran per kategori untuk grafik

        return view('dashboard', compact('income', 'expense', 'balance', 'recent'));
    }
}
