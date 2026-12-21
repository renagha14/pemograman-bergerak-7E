<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#124532"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KasDesa.id') — KasDesa.id</title>
    <link rel="manifest" href="{{ asset('manifest.json') }}"><link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar"><a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">KD</span><span>KasDesa<span class="brand-dot">.id</span><small>Administrasi Keuangan Desa</small></span></a>
    @auth <div class="user-area"><span>{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-light" type="submit">Keluar</button></form></div>@endauth
</header>
@auth
<div class="shell"><aside class="sidebar">
    <div class="nav-label">MENU UTAMA</div>
    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">▦ <span>Dashboard</span></a>
    <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">⇄ <span>Transaksi Kas</span></a>
    @if(in_array(auth()->user()->role, ['admin','verifikator']))<a class="nav-link {{ request()->routeIs('verification.*') ? 'active' : '' }}" href="{{ route('verification.index') }}">✓ <span>Verifikasi</span></a>@endif
    <a class="nav-link {{ request()->routeIs('bku.*') ? 'active' : '' }}" href="{{ route('bku.index') }}">▤ <span>Buku Kas Umum</span></a>
    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">▥ <span>Laporan</span></a>
    <div class="sidebar-note"><b>KasDesa.id</b><p>Catat transaksi, periksa bukti, dan pantau keuangan desa.</p><span class="online-status" id="networkStatus">● Memeriksa koneksi</span></div>
</aside><main class="main-content">
@endauth
@if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert danger">{{ $errors->first() }}</div>@endif
@yield('content')
@auth</main></div>@endauth
<footer class="footer">KasDesa.id · Prototipe aplikasi untuk pembelajaran</footer>
<script src="{{ asset('js/pwa.js') }}"></script>@stack('scripts')
</body></html>
