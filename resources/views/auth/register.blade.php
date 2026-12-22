
@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="login-wrap">
    <div class="login-card">
        <div class="login-logo">KD</div>

        <p class="eyebrow">APLIKASI KEUANGAN DESA</p>

        <h1>Buat akun baru</h1>

        <p class="muted">
            Daftarkan akun untuk mulai menggunakan aplikasi KasDesa.id.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('register.process') }}"
              class="form-stack">

            @csrf

            <label>
                Nama lengkap
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Masukkan nama lengkap">
            </label>

            <label>
                Email
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="nama@email.com">
            </label>

            <label>
                Password
                <input type="password"
                       name="password"
                       required
                       minlength="8"
                       placeholder="Minimal 8 karakter">
            </label>

            <label>
                Konfirmasi password
                <input type="password"
                       name="password_confirmation"
                       required
                       minlength="8"
                       placeholder="Ulangi password">
            </label>

            <button type="submit" class="btn btn-primary btn-block">
                Daftar Sekarang
            </button>
        </form>

        <p class="muted">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
