<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('category')->where('user_id', Auth::id())
            ->latest('transaction_date')->latest('id')->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function create(Request $request)
    {
        $type = $request->query('type', 'expense');
        $categories = Category::orderBy('name')->get();
        return view('transactions.create', compact('type', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'             => 'required|in:income,expense',
            'category_id'      => 'required|exists:categories,id',
            'amount'           => 'required|integer|min:1',
            'description'      => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        $request->user()->transactions()->create($data);
        return redirect()->route('transactions.index');
    }

    public function destroy(Transaction $transaction)
    {
        abort_unless($transaction->user_id === Auth::id(), 403);
        $transaction->delete();
        return back();
    }
}
