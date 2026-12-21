<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    private function petugasOnly(): void
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'petugas']), 403, 'Anda tidak memiliki akses.');
    }

    public function index(Request $request)
    {
        $query = Transaction::with('submitter')->latest('transaction_date')->latest('id');
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($b) => $b->where('code', 'like', "%$q%")
                ->orWhere('description', 'like', "%$q%")
                ->orWhere('recipient', 'like', "%$q%"));
        }
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('type')) $query->where('type', $request->type);
        return view('transactions.index', ['transactions' => $query->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        $this->petugasOnly();
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        $this->petugasOnly();
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:1'],
            'description' => ['required', 'string', 'max:1000'],
            'fund_source' => ['required', 'string', 'max:150'],
            'budget_field' => ['required', 'string', 'max:150'],
            'activity' => ['nullable', 'string', 'max:200'],
            'recipient' => ['nullable', 'string', 'max:200'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'action' => ['required', 'in:draft,submit'],
        ]);

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('transaction-proofs', 'public');
        }
        $data['code'] = 'KDS-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        $data['submitted_by'] = auth()->id();
        $data['status'] = $data['action'] === 'submit' ? 'submitted' : 'draft';
        unset($data['action']);

        Transaction::create($data);
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan.');
    }
}
