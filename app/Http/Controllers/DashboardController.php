<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $income = Transaction::where('user_id', $user->id)->where('type', 'income')->sum('amount');
        $expenses = Transaction::where('user_id', $user->id)->where('type', 'expense')->sum('amount');
        $balance = $income - $expenses;

        return view('dashboard.index', compact('income', 'expenses', 'balance'));
    }
}
