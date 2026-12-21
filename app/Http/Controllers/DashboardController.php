<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $approved = Transaction::approved();
        $income = (clone $approved)->where('type', 'income')->sum('amount');
        $expense = (clone $approved)->where('type', 'expense')->sum('amount');

        return view('dashboard.index', [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
            'pending' => Transaction::where('status', 'submitted')->count(),
            'recent' => Transaction::latest('transaction_date')->latest('id')->take(6)->get(),
        ]);
    }
}
