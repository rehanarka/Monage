<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now();

        $categories = Category::query()
            ->whereNull('user_id')
            ->orWhere('user_id', $user->id)
            ->orderBy('name')
            ->get();

        $transactions = $user->transactions()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->paginate(10);

        $monthlyIncome = Transaction::where('user_id', $user->id)
        ->where('type', 'income')
        ->whereMonth('transaction_date', now()->month)
        ->whereYear(('transaction_date'), now()->year)
        ->sum('amount');

        return view('fitur.transaction', compact('categories', 'transactions', 'monthlyIncome'));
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

        return redirect()->route('dashboard.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }
}