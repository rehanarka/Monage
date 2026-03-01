<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'startDate' => ['nullable', 'date'],
            'endDate' => ['nullable', 'date', 'after_or_equal:startDate'],
        ]);

        $user = Auth::user();
        $now = Carbon::now();
        $monthStr = $request->query('month', $now->format('Y-m'));
        $month = Carbon::createFromFormat('Y-m', $monthStr)->startOfMonth();
    
        $categories = Category::query()
            ->whereNull('user_id')
            ->orWhere('user_id', $user->id)
            ->orderBy('name')
            ->get();

        $transactionsQuery = $user->transactions()
            ->with('category')
            ->orderByDesc('transaction_date');

            if($request->query('type') && in_array($request->query('type'), ['income', 'expense'])){
                $transactionsQuery->where('type', $request->query('type'));
            }

            if($request->filled('startDate')){
                $transactionsQuery->whereDate('transaction_date', '>=', $request->startDate);
            }

            if($request->filled('endDate')){
                $transactionsQuery->whereDate('transaction_date', '<=', $request->endDate);
            }

        $transactions = $transactionsQuery
            ->paginate(4)
            ->withQueryString();


        $totals = Transaction::where('user_id', $user->id)
        ->whereMonth('transaction_date', $month->month)
        ->whereYear('transaction_date', $month->year)
        ->selectRaw("
            SUM(CASE WHEN type ='income' then amount ELSE 0 END) as income,
            SUM(CASE WHEN type ='expense' then amount ELSE 0 END) as expense")
        ->first();
        

        $monthlyIncome = $totals->income ?? 0;
        $monthlyExpense = $totals->expense ?? 0;
        $netbalance = $monthlyIncome - $monthlyExpense;
        return view('fitur.transaction', compact('categories', 'transactions', 'monthlyIncome', 'monthlyExpense', 'netbalance'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'transaction_date' => ['required', 'date'],
            'category_id' => ['required', 'exists:categories,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        // pastikan kategori itu milik user / global
        $isAllowedCategory = Category::where('id', $data['category_id'])
            ->where(function ($q) use ($user) {
                $q->whereNull('user_id')->orWhere('user_id', $user->id);
            })
            ->exists();

        if (!$isAllowedCategory) {
            return back()->withErrors(['category_id' => 'Kategori tidak valid.'])->withInput();
        }

        Transaction::create([
            'user_id' => $user->id,
            'type' => $data['type'],
            'transaction_date' => $data['transaction_date'],
            'category_id' => $data['category_id'],
            'amount' => $data['amount'],
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }
}