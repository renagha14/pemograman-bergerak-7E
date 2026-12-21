@extends('layouts.app')
@section('title','Laporan')
@section('content')
<div class="page-heading"><div><p class="eyebrow">LAPORAN REALISASI</p><h1>Laporan keuangan</h1><p class="muted">Ringkasan dihitung dari transaksi yang sudah disetujui.</p></div><a class="btn btn-primary" href="{{ route('reports.export') }}">↓ Ekspor CSV</a></div>
<div class="section-card"><form class="filter-bar" method="GET"><label class="pagu-input">Pagu anggaran (Rp)<input type="number" min="0" step="1" name="pagu" value="{{ request('pagu',1250000000) }}"></label><button class="btn btn-dark">Hitung</button></form>
<div class="stats-grid report-stats"><div class="stat-card"><span>Pagu Anggaran</span><strong>Rp {{ number_format($ceiling,0,',','.') }}</strong></div><div class="stat-card"><span>Realisasi Pengeluaran</span><strong class="red">Rp {{ number_format($expense,0,',','.') }}</strong></div><div class="stat-card"><span>Total Pemasukan</span><strong class="green">Rp {{ number_format($income,0,',','.') }}</strong></div></div>
<div class="progress-panel"><div class="section-head"><div><h3>Serapan anggaran</h3><p class="muted">Realisasi pengeluaran dibandingkan pagu.</p></div><strong class="percentage">{{ number_format($percentage,2,',','.') }}%</strong></div><div class="progress-track"><div class="progress-fill" style="width: {{ min(100,max(0,$percentage)) }}%"></div></div><small class="muted">Sisa pagu: Rp {{ number_format(max(0,$ceiling-$expense),0,',','.') }} · Persentase dapat melebihi 100% jika realisasi melampaui pagu.</small></div>
<p class="notice">Catatan: pagu awal Rp1.250.000.000 adalah nilai contoh untuk demonstrasi. Sesuaikan dengan data resmi yang telah divalidasi.</p></div>
@endsection
