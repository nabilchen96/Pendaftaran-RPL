@extends('rpl.layout')
@section('title', $registering ? 'Buat akun' : 'Masuk')

@section('content')
@php($assisted = request()->routeIs('rpl.assisted.register'))
<div class="shell page {{ $assisted ? 'narrow' : 'account-split' }}">
    <div class="card account-panel">
        <h1>{{ $assisted ? 'Buat akun pemohon' : ($registering ? 'Buat akun RPL' : 'Masuk ke portal RPL') }}</h1>
        <p>{{ $registering ? 'Setelah akun dibuat, lengkapi permohonan RPL Tipe A melalui dasbor.' : 'Masuk untuk mengisi atau memantau permohonan RPL.' }}</p>
        @if ($registering && !$registrationOpen)
            <p>Pendaftaran RPL sedang ditutup.</p>
        @else
        <form class="stack" method="post" action="{{ route($assisted ? 'rpl.assisted.register.store' : ($registering ? 'rpl.register.store' : 'rpl.login.store')) }}">
            @csrf
            @if ($registering)
                <label>Nama lengkap<input name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="150"></label>
            @endif
            <label>Email aktif<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="254"></label>
            <label>Kata sandi<input type="password" name="password" autocomplete="{{ $registering ? 'new-password' : 'current-password' }}" required maxlength="72" @if($registering) minlength="8" @endif></label>
            @if ($registering)
                <label>Ulangi kata sandi<input type="password" name="password_confirmation" autocomplete="new-password" required maxlength="72" minlength="8"></label>
            @endif
            <button>{{ $registering ? 'Buat akun' : 'Masuk' }}</button>
        </form>
        @endif
        @if ($assisted)
            <p><a href="{{ route('rpl.dashboard') }}">Kembali ke dasbor pengelola</a></p>
        @elseif ($registering)
            <p>Sudah punya akun? <a href="{{ route('rpl.login') }}">Masuk</a></p>
        @else
            <p>Belum punya akun? <a href="{{ route('rpl.register') }}">Daftar</a></p>
        @endif
    </div>
    @unless ($assisted)
        <img class="account-photo" src="{{ asset('natural.png') }}" alt="">
    @endunless
</div>
@endsection
