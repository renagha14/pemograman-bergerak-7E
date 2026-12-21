<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class BkuController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::approved()->orderBy('transaction_date')->orderBy('id');
        if ($request->filled('from')) $query->whereDate('transaction_date', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('transaction_date', '<=', $request->to);
        if ($request->filled('type')) $query->where('type', $request->type);
        $transactions = $query->get();
        $balance = 0;
        foreach ($transactions as $item) {
            $balance += $item->type === 'income' ? (float)$item->amount : -(float)$item->amount;
            $item->running_balance = $balance;
        }
        return view('bku.index', compact('transactions'));
    }
}
