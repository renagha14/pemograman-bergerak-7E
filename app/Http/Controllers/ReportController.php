<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $ceiling = max(0, (float)$request->query('pagu', 1250000000));
        $approved = Transaction::approved();
        $income = (clone $approved)->where('type', 'income')->sum('amount');
        $expense = (clone $approved)->where('type', 'expense')->sum('amount');
        $percentage = $ceiling > 0 ? ($expense / $ceiling) * 100 : 0;
        return view('reports.index', compact('ceiling', 'income', 'expense', 'percentage'));
    }

    public function export(): StreamedResponse
    {
        $rows = Transaction::approved()->orderBy('transaction_date')->get();
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Kode', 'Tanggal', 'Jenis', 'Nominal', 'Uraian', 'Sumber Dana', 'Bidang', 'Kegiatan', 'Penerima', 'Status']);
            foreach ($rows as $r) fputcsv($out, [$r->code, $r->transaction_date->format('Y-m-d'), $r->type === 'income' ? 'Pemasukan' : 'Pengeluaran', $r->amount, $r->description, $r->fund_source, $r->budget_field, $r->activity, $r->recipient, $r->status]);
            fclose($out);
        }, 'laporan-kasdesa.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
