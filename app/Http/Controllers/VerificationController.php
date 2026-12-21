<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    private function verifierOnly(): void
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'verifikator']), 403, 'Khusus verifikator atau admin.');
    }

    public function index()
    {
        $this->verifierOnly();
        $items = Transaction::with('submitter')->whereIn('status', ['submitted', 'returned'])->latest()->paginate(10);
        return view('verification.index', ['transactions' => $items]);
    }

    public function decide(Request $request, Transaction $transaction)
    {
        $this->verifierOnly();
        abort_unless(in_array($transaction->status, ['submitted', 'returned']), 422, 'Transaksi ini tidak menunggu verifikasi.');
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected,returned'],
            'verification_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $transaction->update([
            'status' => $data['decision'],
            'verification_note' => $data['verification_note'] ?? null,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);
        return back()->with('success', 'Keputusan verifikasi berhasil disimpan.');
    }
}
