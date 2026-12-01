@extends('frontend.auth.layout')
@section('title', 'Masuk')

@section('form')
<h1 id="auth-title">Masuk ke akun</h1>
<p class="auth-description">Gunakan akun Anda untuk melanjutkan pendaftaran.</p>
<form id="formLogin" method="post" action="{{ url('loginProses') }}" data-success-url="{{ url('dashboard') }}">
        @csrf
        <p class="auth-error" role="alert" hidden></p>
    <div class="form-group first">
        <label for="email">Email</label>
        <input type="email" class="form-control" autocomplete="email" required
            id="email" name="email">
    </div>
    <div class="form-group last mb-3">
        <label for="password">Kata sandi</label>
        <input type="password" class="form-control" name="password" autocomplete="current-password" required
            id="password">
    </div>

    <button type="submit" class="btn btn-primary auth-submit" data-busy-label="Memproses…">Masuk <span aria-hidden="true">→</span></button>
    <p class="auth-switch">Belum punya akun? <a href="{{ url('register') }}">Daftar</a></p>
</form>
@endsection
