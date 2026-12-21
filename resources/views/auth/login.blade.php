
@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="login-wrap">
    <div class="login-card">
        <div class="login-logo">KD</div>
        <p class="eyebrow">APLIKASI KEUANGAN DESA</p>

        <h1>Selamat datang</h1>
        <p class="muted">
            Masuk untuk mengelola pencatatan dan pelaporan kas desa.
        </p>

        <form method="POST" action="{{ route('login.process') }}" class="form-stack">
            @csrf

            <label>
                Email
                <input type="email" name="email"
                    value="{{ old('email') }}" required autofocus
                    placeholder="nama@email.com">
            </label>

            <label>
                Password
                <input type="password" name="password"
                    required placeholder="Masukkan password">
            </label>

            <label class="check-label">
                <input type="checkbox" name="remember">
                Ingat saya
            </label>

            <button class="btn btn-primary btn-block">
                Masuk ke aplikasi
            </button>
        </form>

        @if ($errors->any())
            <p class="muted">{{ $errors->first() }}</p>
        @endif

        <p class="muted">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection
