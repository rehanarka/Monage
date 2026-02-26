<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now();

        $income = Transaction::where('user_id', $user->id)->where('type', 'income')->sum('amount');
        $expenses = Transaction::where('user_id', $user->id)->where('type', 'expense')->sum('amount');
        $balance = $income - $expenses;
        $monthlyIncome = Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        $monthlyExpenses = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        $weeklyRows = $user->transactions()
            ->selectRaw("CEIL(DAY(transaction_date)/7) as week, type, SUM(amount) as total")
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->groupBy('week', 'type')
            ->get();

        $categories = Category::query()
        ->whereNull('user_id')
        ->orWhere('user_id', $user->id)
        ->orderBy('name')
        ->get();

        $incomeWeeks = [0, 0, 0, 0];
        $expenseWeeks = [0, 0, 0, 0];

        foreach ($weeklyRows as $row) {
            $weekIndex = (int)$row->week - 1;
        
        if ($weekIndex >= 0 && $weekIndex < 4) {
            if ($row->type === 'income') {
                $incomeWeeks[$weekIndex] = (float)$row->total;
            } else {
                $expenseWeeks[$weekIndex] = (float)$row->total;
            }
        }}
        $expenseByCategory = $user->transactions()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->where('transactions.type', 'expense')
            ->whereMonth('transactions.transaction_date', now()->month)
            ->whereYear('transactions.transaction_date', now()->year)
            ->groupBy('categories.name')
            ->orderByDesc(DB::raw('SUM(transactions.amount)'))
            ->select('categories.name as category', DB::raw('SUM(transactions.amount) as total'))
            ->get();

        $donutLabels = $expenseByCategory->pluck('category');
        $donutValues = $expenseByCategory->pluck('total');
        return view('dashboard.dashboard', compact('income', 'expenses', 'balance', 'monthlyIncome', 'monthlyExpenses', 'categories', 'incomeWeeks', 'expenseWeeks', 'donutLabels', 'donutValues'));
    }
}