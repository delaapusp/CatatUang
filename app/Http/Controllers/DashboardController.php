<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
{
    $userId = auth()->id();

    $income = Transaction::where('user_id', $userId)
        ->where('type', 'income')
        ->sum('amount');

    $expense = Transaction::where('user_id', $userId)
        ->where('type', 'expense')
        ->sum('amount');

    $balance = $income - $expense;

    $transactions = Transaction::with('category')
        ->where('user_id', $userId)
        ->latest('transaction_date')
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'income',
        'expense',
        'balance',
        'transactions'
    ));
}
}
